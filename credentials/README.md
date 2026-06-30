# Credentials

> ⚠️ **DO NOT COMMIT THIS FOLDER TO PUBLIC REPOSITORIES**
> This folder contains development/demo credentials only.
> Production credentials must be stored in a secure vault (e.g., AWS Secrets Manager, HashiCorp Vault).

---

## Application Quick Login (Demo Accounts)

| Role | Email | Password |
|------|-------|----------|
| Owner | owner@demo.com | password |
| Branch Manager | branchmanager@demo.com | password |
| Appraiser | appraiser@demo.com | password |
| Teller | teller@demo.com | password |
| Compliance Officer | compliance@demo.com | password |
| System Admin | admin@demo.com | password |
| Customer | customer@demo.com | password |

---

## Database (MySQL)

| Service | Host | Port | Database | Username | Password |
|---------|------|------|----------|----------|----------|
| MySQL (root) | localhost | 3306 | pawnshop_lms | root | rootsecret |
| MySQL (app) | localhost | 3306 | pawnshop_lms | pawnshop_app | secret |

---

## phpMyAdmin

| URL | Username | Password |
|-----|----------|----------|
| http://localhost:8080 | root | rootsecret |

---

## Redis

| Host | Port | Password |
|------|------|----------|
| localhost | 6379 | (none) |

---

## Frontend Dev Server

| URL | Notes |
|-----|-------|
| http://localhost:5173 | Vue 3 SPA (Vite dev server) |

---

## Backend API

| URL | Notes |
|-----|-------|
| http://localhost/api/v1/ | Laravel API (via Nginx) |
| http://localhost/api/v1/health | Health check endpoint |

---

## DigitalOcean Spaces (File Storage)

| Setting | Value |
|---------|-------|
| Region | sgp1 |
| Bucket | pawnshop-lms-files |
| Access Key | (set in .env) |
| Secret Key | (set in .env) |
| Endpoint | https://sgp1.digitaloceanspaces.com |

---

## GitLab CI/CD Variables (to configure)

| Variable | Purpose |
|----------|---------|
| `DO_REGISTRY_TOKEN` | DigitalOcean container registry auth |
| `SSH_PRIVATE_KEY` | Deployment SSH key |
| `STAGING_HOST` | Staging server IP |
| `PRODUCTION_HOST` | Production server IP |

---

## Encryption Keys

| Key | Where | Notes |
|-----|-------|-------|
| APP_KEY | .env | Laravel app key (auto-generated) |
| JWT_SECRET | .env | JWT signing key |
| APP_ENCRYPTION_KEY | .env | AES-256 key for DB field encryption |

> Generate with: `php artisan key:generate` and `openssl rand -base64 32`

---

*Last updated: June 2026*
