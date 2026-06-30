import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth.store'

const routes = [
  {
    path: '/login',
    name: 'login',
    component: () => import('@/views/LoginPage.vue'),
    meta: { authType: 'guest', label: 'Login' },
  },
  {
    path: '/register',
    name: 'register',
    component: () => import('@/views/RegisterPage.vue'),
    meta: { authType: 'guest', label: 'Register' },
  },
  {
    path: '/mfa',
    name: 'mfa',
    component: () => import('@/views/MfaPage.vue'),
    meta: { authType: 'mfa-pending', label: 'MFA Verification' },
  },
  {
    path: '/mfa-setup',
    name: 'mfa-setup',
    component: () => import('@/views/MfaSetupPage.vue'),
    meta: { authType: 'authenticated', label: 'MFA Setup' },
  },
  {
    path: '/dashboard',
    name: 'dashboard',
    component: () => import('@/views/DashboardPage.vue'),
    meta: { authType: 'authenticated', label: 'Dashboard' },
  },
  {
    path: '/portal/dashboard',
    name: 'portal-dashboard',
    component: () => import('@/views/customer-portal/CustomerDashboardPage.vue'),
    meta: { authType: 'authenticated', label: 'My Dashboard' },
  },
  {
    path: '/customers',
    name: 'customers',
    component: () => import('@/views/CustomerListPage.vue'),
    meta: { authType: 'authenticated', label: 'Customers' },
  },
  {
    path: '/customers/new',
    name: 'customer-new',
    component: () => import('@/views/CustomerFormPage.vue'),
    meta: { authType: 'authenticated', label: 'New Customer' },
  },
  {
    path: '/customers/:id',
    name: 'customer-profile',
    component: () => import('@/views/CustomerProfilePage.vue'),
    meta: { authType: 'authenticated', label: 'Customer Profile' },
  },
  {
    path: '/loans',
    name: 'loans',
    component: () => import('@/views/LoanListPage.vue'),
    meta: { authType: 'authenticated', label: 'Loans' },
  },
  {
    path: '/appraisals',
    name: 'appraisals',
    component: () => import('@/views/AppraisalQueuePage.vue'),
    meta: { authType: 'authenticated', label: 'Appraisals' },
  },
  {
    path: '/loans/new',
    name: 'loan-new',
    component: () => import('@/views/LoanCreatePage.vue'),
    meta: { authType: 'authenticated', label: 'New Loan' },
  },
  {
    path: '/loans/:id',
    name: 'loan-detail',
    component: () => import('@/views/LoanDetailPage.vue'),
    meta: { authType: 'authenticated', label: 'Loan Detail' },
  },
  {
    path: '/payments',
    name: 'payments',
    component: () => import('@/views/PaymentPage.vue'),
    meta: { authType: 'authenticated', label: 'Payments' },
  },
  {
    path: '/payments/:loanId',
    name: 'payment-process',
    component: () => import('@/views/PaymentPage.vue'),
    meta: { authType: 'authenticated', label: 'Process Payment' },
  },
  {
    path: '/contracts',
    name: 'contracts',
    component: () => import('@/views/ContractsPage.vue'),
    meta: { authType: 'authenticated', label: 'Contracts' },
  },
  {
    path: '/inventory',
    name: 'inventory',
    component: () => import('@/views/InventoryPage.vue'),
    meta: { authType: 'authenticated', label: 'Inventory' },
  },
  {
    path: '/compliance',
    name: 'compliance',
    component: () => import('@/views/CompliancePage.vue'),
    meta: { authType: 'authenticated', roles: ['COMPLIANCE_OFFICER', 'BRANCH_MANAGER'], label: 'Compliance' },
  },
  {
    path: '/configuration',
    name: 'configuration',
    component: () => import('@/views/ConfigurationPage.vue'),
    meta: { authType: 'authenticated', roles: ['BRANCH_MANAGER'], label: 'Configuration' },
  },
  {
    path: '/branches',
    name: 'branches',
    component: () => import('@/views/BranchesPage.vue'),
    meta: { authType: 'authenticated', roles: ['SYSTEM_ADMIN', 'BRANCH_MANAGER'], label: 'Branches' },
  },
  {
    path: '/users',
    name: 'users',
    component: () => import('@/views/UsersPage.vue'),
    meta: { authType: 'authenticated', roles: ['SYSTEM_ADMIN'], label: 'Users' },
  },
  {
    path: '/unauthorized',
    name: 'unauthorized',
    component: () => import('@/views/UnauthorizedPage.vue'),
    meta: { authType: 'authenticated', label: 'Unauthorized' },
  },
  {
    path: '/disbursements',
    name: 'disbursements',
    component: () => import('@/views/DisbursementsPage.vue'),
    meta: { authType: 'authenticated', roles: ['BRANCH_MANAGER'], label: 'Disbursements' },
  },
  // Customer Portal (public — no auth required)
  {
    path: '/portal/register',
    name: 'portal-register',
    component: () => import('@/views/customer-portal/CustomerRegisterPage.vue'),
    meta: { authType: 'guest', label: 'Customer Registration' },
  },
  {
    path: '/portal/pawn-item',
    name: 'portal-pawn-item',
    component: () => import('@/views/customer-portal/PawnItemPage.vue'),
    meta: { authType: 'authenticated', label: 'Pawn an Item' },
  },
  {
    path: '/portal/profile',
    name: 'portal-profile',
    component: () => import('@/views/customer-portal/CustomerProfileEditPage.vue'),
    meta: { authType: 'authenticated', label: 'My Profile' },
  },
  {
    path: '/portal/my-loans',
    name: 'portal-my-loans',
    component: () => import('@/views/customer-portal/CustomerLoansPage.vue'),
    meta: { authType: 'authenticated', label: 'My Loans' },
  },
  {
    path: '/portal/book-appointment',
    name: 'portal-book-appointment',
    component: () => import('@/views/customer-portal/BookAppointmentPage.vue'),
    meta: { authType: 'authenticated', label: 'Book Appointment' },
  },
  {
    path: '/credit-scoring',
    name: 'credit-scoring',
    component: () => import('@/views/CreditScoringPage.vue'),
    meta: { authType: 'authenticated', roles: ['OWNER', 'BRANCH_MANAGER', 'COMPLIANCE_OFFICER'], label: 'Credit Scoring' },
  },
  {
    path: '/analytics',
    name: 'analytics',
    component: () => import('@/views/AnalyticsPage.vue'),
    meta: { authType: 'authenticated', roles: ['OWNER', 'BRANCH_MANAGER'], label: 'Analytics' },
  },
  {
    path: '/end-of-day',
    name: 'end-of-day',
    component: () => import('@/views/EndOfDayReportPage.vue'),
    meta: { authType: 'authenticated', roles: ['OWNER', 'BRANCH_MANAGER'], label: 'End of Day' },
  },
  {
    path: '/demand-letters',
    name: 'demand-letters',
    component: () => import('@/views/DemandLettersPage.vue'),
    meta: { authType: 'authenticated', roles: ['OWNER', 'BRANCH_MANAGER'], label: 'Demand Letters' },
  },
  {
    path: '/blacklist',
    name: 'blacklist',
    component: () => import('@/views/BlacklistPage.vue'),
    meta: { authType: 'authenticated', roles: ['OWNER', 'BRANCH_MANAGER', 'COMPLIANCE_OFFICER'], label: 'Blacklist' },
  },
  {
    path: '/bulk-operations',
    name: 'bulk-operations',
    component: () => import('@/views/BulkOperationsPage.vue'),
    meta: { authType: 'authenticated', roles: ['BRANCH_MANAGER', 'SYSTEM_ADMIN'], label: 'Bulk Operations' },
  },
  {
    path: '/',
    redirect: '/dashboard',
  },
  {
    path: '/:pathMatch(.*)*',
    redirect: '/login',
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach((to, _from, next) => {
  const auth = useAuthStore()

  // Guest routes — redirect to dashboard if already authenticated
  if (to.meta.authType === 'guest' && auth.isAuthenticated) {
    return next('/dashboard')
  }

  // Authenticated routes — redirect to login if not authenticated
  if (to.meta.authType === 'authenticated' && !auth.isAuthenticated) {
    return next('/login')
  }

  // MFA pending — only allow if mfaToken exists
  if (to.meta.authType === 'mfa-pending' && !auth.mfaToken) {
    return next('/login')
  }

  // Role-based access
  if (to.meta.roles && auth.user) {
    const allowedRoles = to.meta.roles as string[]
    if (!allowedRoles.includes(auth.user.role)) {
      return next('/unauthorized')
    }
  }

  next()
})

export default router
