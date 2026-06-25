# Infrastructure Design — Unit 1: Foundation & Auth

## 1. Docker Compose Architecture

### Service Topology
```
+-----------------------------------------------------------+
|                   Docker Compose Network                    |
|                                                            |
|  +---------+    +----------+    +-------+    +---------+  |
|  |  nginx  |    |   app    |    | mysql |    |  redis  |  |
|  | :80/:443|--->| :9000    |    | :3306 |    | :6379   |  |
|  | (proxy) |    | (PHP-FPM)|    |       |    |         |  |
|  +---------+    +----------+    +-------+    +---------+  |
|                      |               |            |        |
|                      +-------+-------+            |        |
|                              |                    |        |
|                    +---------v---------+          |        |
|                    |   queue-worker    |----------+        |
|                    |   (Laravel Queue) |                   |
|                    +-------------------+                   |
|                              |                             |
|                    +---------v---------+                   |
|                    |    scheduler      |                   |
|                    | (Laravel Schedule)|                   |
|                    +-------------------+                   |
+-----------------------------------------------------------+
```

### docker-compose.yml Services

| Service | Image | Ports | Volumes | Purpose |
|---------|-------|-------|---------|---------|
| `nginx` | nginx:alpine | 80:80, 443:443 | nginx.conf, ssl certs | Reverse proxy, static files |
| `app` | Custom (Dockerfile) | 9000 (internal) | ./webkit-api:/var/www | PHP-FPM application |
| `mysql` | mysql:8.0 | 3306:3306 | mysql_data:/var/lib/mysql | Primary database |
| `redis` | redis:7-alpine | 6379:6379 | redis_data:/data | Cache, queue, sessions |
| `queue-worker` | Same as app | — | ./webkit-api:/var/www | `php artisan queue:work` |
| `scheduler` | Same as app | — | ./webkit-api:/var/www | `php artisan schedule:run` (cron) |

### Named Volumes
- `mysql_data` — persistent MySQL data
- `redis_data` — persistent Redis data (AOF)
- `storage` — Laravel storage (logs, generated files)

---

## 2. Dockerfile (PHP Application)

```dockerfile
# Base stage
FROM php:8.2-fpm-alpine AS base

# System dependencies
RUN apk add --no-cache \
    libpng-dev libjpeg-turbo-dev freetype-dev \
    icu-dev libzip-dev oniguruma-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        pdo_mysql mbstring zip exif pcntl bcmath gd intl opcache

# Redis extension
RUN pecl install redis && docker-php-ext-enable redis

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Application stage
FROM base AS app
WORKDIR /var/www

COPY . .
RUN composer install --no-dev --optimize-autoloader
RUN php artisan config:cache && php artisan route:cache

# PHP-FPM config
COPY docker/php/php-fpm.conf /usr/local/etc/php-fpm.d/www.conf
COPY docker/php/php.ini /usr/local/etc/php/conf.d/custom.ini

EXPOSE 9000
CMD ["php-fpm"]
```

### PHP Configuration (production)
```ini
; php.ini overrides
memory_limit = 256M
upload_max_filesize = 10M
post_max_size = 12M
max_execution_time = 60
opcache.enable = 1
opcache.memory_consumption = 128
opcache.max_accelerated_files = 10000
opcache.validate_timestamps = 0
expose_php = Off
session.cookie_httponly = 1
session.cookie_secure = 1
```

---

## 3. Nginx Configuration

```nginx
server {
    listen 80;
    server_name _;
    
    # Redirect HTTP to HTTPS (production)
    # return 301 https://$host$request_uri;
    
    root /var/www/public;
    index index.php;
    
    # Security headers
    add_header X-Frame-Options "DENY" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
    
    # API routes → PHP-FPM
    location /api {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    # PHP processing
    location ~ \.php$ {
        fastcgi_pass app:9000;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    # SPA frontend (serve index.html for all non-API routes)
    location / {
        root /var/www/public/spa;
        try_files $uri $uri/ /index.html;
    }
    
    # Block access to sensitive files
    location ~ /\. { deny all; }
    location ~ /\.env { deny all; }
    
    # File upload limit
    client_max_body_size 12M;
}
```

---

## 4. MySQL Configuration

### Database Setup
```sql
CREATE DATABASE pawnshop_lms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Application user (limited permissions)
CREATE USER 'pawnshop_app'@'%' IDENTIFIED BY '${DB_PASSWORD}';
GRANT SELECT, INSERT, UPDATE, DELETE ON pawnshop_lms.* TO 'pawnshop_app'@'%';

-- Remove DELETE on audit_logs (immutability)
REVOKE DELETE ON pawnshop_lms.audit_logs FROM 'pawnshop_app'@'%';
-- Remove UPDATE on audit_logs
REVOKE UPDATE ON pawnshop_lms.audit_logs FROM 'pawnshop_app'@'%';
```

### MySQL Configuration (my.cnf)
```ini
[mysqld]
character-set-server = utf8mb4
collation-server = utf8mb4_unicode_ci
default-time-zone = '+08:00'

# Performance
innodb_buffer_pool_size = 512M
innodb_log_file_size = 128M
max_connections = 100
query_cache_type = 0

# Security
local_infile = 0
skip_symbolic_links = YES

# Binary logging (for point-in-time recovery)
log_bin = mysql-bin
binlog_format = ROW
expire_logs_days = 7
```

### Partitioning (audit_logs)
```sql
CREATE TABLE audit_logs (
    -- columns as defined
) PARTITION BY RANGE (YEAR(action_timestamp)) (
    PARTITION p2026 VALUES LESS THAN (2027),
    PARTITION p2027 VALUES LESS THAN (2028),
    PARTITION p2028 VALUES LESS THAN (2029),
    PARTITION p_future VALUES LESS THAN MAXVALUE
);
```

---

## 5. Redis Configuration

### Usage Mapping
| Purpose | DB Index | Key Pattern | TTL |
|---------|----------|-------------|-----|
| Cache | 0 | `cache:{key}` | Variable (1hr default) |
| Session | 1 | `session:{token_hash}` | 15 min (refreshed on activity) |
| Queue | 2 | `queues:{queue_name}` | Until processed |
| Permission Cache | 0 | `permissions:{employee_id}` | 1 hour (invalidate on role change) |
| Rate Limiting | 0 | `throttle:{ip}:{route}` | 1 minute window |

### Redis Configuration
```
maxmemory 256mb
maxmemory-policy allkeys-lru
appendonly yes
appendfsync everysec
```

---

## 6. DigitalOcean Deployment Architecture

### Target Environment
```
+---[Internet]---+
        |
+-------v--------+
|  DO Load       |  (optional for multi-droplet)
|  Balancer      |
+-------+--------+
        |
+-------v-----------------------+
|  DigitalOcean Droplet         |
|  (4 vCPU, 8GB RAM, 80GB SSD) |
|                               |
|  Docker Compose               |
|  ├── nginx (:80/:443)        |
|  ├── app (PHP-FPM)           |
|  ├── queue-worker            |
|  ├── scheduler               |
|  ├── mysql (:3306)           |
|  └── redis (:6379)           |
+-------------------------------+
        |
+-------v--------+
|  DO Spaces     |  (S3-compatible)
|  (file storage)|  encrypted at rest
+----------------+
```

### Droplet Sizing (Launch)
| Resource | Specification | Rationale |
|----------|--------------|-----------|
| CPU | 4 vCPU | PHP-FPM workers + MySQL + Redis |
| RAM | 8 GB | MySQL buffer pool (512MB) + PHP workers (256MB each × 8) + Redis (256MB) |
| Storage | 80 GB SSD | MySQL data + logs + app code |
| Region | SGP1 (Singapore) | Closest to Philippines |

### DigitalOcean Spaces (File Storage)
| Setting | Value |
|---------|-------|
| Region | sgp1 |
| Bucket | `pawnshop-lms-files` |
| Access | Private (signed URLs) |
| Encryption | At rest (DO-managed) |
| Structure | `/{branch_id}/{entity}/{record_id}/{filename}` |

---

## 7. Environment Variables (.env)

```bash
# Application
APP_NAME="Pawnshop LMS"
APP_ENV=local              # local | staging | production
APP_KEY=base64:...         # Laravel app key
APP_DEBUG=true             # false in production
APP_URL=http://localhost

# Database
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=pawnshop_lms
DB_USERNAME=pawnshop_app
DB_PASSWORD=secret

# Redis
REDIS_HOST=redis
REDIS_PORT=6379
REDIS_PASSWORD=null

# JWT
JWT_SECRET=...             # Separate from APP_KEY
JWT_TTL=60                 # Minutes

# MFA
MFA_ISSUER="Pawnshop LMS"
MFA_WINDOW=1              # Clock drift tolerance

# Queue
QUEUE_CONNECTION=redis

# Storage (DigitalOcean Spaces)
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=...
AWS_SECRET_ACCESS_KEY=...
AWS_DEFAULT_REGION=sgp1
AWS_BUCKET=pawnshop-lms-files
AWS_ENDPOINT=https://sgp1.digitaloceanspaces.com
AWS_USE_PATH_STYLE_ENDPOINT=false

# Encryption (for DB field encryption)
APP_ENCRYPTION_KEY=...     # 32-byte key for AES-256

# Session
SESSION_TIMEOUT_MINUTES=15

# Quick Login (dev/demo only)
QUICK_LOGIN_ENABLED=true   # MUST be false in production
```

---

## 8. GitLab CI/CD Pipeline

```yaml
# .gitlab-ci.yml
stages:
  - lint
  - test
  - security
  - build
  - deploy

variables:
  MYSQL_DATABASE: pawnshop_lms_test
  MYSQL_ROOT_PASSWORD: testing

# --- LINT ---
php-lint:
  stage: lint
  image: php:8.2-cli
  script:
    - composer install
    - vendor/bin/pint --test

frontend-lint:
  stage: lint
  image: node:20-alpine
  script:
    - cd webkit-spa-prime
    - npm ci
    - npm run lint

# --- TEST ---
php-test:
  stage: test
  image: php:8.2-cli
  services:
    - mysql:8.0
    - redis:7-alpine
  script:
    - composer install
    - php artisan migrate --env=testing
    - php artisan test --coverage --min=80

frontend-test:
  stage: test
  image: node:20-alpine
  script:
    - cd webkit-spa-prime
    - npm ci
    - npm run test -- --run

# --- SECURITY ---
security-scan:
  stage: security
  script:
    - composer audit
    - cd webkit-spa-prime && npm audit --production

# --- BUILD ---
build-image:
  stage: build
  image: docker:24
  services:
    - docker:24-dind
  script:
    - docker build -t pawnshop-lms:$CI_COMMIT_SHA .
    - docker tag pawnshop-lms:$CI_COMMIT_SHA registry.digitalocean.com/pawnshop/lms:$CI_COMMIT_SHA
    - docker push registry.digitalocean.com/pawnshop/lms:$CI_COMMIT_SHA
  only:
    - main
    - staging

# --- DEPLOY ---
deploy-staging:
  stage: deploy
  script:
    - ssh deploy@staging "cd /opt/pawnshop && docker-compose pull && docker-compose up -d"
  only:
    - staging
  environment:
    name: staging

deploy-production:
  stage: deploy
  script:
    - ssh deploy@production "cd /opt/pawnshop && docker-compose pull && docker-compose up -d"
  only:
    - main
  when: manual
  environment:
    name: production
```

---

## 9. Directory Structure (Deployment)

### Server Layout
```
/opt/pawnshop/
├── docker-compose.yml
├── docker-compose.override.yml  (environment-specific)
├── .env                         (environment variables)
├── nginx/
│   └── nginx.conf
├── mysql/
│   └── my.cnf
├── ssl/                         (TLS certificates)
│   ├── cert.pem
│   └── key.pem
└── backups/                     (daily MySQL dumps)
```

---

## 10. Backup Strategy

| Component | Method | Frequency | Retention | Storage |
|-----------|--------|-----------|-----------|---------|
| MySQL | mysqldump + gzip | Daily full, hourly binlog | 30 days | DO Spaces (separate bucket) |
| Redis | RDB snapshot + AOF | Every 5 min (AOF) | 7 days | Local + DO Spaces |
| File Storage | DO Spaces versioning | Automatic | 30 days | Built-in versioning |
| Application | Git (GitLab) | Every commit | Indefinite | GitLab |

### Backup Script (cron)
```bash
#!/bin/bash
# /opt/pawnshop/scripts/backup.sh — runs daily at 2AM PHT
TIMESTAMP=$(date +%Y%m%d_%H%M%S)
mysqldump -h mysql -u root -p${MYSQL_ROOT_PASSWORD} pawnshop_lms | gzip > /opt/pawnshop/backups/db_${TIMESTAMP}.sql.gz
# Upload to DO Spaces
s3cmd put /opt/pawnshop/backups/db_${TIMESTAMP}.sql.gz s3://pawnshop-lms-backups/daily/
# Clean local backups older than 7 days
find /opt/pawnshop/backups/ -mtime +7 -delete
```
