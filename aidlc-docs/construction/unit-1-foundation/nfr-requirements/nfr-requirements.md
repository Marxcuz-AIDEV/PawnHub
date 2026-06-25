# NFR Requirements — Unit 1: Foundation & Auth

## 1. Security Requirements

### SEC-1: Authentication Security
| ID | Requirement | Implementation |
|----|-------------|----------------|
| SEC-1.1 | Passwords hashed with bcrypt (cost 12) | Laravel Hash facade, default config |
| SEC-1.2 | JWT tokens signed with HS256 using APP_KEY | `stechstudio/laravel-jwt` package |
| SEC-1.3 | JWT access token max lifetime: 60 minutes | JWT config |
| SEC-1.4 | MFA via TOTP (RFC 6238) — mandatory all roles | `pragmarx/google2fa-laravel` |
| SEC-1.5 | MFA token lifetime: 5 minutes (short-lived challenge) | Custom middleware |
| SEC-1.6 | Account lockout: 5 failed attempts → 30 min lock | Application logic |
| SEC-1.7 | No credential enumeration (generic error messages) | Consistent error responses |
| SEC-1.8 | Session tokens stored hashed in DB (not plaintext) | SHA-256 hash of token |

### SEC-2: Session Security
| ID | Requirement | Implementation |
|----|-------------|----------------|
| SEC-2.1 | Session timeout: 15 minutes inactivity | Middleware check on every request |
| SEC-2.2 | Single session per user (optional — configurable) | Session table unique constraint |
| SEC-2.3 | Session invalidation on password change | Clear all user sessions on password update |
| SEC-2.4 | IP address recorded per session | Captured from request |
| SEC-2.5 | User-agent recorded per session | Captured from request |

### SEC-3: RBAC Security
| ID | Requirement | Implementation |
|----|-------------|----------------|
| SEC-3.1 | Permissions enforced at middleware level | Spatie Permission middleware |
| SEC-3.2 | System Admin cannot access customer/loan data | Explicit middleware block + no permissions |
| SEC-3.3 | DPO access logged with every data view | Custom audit flag on DPO requests |
| SEC-3.4 | Role changes logged in audit trail | Eloquent Observer on role pivot |

### SEC-4: Transport Security
| ID | Requirement | Implementation |
|----|-------------|----------------|
| SEC-4.1 | TLS 1.2+ enforced for all connections | Nginx/proxy config, HSTS header |
| SEC-4.2 | CORS restricted to frontend origin only | Laravel CORS config |
| SEC-4.3 | Secure cookie flags (HttpOnly, Secure, SameSite) | Laravel session config |
| SEC-4.4 | X-Content-Type-Options: nosniff | Security headers middleware |
| SEC-4.5 | X-Frame-Options: DENY | Security headers middleware |
| SEC-4.6 | Strict-Transport-Security header | Nginx config |

### SEC-5: Input Validation
| ID | Requirement | Implementation |
|----|-------------|----------------|
| SEC-5.1 | All input validated server-side via Form Requests | Laravel Form Request classes |
| SEC-5.2 | SQL injection prevention via Eloquent ORM | Parameterized queries (never raw SQL with user input) |
| SEC-5.3 | XSS prevention — sanitize all output | Vue auto-escaping + server htmlspecialchars |
| SEC-5.4 | CSRF protection for state-changing requests | Laravel Sanctum handles for SPA |
| SEC-5.5 | Rate limiting on auth endpoints | `throttle:5,1` on login/register |

---

## 2. Performance Requirements

### PERF-1: Response Times
| ID | Requirement | Target |
|----|-------------|--------|
| PERF-1.1 | Login endpoint response time | < 500ms |
| PERF-1.2 | MFA verification response time | < 300ms |
| PERF-1.3 | Authenticated API requests (general) | < 500ms |
| PERF-1.4 | Dashboard data load | < 2 seconds |
| PERF-1.5 | Audit log search (with pagination) | < 3 seconds |

### PERF-2: Capacity
| ID | Requirement | Target |
|----|-------------|--------|
| PERF-2.1 | Concurrent authenticated users | 50+ (all branches combined) |
| PERF-2.2 | Login requests per minute | 60 (rate limited) |
| PERF-2.3 | Audit log writes per second | 100+ |
| PERF-2.4 | Session table size (active) | ~50 rows (auto-cleanup expired) |

### PERF-3: Caching
| ID | Requirement | Implementation |
|----|-------------|----------------|
| PERF-3.1 | Permission cache (per user) | Redis cache, invalidate on role change |
| PERF-3.2 | Branch data cache | Redis cache, 1-hour TTL |
| PERF-3.3 | Session activity update batching | Direct DB update (critical path — no caching) |

---

## 3. Reliability Requirements

### REL-1: Data Integrity
| ID | Requirement | Implementation |
|----|-------------|----------------|
| REL-1.1 | Audit logs immutable (append-only) | DB-level permissions: INSERT only |
| REL-1.2 | No data loss on application crash | DB transactions for multi-step operations |
| REL-1.3 | Unique constraints enforced (email, employee_number) | DB unique indexes |
| REL-1.4 | Foreign key integrity | DB-level FK constraints |

### REL-2: Availability
| ID | Requirement | Target |
|----|-------------|--------|
| REL-2.1 | Application uptime | 99.5% during business hours (8AM-6PM PHT) |
| REL-2.2 | Graceful degradation on Redis failure | App continues with DB sessions (slower) |
| REL-2.3 | Health check endpoint | `/api/v1/health` — checks DB + Redis |

---

## 4. Audit & Compliance Requirements

### AUD-1: Audit Logging
| ID | Requirement | Implementation |
|----|-------------|----------------|
| AUD-1.1 | All auth events logged (login, logout, failed attempts, lockouts) | Event-driven logging |
| AUD-1.2 | All CRUD operations logged with before/after values | Eloquent Observer |
| AUD-1.3 | Audit logs retained 10 years | retention_expiry field, deletion trigger |
| AUD-1.4 | Audit logs partitioned by year | MySQL RANGE partitioning on action_timestamp |
| AUD-1.5 | IP address and user-agent captured per log entry | Request middleware |
| AUD-1.6 | Audit table INSERT-only permissions | MySQL GRANT configuration |

### AUD-2: Compliance
| ID | Requirement | Legal Basis |
|----|-------------|-------------|
| AUD-2.1 | MFA mandatory for all roles | RA 10173 (access control for personal data) |
| AUD-2.2 | Session timeout 15 minutes | BSP security requirements |
| AUD-2.3 | Account lockout policy | OWASP best practice |
| AUD-2.4 | Password complexity requirements | OWASP best practice |
| AUD-2.5 | Audit trail supports regulatory audits | AMLA Section 9, RA 10173 |

---

## 5. Deployment & Infrastructure Requirements

### INFRA-1: Docker Environment
| ID | Requirement | Implementation |
|----|-------------|----------------|
| INFRA-1.1 | Docker Compose with 4 services | app (PHP-FPM), mysql, redis, nginx |
| INFRA-1.2 | PHP 8.2+ with required extensions | Dockerfile with ext-install |
| INFRA-1.3 | MySQL 8+ with UTF-8 | Docker official image |
| INFRA-1.4 | Redis 7+ for cache and queue | Docker official image |
| INFRA-1.5 | Nginx as reverse proxy | Custom nginx.conf |
| INFRA-1.6 | Volume mounts for persistence | MySQL data, Redis data, storage |
| INFRA-1.7 | Environment variables via .env | Docker Compose env_file |

### INFRA-2: CI/CD Pipeline (GitLab CI)
| ID | Requirement | Implementation |
|----|-------------|----------------|
| INFRA-2.1 | Lint stage (PHP Pint + ESLint) | `.gitlab-ci.yml` lint job |
| INFRA-2.2 | Test stage (PHPUnit + Vitest) | `.gitlab-ci.yml` test job |
| INFRA-2.3 | Build stage (Docker image) | `.gitlab-ci.yml` build job |
| INFRA-2.4 | Security scan (dependency check) | Composer audit + npm audit |
| INFRA-2.5 | Pipeline blocks merge on failure | GitLab MR rules |

### INFRA-3: Development Tooling
| ID | Requirement | Implementation |
|----|-------------|----------------|
| INFRA-3.1 | GrumPHP pre-commit hooks | Laravel Pint + PHPUnit |
| INFRA-3.2 | Husky pre-commit for frontend | ESLint + Prettier |
| INFRA-3.3 | Database migrations versioned | Laravel migrations in `database/migrations/` |
| INFRA-3.4 | Database seeders for demo data | `database/seeders/` with branch + users |

---

## 6. Scalability Requirements

### SCALE-1: Current Scale
| ID | Metric | Target |
|----|--------|--------|
| SCALE-1.1 | Branches supported | 2-5 at launch |
| SCALE-1.2 | Users per branch | 5-10 |
| SCALE-1.3 | Total concurrent users | 25-50 |

### SCALE-2: Growth Path
| ID | Requirement | Implementation |
|----|-------------|----------------|
| SCALE-2.1 | Architecture supports 20+ branches | Stateless app (horizontal scaling) |
| SCALE-2.2 | Database indexing for large tables | Indexes on all FK and search columns |
| SCALE-2.3 | Audit log partitioning | Yearly partitions for 10-year retention |
| SCALE-2.4 | Redis for session/cache offload | Reduces DB load |

---

## 7. Monitoring & Observability

### MON-1: Health & Monitoring
| ID | Requirement | Implementation |
|----|-------------|----------------|
| MON-1.1 | Health check endpoint | `GET /api/v1/health` — DB + Redis ping |
| MON-1.2 | Application error logging | Laravel Log → storage/logs (daily rotation) |
| MON-1.3 | Failed login monitoring | Audit logs + threshold alerting (future) |
| MON-1.4 | Queue monitoring | Redis queue length check via health endpoint |

---

## 8. Technology Decisions (Unit 1)

| Concern | Package/Tool | Version | Rationale |
|---------|-------------|---------|-----------|
| JWT Auth | `stechstudio/laravel-jwt` | ^3.0 | Per team standards |
| Permissions | `spatie/laravel-permission` | ^6.0 | Per team standards |
| MFA (TOTP) | `pragmarx/google2fa-laravel` | ^2.0 | Google2FA per team standards |
| OTP Generation | `spomky-labs/otphp` | ^11.0 | RFC 6238 compliant |
| Password Hashing | Laravel Hash (bcrypt) | Built-in | Default, cost 12 |
| Rate Limiting | Laravel Throttle | Built-in | Per team standards |
| Queue Driver | Redis (predis) | ^2.0 | Per team standards |
| PDF Generation | `barryvdh/laravel-dompdf` | ^2.0 | Simple, no external deps |
| Excel Export | `maatwebsite/excel` | ^3.1 | Per team standards |
| Code Style | Laravel Pint | ^1.0 | Per team standards |
| Pre-commit | GrumPHP | ^2.0 | Per team standards |
| Frontend Test | Vitest | ^1.0 | Vite ecosystem |
| Backend Test | PHPUnit | ^10.0 | Per team standards |
