# UI Design System

## Reusable design system for enterprise web applications.

---

## 1. Technology

| Tool | Purpose |
|------|---------|
| Tailwind CSS 3.4+ | Utility-first styling, JIT mode |
| PrimeIcons | Icon library (`pi pi-*` classes) |
| Inter (Google Fonts) | Primary typeface |
| Dark mode | `class` strategy via Tailwind |

---

## 2. Color Palette

### Semantic Colors

| Purpose | Light | Dark |
|---------|-------|------|
| Background (page) | `bg-gray-50` | `dark:bg-gray-950` |
| Background (surface/card) | `bg-white` | `dark:bg-gray-900` |
| Background (hover) | `bg-gray-50` | `dark:bg-gray-800` |
| Border | `border-gray-100` | `dark:border-gray-800` |
| Text (primary) | `text-gray-900` | `dark:text-white` |
| Text (secondary) | `text-gray-500` | `dark:text-gray-400` |
| Text (muted) | `text-gray-400` | `dark:text-gray-600` |

### Accent Colors

| Role | Class | Usage |
|------|-------|-------|
| Primary | `blue-600` | Buttons, links, active states |
| Success | `emerald-600` | Completed, approved, positive |
| Warning | `amber-600` | Pending, approaching deadline |
| Danger | `red-600` | Errors, overdue, blocked |
| Info | `indigo-600` | Informational, neutral highlight |
| Neutral | `gray-600` | Disabled, inactive |

---

## 3. Typography

```html
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
```

| Element | Classes |
|---------|---------|
| Page title | `text-2xl font-bold tracking-tight text-gray-900 dark:text-white` |
| Section heading | `text-lg font-semibold text-gray-700 dark:text-gray-200` |
| Card heading | `text-base font-semibold text-gray-900 dark:text-white` |
| Body text | `text-sm text-gray-700 dark:text-gray-300` |
| Caption/label | `text-xs font-medium text-gray-500 dark:text-gray-400` |
| Tiny/meta | `text-[10px] text-gray-400` |
| Monospace | `font-mono text-xs` (ticket numbers, codes) |

---

## 4. Icons (PrimeIcons)

### Navigation Icons

| Icon | Class | Usage |
|------|-------|-------|
| Dashboard | `pi pi-th-large` | Home/overview |
| Users/Customers | `pi pi-users` | People management |
| Wallet | `pi pi-wallet` | Transactions, financial |
| Payments | `pi pi-credit-card` | Payment processing |
| Contracts | `pi pi-file-edit` | Documents, agreements |
| Inventory | `pi pi-box` | Physical items, stock |
| Send/Transfer | `pi pi-send` | Disbursements, transfers |
| Shield | `pi pi-shield` | Compliance, security |
| Chart | `pi pi-chart-line` | Analytics, scoring |
| Lightning | `pi pi-bolt` | Batch/bulk operations |
| Settings | `pi pi-sliders-h` | Configuration |
| Building | `pi pi-building` | Branches, locations |
| User Add | `pi pi-user-plus` | User management |
| History | `pi pi-history` | Audit logs, timeline |
| Diamond | `pi pi-diamond` | Premium/pawn items |
| Calendar | `pi pi-calendar` | Appointments, dates |

### Action Icons

| Icon | Class | Usage |
|------|-------|-------|
| Plus | `pi pi-plus` | Add/create |
| Check | `pi pi-check` | Confirm, approve |
| Times | `pi pi-times` | Close, cancel |
| Pencil | `pi pi-pencil` | Edit |
| Trash | `pi pi-trash` | Delete |
| Search | `pi pi-search` | Search |
| Filter | `pi pi-filter` | Filter |
| Download | `pi pi-download` | Export |
| Upload | `pi pi-upload` | Import |
| Refresh | `pi pi-refresh` | Reload |
| Play | `pi pi-play` | Execute/run |
| Lock | `pi pi-lock` | Permissions |
| Ban | `pi pi-ban` | Deactivate |
| Sign Out | `pi pi-sign-out` | Logout |
| Camera | `pi pi-camera` | Photo upload |
| Info | `pi pi-info-circle` | Information |
| Exclamation | `pi pi-exclamation-circle` | Warning |
| Check Circle | `pi pi-check-circle` | Success |

### Status Icons

| Icon | Class | Usage |
|------|-------|-------|
| Bell | `pi pi-bell` | Notifications |
| Bell Slash | `pi pi-bell-slash` | No notifications |
| Sun | `pi pi-sun` | Light mode |
| Moon | `pi pi-moon` | Dark mode |
| Bars | `pi pi-bars` | Menu toggle |
| Arrow Left | `pi pi-arrow-left` | Back/previous |
| Map Marker | `pi pi-map-marker` | Location |
| Phone | `pi pi-phone` | Contact |
| ID Card | `pi pi-id-card` | Identity/license |
| Clock | `pi pi-clock` | Time/schedule |

---

## 5. Component Classes (CSS Utilities)

### Card
```css
.card {
  @apply rounded-xl border border-gray-100 bg-white p-6 shadow-sm 
         transition-shadow hover:shadow-md 
         dark:border-gray-800 dark:bg-gray-900 dark:text-gray-100;
}
```

### Buttons
```css
.btn-primary {
  @apply inline-flex items-center justify-center gap-2 rounded-lg 
         bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm 
         transition-all hover:bg-blue-700 hover:shadow-md active:scale-[0.98] 
         disabled:opacity-50 disabled:cursor-not-allowed;
}

.btn-secondary {
  @apply inline-flex items-center justify-center gap-2 rounded-lg 
         border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold 
         text-gray-700 shadow-sm transition-all hover:bg-gray-50 hover:shadow-md 
         active:scale-[0.98] dark:border-gray-700 dark:bg-gray-800 
         dark:text-gray-200 dark:hover:bg-gray-700;
}

.btn-success {
  @apply inline-flex items-center justify-center gap-2 rounded-lg 
         bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm 
         transition-all hover:bg-emerald-700 hover:shadow-md active:scale-[0.98];
}

.btn-danger {
  @apply inline-flex items-center justify-center gap-2 rounded-lg 
         bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm 
         transition-all hover:bg-red-700 hover:shadow-md active:scale-[0.98];
}
```

### Inputs
```css
.input {
  @apply w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 
         text-sm text-gray-900 shadow-sm transition-all placeholder:text-gray-400 
         focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 
         dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 
         dark:placeholder:text-gray-500 dark:focus:border-blue-400;
}

.input-label {
  @apply mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300;
}

.select {
  @apply w-full appearance-none rounded-lg border border-gray-200 bg-white 
         px-4 py-2.5 text-sm text-gray-900 shadow-sm transition-all 
         focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 
         dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100;
}
```

### Badges
```css
.badge           { @apply inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold; }
.badge-success   { @apply bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20 dark:bg-emerald-950/50 dark:text-emerald-400 dark:ring-emerald-400/30; }
.badge-warning   { @apply bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/20 dark:bg-amber-950/50 dark:text-amber-400 dark:ring-amber-400/30; }
.badge-danger    { @apply bg-red-50 text-red-700 ring-1 ring-inset ring-red-600/20 dark:bg-red-950/50 dark:text-red-400 dark:ring-red-400/30; }
.badge-info      { @apply bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-600/20 dark:bg-blue-950/50 dark:text-blue-400 dark:ring-blue-400/30; }
.badge-neutral   { @apply bg-gray-50 text-gray-600 ring-1 ring-inset ring-gray-500/20 dark:bg-gray-800 dark:text-gray-300 dark:ring-gray-600/30; }
```

### Tables
```css
.table-container { @apply overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900; }
.table-header    { @apply border-b border-gray-100 bg-gray-50/80 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:border-gray-800 dark:bg-gray-800/50 dark:text-gray-400; }
.table-cell      { @apply px-4 py-3.5 text-sm text-gray-700 dark:text-gray-300; }
.table-row       { @apply border-b border-gray-50 transition-colors hover:bg-gray-50/50 dark:border-gray-800/50 dark:hover:bg-gray-800/30; }
```

### Stat Cards
```css
.stat-card       { @apply card flex flex-col; }
.stat-card-label { @apply text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400; }
.stat-card-value { @apply mt-1 text-2xl font-bold text-gray-900 dark:text-white; }
```

### Page Layout
```css
.page-header   { @apply mb-8 flex items-center justify-between; }
.page-title    { @apply text-2xl font-bold tracking-tight text-gray-900 dark:text-white; }
.page-subtitle { @apply mt-1 text-sm text-gray-500 dark:text-gray-400; }
```

---

## 6. Layout Patterns

### Sidebar (Collapsible, Grouped)

```
┌──────────────────────────────────────────┐
│ [Logo]  App Name                          │
├──────────────────────────────────────────┤
│                                           │
│  MAIN                                     │
│  ● Dashboard                              │
│                                           │
│  OPERATIONS                               │
│  ○ Customers                              │
│  ○ Transactions                           │
│  ○ Payments                               │
│  ○ Contracts                              │
│  ○ Inventory                              │
│                                           │
│  COMPLIANCE                               │
│  ○ Compliance                             │
│  ○ Credit Scoring                         │
│                                           │
│  ADMINISTRATION                           │
│  ○ Configuration                          │
│  ○ Branches                               │
│  ○ Users                                  │
│  ○ Audit Logs                             │
│                                           │
├──────────────────────────────────────────┤
│  [Avatar] User Name                       │
│           Role                            │
└──────────────────────────────────────────┘
```

- Width: `w-64` (open), `w-16` (collapsed)
- Active item: `bg-blue-50 text-blue-700` / dark: `bg-blue-950/50 text-blue-400`
- Inactive: `text-gray-600 hover:bg-gray-50`
- Section label: `text-[10px] font-bold uppercase tracking-widest text-gray-400`
- User avatar at bottom: gradient circle with initial

### Top Bar

```
[☰ toggle] [🏢 Branch Selector ▼]          [🌙] [🔔 3] [│] [Avatar Name] [↪ Logout]
```

- Height: `h-14`
- Border: `border-b border-gray-100`
- Branch selector: pill-shaped with icon
- Notification bell: relative badge for count
- Dark mode: sun/moon toggle

### Login Page (Split-Screen)

```
┌─────────────────────┬────────────────────┐
│                     │                    │
│  Branding Panel     │   Login Form       │
│  (Gradient bg)      │                    │
│                     │   Email [____]     │
│  Logo + Tagline     │   Password [____]  │
│                     │                    │
│  Feature bullets    │   [Sign In]        │
│                     │                    │
│  Stats:             │   Links            │
│  6 Laws | 5 Roles   │                    │
│                     │                    │
│                     │   ---              │
│                     │   Quick Login      │
│                     │   (dev only)       │
│                     │   [Grid of roles]  │
│                     │                    │
└─────────────────────┴────────────────────┘
```

---

## 7. Animations

```css
/* In tailwind.config.js */
animation: {
  'fade-in': 'fadeIn 0.2s ease-out',
  'slide-up': 'slideUp 0.3s ease-out',
}
keyframes: {
  fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
  slideUp: { '0%': { opacity: '0', transform: 'translateY(10px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
}
```

| Animation | Usage |
|-----------|-------|
| `animate-fade-in` | Success messages, notifications, modals appearing |
| `animate-slide-up` | Modals, panels, dropdown menus |
| `animate-pulse` | Loading states, processing indicators |
| `active:scale-[0.98]` | Button press feedback |
| `transition-all` | Default on all elements (150ms cubic-bezier) |

---

## 8. Common UI Patterns

### Wizard/Multi-Step Form
- Progress bar: colored segments `h-1.5 rounded-full`
- Step labels below: `text-[10px] text-gray-400`
- Navigation: "← Back" (secondary) + "Continue →" (primary)

### Autocomplete Search
- Input with relative positioned dropdown
- Suggestion items: name + meta info (status badges)
- `@mousedown.prevent` to prevent blur before click

### Status Badge System

| Status | Badge Class | Color |
|--------|-------------|-------|
| Active | `badge-success` | Green |
| Pending / Matured | `badge-warning` | Amber |
| Overdue / Blocked | `badge-danger` | Red |
| Processing / Info | `badge-info` | Blue |
| Inactive / Closed | `badge-neutral` | Gray |
| Grace / Renewal | `badge-warning` | Amber |
| Completed / Redeemed | `badge-info` | Blue |

### Modal
```html
<div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
  <div class="card max-w-2xl w-full max-h-[80vh] overflow-y-auto animate-slide-up">
    <!-- Header -->
    <!-- Content -->
    <!-- Footer with actions -->
  </div>
</div>
```

### Notification Panel (Slide-out)
- Full height right panel (`max-w-md`)
- Backdrop: `bg-black/20 backdrop-blur-[2px]`
- Items: left border color coded (`border-l-4 border-l-red-500`)
- Filter tabs at top (All / Urgent / Warnings)

### Stat Cards Grid
```html
<div class="grid gap-4 md:grid-cols-4">
  <div class="stat-card">
    <span class="stat-card-label">Label</span>
    <span class="stat-card-value text-blue-600">42</span>
  </div>
</div>
```

### Chart (Simple CSS, no library needed)

**Donut (SVG):**
```html
<svg viewBox="0 0 36 36" class="h-32 w-32 -rotate-90">
  <circle cx="18" cy="18" r="14" fill="none" stroke="#e5e7eb" stroke-width="4" />
  <circle cx="18" cy="18" r="14" fill="none" stroke="#3b82f6" stroke-width="4" 
          stroke-dasharray="30 70" stroke-linecap="round" />
</svg>
```

**Bar Chart (CSS):**
```html
<div class="flex items-end gap-2 h-32">
  <div v-for="val in [45, 62, 38, 71]" class="flex-1">
    <div class="rounded-t bg-gradient-to-t from-blue-600 to-blue-400" 
         :style="{ height: val + '%' }"></div>
  </div>
</div>
```

---

## 9. Scrollbar & Polish

```css
::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }
::-webkit-scrollbar-thumb:hover { background: #9ca3af; }
.dark ::-webkit-scrollbar-thumb { background: #4b5563; }
```

---

## 10. Responsive Breakpoints

| Breakpoint | Usage |
|-----------|-------|
| `md:` (768px) | 2-column grids, show more table columns |
| `lg:` (1024px) | Sidebar always visible, 3-4 column grids |
| `sm:` (640px) | Show user name in top bar |
| Mobile (default) | Single column, sidebar hidden (toggle) |

---

## 11. Dark Mode Implementation

```typescript
// Toggle function
function toggleDarkMode() {
  document.documentElement.classList.toggle('dark')
}
```

```javascript
// tailwind.config.js
darkMode: 'class'
```

**Rules for dark mode compatibility:**
- Every `text-gray-900` needs `dark:text-white`
- Every `bg-white` needs `dark:bg-gray-900`
- Every `border-gray-100` needs `dark:border-gray-800`
- Every `bg-gray-50` needs `dark:bg-gray-800`
- Badges use `/50` opacity backgrounds in dark mode
- Inputs: `dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700`

---

*Copy this file into any new project to instantly apply the same enterprise-grade UI design system.*
