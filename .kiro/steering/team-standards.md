# Team Tech Stack & Coding Standards

## Tech Stack

### Frontend (webkit-spa-prime)
- **Framework**: Vue 3 (Composition API + `<script setup>`)
- **Language**: TypeScript (strict mode)
- **Build Tool**: Vite 5
- **CSS**: Tailwind CSS 3.4 (JIT mode, dark mode via `class` strategy)
- **UI Library**: PrimeVue 3.46 with custom Tailwind presets
- **State Management**: Pinia (setup stores with `defineStore`)
- **Routing**: Vue Router 4 (history mode, route guards for auth/roles/MFA)
- **HTTP Client**: VueUse `useFetch` wrapper (`useApiCall` composable)
- **Validation**: Vuelidate
- **Icons**: Font Awesome (via `@fortawesome/vue-fontawesome`)
- **Charts**: ApexCharts (via `vue3-apexcharts`)
- **Linting**: ESLint + Prettier (single quotes, no semicolons, 130 print width, 2-space indent)
- **Git Hooks**: Husky (pre-commit)

### Backend (webkit-api)
- **Framework**: Laravel 10
- **Language**: PHP 8.2+
- **Auth**: Laravel Sanctum + JWT (`stechstudio/laravel-jwt`)
- **Permissions**: Spatie Laravel Permission 6
- **MFA**: Google2FA + OTPHP
- **Queue**: Redis (predis), named queues: `otp`, `emails`, `dev_alerts`, `default`
- **Storage**: AWS S3 (via `league/flysystem-aws-s3-v3`)
- **Code Style**: Laravel Pint
- **Static Analysis**: GrumPHP (Pint + Enlightn Security Checker + PHPUnit)
- **Testing**: PHPUnit 10
- **Containerization**: Docker Compose (app, queue worker, scheduler, MySQL, Redis)
- **CI/CD**: GitLab CI (`.gitlab-ci.yml`)
- **API Versioning**: URI prefix (`/v1/`)

## Architecture Patterns

### Frontend Structure
```
src/
├── components/         # Feature-scoped component folders (e.g., auth-page/, dashboard/)
│   └── webkit/         # Reusable Wb-prefixed wrapper components (WbInputText, WbDropdown, etc.)
├── composables/        # Shared logic (network.ts, theme.ts, sidebar.ts)
├── plugins/            # Vue plugin registrations (pinia, prime-vue, font-awesome)
├── router/             # Single index.ts with route guards
├── stores/             # Pinia stores (*.store.ts) — one per domain
├── typings/            # TypeScript interfaces and types (*.types.ts)
├── utils/              # Pure utility functions (helpers, error handling, validations)
└── views/              # Page-level components (*Page.vue)
```

### Backend Structure
```
app/
├── Auth/               # Custom guards (ApiKeyGuard, MultiTokenGuard)
├── Enums/              # PHP enums for constants (Role, Permission, ApiErrorCode)
├── Events/             # Domain events (UserCreated, UserRegistered)
├── Facades/            # Custom facades (ConversionHelper, PaginationHelper)
├── Helpers/            # Helper classes behind facades
├── Http/
│   ├── Controllers/    # Thin controllers extending ApiController
│   ├── Middleware/     # Custom middleware
│   └── Requests/       # Form request validation classes
├── Listeners/          # Event listeners
├── Models/             # Eloquent models
├── Notifications/      # Email/Slack notifications
├── Policies/           # Authorization policies
├── QueryFilters/       # Reusable query filter classes
├── Rules/              # Custom validation rules
├── Services/           # Business logic (domain-scoped subdirectories)
└── Traits/             # Reusable traits (Controllers/, Services/)
```

## Coding Conventions

### Frontend
- **Component naming**: PascalCase files, feature-scoped folders (e.g., `components/auth-page/LoginForm.vue`)
- **Store naming**: `{domain}.store.ts` using Pinia setup syntax (`defineStore('name', () => {...})`)
- **Composable naming**: `use{Name}` pattern (e.g., `useApiCall`, `useTheme`)
- **Type files**: `{domain}.types.ts` in `src/typings/`
- **Path alias**: `@/` resolves to `src/`
- **Component order**: `<script>` → `<template>` → `<style>`
- **API calls**: Always use `useApiCall(uri, token)` — never raw fetch/axios
- **Session storage**: Use `useStorage` from VueUse for auth state hydration
- **Route meta**: Every route must declare `authType`, `label`, and optionally `roles`

### Backend
- **Controllers**: Extend `ApiController`, use `$this->success()` / `$this->error()` for responses
- **Response format**: `{ success: true, data: {...} }` or `{ success: false, error_code: "...", error_message: "..." }`
- **Service layer**: Business logic lives in `app/Services/`, injected via constructor DI
- **Form requests**: All validation in dedicated `*Request` classes
- **Route files**: Split by domain in `routes/api/*.routes.php`, loaded from `routes/api.php`
- **Enums**: Use PHP 8.1+ native enums for constants
- **Events/Listeners**: Use for side effects (emails, notifications, logging)
- **Policies**: Use for authorization checks (`$this->authorize('action', $model)`)
- **Pagination**: Use `PaginationHelper::formatPagination()` facade

### API Design
- All endpoints prefixed with `/v1/`
- Rate limiting via `throttle:api-users` and `throttle:api-webhooks`
- Auth via Bearer token (Sanctum)
- MFA flow returns `mfa_token` instead of auth token when MFA is required

### Docker / Deployment
- Separate containers: app (PHP-FPM), queue worker, task scheduler
- ECR for container images (ap-southeast-1)
- MySQL 8 + Redis for cache/queue
- Environment config via `.env` bind mount

## Formatting Rules
- **PHP**: Laravel Pint (PSR-12 based)
- **TypeScript/Vue**: Prettier + ESLint
  - Single quotes, no semicolons
  - 2-space indent, 130 char line width
  - Trailing commas (ES5)
  - Tailwind class sorting via `prettier-plugin-tailwindcss`

## AI Coding Assistant Usage

These rules apply to all developers using AI coding assistants (Kiro, Copilot, Cursor, etc.) during development — regardless of whether the project itself has AI features.

### AI-Generated Code Is Untrusted Input
- Treat AI-generated code with the same scrutiny as code from an untrusted external contributor
- Never blindly accept multi-file refactors without line-by-line review
- Watch for common AI anti-patterns:
  - SQL string concatenation instead of parameterized queries
  - Disabled SSL verification (`verify=False`, `rejectUnauthorized: false`)
  - Hardcoded credentials or API keys
  - Missing authentication/authorization on routes
  - Hallucinated package names that don't exist in registries
- Run SAST and dependency scans on all AI-generated code before committing

### What Gets Sent to the AI
- Never include real credentials, PII, or production secrets in files open while using AI assistants
- Exclude sensitive files from AI context (`.env`, `secrets/`, `config/prod/`)
- Do not paste proprietary business logic into public/consumer AI tools without confirming data retention policies
- Do not paste customer data or PII into AI assistants under any circumstances
- Prefer enterprise-tier AI tools with data isolation for sensitive codebases

### AI-Suggested Dependencies
- Before installing any AI-suggested package: verify it exists on the official registry (npm, Packagist)
- Check download count, publication date, and maintainer reputation
- Use exact/pinned versions — never open-ended ranges in production
- Be alert for typosquatted package names (similar-looking names to popular packages)

### Intellectual Property
- Review the organization's acceptable use policy for AI tools before use
- Be aware that AI-generated code may have ambiguous IP status
- AI-generated code that closely mirrors a specific open source project may carry license obligations

## Data Privacy (RA 10173)

The team operates under the Philippine Data Privacy Act. These apply to every project processing Filipino personal data:

- **Classify all data fields** as Personal Information (PI), Sensitive Personal Information (SPI), or Privileged before implementation
- **Consent before collection** — privacy notice displayed before data entry, no pre-ticked boxes, granular opt-in
- **Purpose limitation** — data collected for purpose X cannot be used for purpose Y without new consent
- **Data subject rights** — every system must support: access, rectification, erasure, portability, objection
- **Encryption** — AES-256 at rest, TLS 1.2+ in transit for all personal data
- **MFA required** for access to Sensitive Personal Information
- **Audit logging** — immutable logs for all data access (who, what, when, from where, why)
- **No real PII in test environments** — use pseudonymized/fake data
- **72-hour breach notification** — system must support detection, assessment, and NPC notification
- **Retention limits** — no indefinite storage; automated deletion when retention period expires

See the `data-privacy-act` extension (opt-in) for full enforcement rules during the AI-DLC workflow.
