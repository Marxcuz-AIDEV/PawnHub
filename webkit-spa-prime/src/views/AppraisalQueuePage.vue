<script setup lang="ts">
import { ref, computed } from 'vue'
import { useAuthStore } from '@/stores/auth.store'

const authStore = useAuthStore()
const isAppraiser = computed(() => authStore.hasRole('APPRAISER'))
const isBranchManager = computed(() => authStore.hasRole('BRANCH_MANAGER') || authStore.hasRole('OWNER'))
const activeTab = ref<'pending' | 'approval' | 'completed'>('pending')
const successMsg = ref('')

// Approval thresholds (configurable)
const thresholds = {
  auto_approve: 20000,     // ≤ ₱20k: appraiser releases directly
  bm_approve: 200000,      // ₱20k-₱200k: needs BM approval
  owner_approve: Infinity,  // > ₱200k: needs Owner approval
}

const appraisals = ref([
  {
    id: 'apr-001',
    customer_name: 'Juan Santos Dela Cruz',
    item_description: '18k Gold Necklace with pendant, Italian chain',
    item_category: 'JEWELRY_GOLD',
    item_karat: 18,
    item_weight: '15.5g',
    item_condition: 'EXCELLENT',
    photos: [
      'https://images.unsplash.com/photo-1515562141589-67f0d93f7a38?w=300&h=300&fit=crop',
      'https://images.unsplash.com/photo-1573408301185-9146fe634ad0?w=300&h=300&fit=crop',
      'https://images.unsplash.com/photo-1611652022419-a9419f74343d?w=300&h=300&fit=crop',
    ],
    documents: [
      { name: 'Receipt - Jewelry Store.pdf', type: 'receipt' },
    ],
    customer_estimated_value: 50000,
    appraiser_value: null as number | null,
    principal_suggested: null as number | null,
    status: 'PENDING_APPRAISAL',
    appointment_date: '2026-06-25',
    appointment_time: '10:00 AM',
    submitted_at: '2026-06-23T08:00:00Z',
    notes: '',
    damage_remarks: 'None — excellent condition, minor wear on clasp',
  },
  {
    id: 'apr-002',
    customer_name: 'Maria Garcia',
    item_description: 'Samsung Galaxy S24 Ultra, 256GB, Titanium Black',
    item_category: 'ELECTRONICS_PHONE',
    item_karat: null,
    item_weight: null,
    item_condition: 'GOOD',
    photos: [
      'https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=300&h=300&fit=crop',
      'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=300&h=300&fit=crop',
      'https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=300&h=300&fit=crop',
      'https://images.unsplash.com/photo-1580910051074-3eb694886f06?w=300&h=300&fit=crop',
    ],
    documents: [
      { name: 'Samsung Warranty Card.pdf', type: 'warranty' },
      { name: 'Purchase Receipt - SM.pdf', type: 'receipt' },
    ],
    customer_estimated_value: 35000,
    appraiser_value: null as number | null,
    principal_suggested: null as number | null,
    status: 'PENDING_APPRAISAL',
    appointment_date: '2026-06-25',
    appointment_time: '10:30 AM',
    submitted_at: '2026-06-23T09:15:00Z',
    notes: '',
    damage_remarks: 'Small scratch on back glass, screen protector intact',
  },
  {
    id: 'apr-003',
    customer_name: 'Roberto Villanueva',
    item_description: 'Rolex Daytona, Ref. 116500LN, White Dial, 2023',
    item_category: 'WATCH',
    item_karat: null,
    item_weight: null,
    item_condition: 'EXCELLENT',
    photos: [
      'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=300&h=300&fit=crop',
      'https://images.unsplash.com/photo-1548171916-c8d1ace64b4b?w=300&h=300&fit=crop',
      'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=300&h=300&fit=crop',
      'https://images.unsplash.com/photo-1587836374828-4dbafa94cf0e?w=300&h=300&fit=crop',
      'https://images.unsplash.com/photo-1614164185128-e4ec99c436d7?w=300&h=300&fit=crop',
      'https://images.unsplash.com/photo-1526045431048-f857369baa09?w=300&h=300&fit=crop',
    ],
    documents: [
      { name: 'Rolex Certificate of Authenticity.pdf', type: 'certificate' },
      { name: 'Service Record 2025.pdf', type: 'service' },
      { name: 'Purchase Invoice - Rolex AD.pdf', type: 'receipt' },
    ],
    customer_estimated_value: 1200000,
    appraiser_value: 950000,
    principal_suggested: 120000,
    status: 'PENDING_APPROVAL',
    appointment_date: '2026-06-24',
    appointment_time: '2:00 PM',
    submitted_at: '2026-06-22T14:00:00Z',
    notes: 'Verified serial with Rolex database. Box and papers present. Recent service 2025.',
    damage_remarks: 'None — mint condition with full set',
  },
  {
    id: 'apr-004',
    customer_name: 'Ana Lim Reyes',
    item_description: '14k Gold Bracelet, 8.2g, Cuban link',
    item_category: 'JEWELRY_GOLD',
    item_karat: 14,
    item_weight: '8.2g',
    item_condition: 'GOOD',
    photos: [
      'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=300&h=300&fit=crop',
      'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=300&h=300&fit=crop',
    ],
    documents: [],
    customer_estimated_value: 15000,
    appraiser_value: 18000,
    principal_suggested: 5400,
    status: 'APPROVED',
    appointment_date: '2026-06-23',
    appointment_time: '9:00 AM',
    submitted_at: '2026-06-22T09:00:00Z',
    notes: 'Standard 14k tested. Weight confirmed.',
    damage_remarks: 'Light scratches from normal wear',
  },
])

const pendingAppraisals = computed(() => appraisals.value.filter((a) => a.status === 'PENDING_APPRAISAL'))
const pendingApprovals = computed(() => appraisals.value.filter((a) => a.status === 'PENDING_APPROVAL'))
const completedAppraisals = computed(() => appraisals.value.filter((a) => a.status === 'APPROVED' || a.status === 'REJECTED'))

const selectedAppraisal = ref<any>(null)
const appraisalForm = ref({ value: 0, principal: 0, notes: '' })
const lightboxOpen = ref(false)
const lightboxImages = ref<string[]>([])
const lightboxIndex = ref(0)

function openLightbox(photos: string[], startIndex: number) {
  lightboxImages.value = photos
  lightboxIndex.value = startIndex
  lightboxOpen.value = true
}

function lightboxNext() {
  lightboxIndex.value = (lightboxIndex.value + 1) % lightboxImages.value.length
}

function lightboxPrev() {
  lightboxIndex.value = (lightboxIndex.value - 1 + lightboxImages.value.length) % lightboxImages.value.length
}

function openDocument(doc: any) {
  // In production this would open the actual file URL
  alert(`Opening: ${doc.name}\n\nIn production, this opens the encrypted document from secure storage.`)
}

function selectForAppraisal(item: any) {
  selectedAppraisal.value = item
  appraisalForm.value = { value: item.customer_estimated_value, principal: 0, notes: '' }
}

function submitAppraisal() {
  if (!selectedAppraisal.value) return

  selectedAppraisal.value.appraiser_value = appraisalForm.value.value
  selectedAppraisal.value.principal_suggested = appraisalForm.value.principal
  selectedAppraisal.value.notes = appraisalForm.value.notes

  // Check if auto-approve or needs BM
  if (appraisalForm.value.principal <= thresholds.auto_approve) {
    selectedAppraisal.value.status = 'APPROVED'
    successMsg.value = `Appraisal auto-approved (≤₱${thresholds.auto_approve.toLocaleString()})`
  } else {
    selectedAppraisal.value.status = 'PENDING_APPROVAL'
    successMsg.value = `Submitted for Branch Manager approval (₱${appraisalForm.value.principal.toLocaleString()} exceeds auto-approve threshold)`
  }

  selectedAppraisal.value = null
  setTimeout(() => { successMsg.value = '' }, 4000)
}

function approveAppraisal(id: string) {
  const item = appraisals.value.find((a) => a.id === id)
  if (item) {
    item.status = 'APPROVED'
    successMsg.value = `Approved: ${item.item_description} — ₱${item.principal_suggested?.toLocaleString()} for ${item.customer_name}`
    setTimeout(() => { successMsg.value = '' }, 4000)
  }
}

function rejectAppraisal(id: string) {
  const item = appraisals.value.find((a) => a.id === id)
  if (item) {
    item.status = 'REJECTED'
    successMsg.value = `Rejected: ${item.item_description} — returned to appraiser for re-evaluation`
    setTimeout(() => { successMsg.value = '' }, 4000)
  }
}

function getApprovalLevel(amount: number): string {
  if (amount <= thresholds.auto_approve) return 'Auto-approve'
  if (amount <= thresholds.bm_approve) return 'Branch Manager'
  return 'Owner'
}

function getApprovalBadge(amount: number): string {
  if (amount <= thresholds.auto_approve) return 'badge-success'
  if (amount <= thresholds.bm_approve) return 'badge-warning'
  return 'badge-danger'
}
</script>

<template>
  <div class="p-6">
    <div class="page-header">
      <div>
        <h1 class="page-title">Appraisal Queue</h1>
        <p class="page-subtitle">{{ isAppraiser ? 'Items pending your appraisal' : 'Review and approve appraisals' }}</p>
      </div>
      <div class="flex gap-2">
        <span class="badge badge-warning">{{ pendingAppraisals.length }} pending</span>
        <span v-if="isBranchManager" class="badge badge-info">{{ pendingApprovals.length }} awaiting approval</span>
      </div>
    </div>

    <!-- Success -->
    <div v-if="successMsg" class="mb-4 flex items-center gap-2 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700 ring-1 ring-inset ring-emerald-200 animate-fade-in">
      <i class="pi pi-check-circle"></i> {{ successMsg }}
    </div>

    <!-- Approval Thresholds Info -->
    <div class="card mb-6 !p-4">
      <div class="flex items-center gap-2 mb-2">
        <i class="pi pi-info-circle text-blue-500 text-xs"></i>
        <span class="text-xs font-semibold text-gray-600 dark:text-gray-400">Approval Thresholds</span>
      </div>
      <div class="flex gap-4 text-xs text-gray-600 dark:text-gray-400">
        <span class="flex items-center gap-1"><span class="badge badge-success text-[9px]">Auto</span> ≤ ₱{{ thresholds.auto_approve.toLocaleString() }}</span>
        <span class="flex items-center gap-1"><span class="badge badge-warning text-[9px]">BM</span> ₱{{ (thresholds.auto_approve + 1).toLocaleString() }} – ₱{{ thresholds.bm_approve.toLocaleString() }}</span>
        <span class="flex items-center gap-1"><span class="badge badge-danger text-[9px]">Owner</span> > ₱{{ thresholds.bm_approve.toLocaleString() }}</span>
      </div>
    </div>

    <!-- Tabs -->
    <div class="mb-6 flex gap-1 rounded-xl bg-gray-100 p-1 dark:bg-gray-800 max-w-md">
      <button :class="activeTab === 'pending' ? 'bg-white shadow-sm dark:bg-gray-700' : 'text-gray-500'" class="flex-1 rounded-lg px-4 py-2 text-xs font-semibold transition" @click="activeTab = 'pending'">
        Pending ({{ pendingAppraisals.length }})
      </button>
      <button v-if="isBranchManager" :class="activeTab === 'approval' ? 'bg-white shadow-sm dark:bg-gray-700' : 'text-gray-500'" class="flex-1 rounded-lg px-4 py-2 text-xs font-semibold transition" @click="activeTab = 'approval'">
        Needs Approval ({{ pendingApprovals.length }})
      </button>
      <button :class="activeTab === 'completed' ? 'bg-white shadow-sm dark:bg-gray-700' : 'text-gray-500'" class="flex-1 rounded-lg px-4 py-2 text-xs font-semibold transition" @click="activeTab = 'completed'">
        Completed ({{ completedAppraisals.length }})
      </button>
    </div>

    <!-- Pending Appraisals (Appraiser view) -->
    <div v-if="activeTab === 'pending'" class="grid gap-4 lg:grid-cols-2">
      <div v-for="item in pendingAppraisals" :key="item.id" class="card !p-5">
        <div class="flex items-start justify-between mb-3">
          <div>
            <p class="font-semibold text-gray-900 dark:text-white text-sm">{{ item.customer_name }}</p>
            <p class="text-xs text-gray-500">Appointment: {{ item.appointment_date }} at {{ item.appointment_time }}</p>
          </div>
          <span class="badge badge-warning text-[9px]">PENDING</span>
        </div>
        <p class="text-sm text-gray-700 dark:text-gray-300 mb-2">{{ item.item_description }}</p>
        <div class="grid grid-cols-2 gap-2 text-xs text-gray-500 mb-3">
          <div>Category: <strong>{{ item.item_category }}</strong></div>
          <div>Condition: <strong>{{ item.item_condition }}</strong></div>
          <div v-if="item.item_karat">Karat: <strong>{{ item.item_karat }}k</strong></div>
          <div v-if="item.item_weight">Weight: <strong>{{ item.item_weight }}</strong></div>
          <div>Photos: <strong>{{ item.photos.length }}</strong></div>
          <div>Customer est: <strong>₱{{ item.customer_estimated_value.toLocaleString() }}</strong></div>
        </div>

        <!-- Photo Gallery -->
        <div class="mb-3">
          <p class="text-[10px] font-medium text-gray-500 mb-1">Photos ({{ item.photos.length }}) — click to enlarge</p>
          <div class="flex gap-1.5 overflow-x-auto pb-1">
            <img v-for="(photo, idx) in item.photos" :key="idx" :src="photo" class="h-16 w-16 rounded-lg object-cover border border-gray-200 cursor-pointer hover:ring-2 hover:ring-blue-400 transition hover:scale-105" :alt="`Photo ${idx + 1}`" @click="openLightbox(item.photos, idx)" />
          </div>
        </div>

        <!-- Supporting Documents -->
        <div v-if="item.documents.length > 0" class="mb-3">
          <p class="text-[10px] font-medium text-gray-500 mb-1">Documents ({{ item.documents.length }}) — click to view</p>
          <div class="flex flex-wrap gap-1.5">
            <button v-for="doc in item.documents" :key="doc.name" class="inline-flex items-center gap-1 rounded-md bg-gray-100 dark:bg-gray-800 px-2 py-1 text-[10px] text-gray-600 dark:text-gray-400 cursor-pointer hover:bg-blue-50 hover:text-blue-700 dark:hover:bg-blue-950 transition" @click="openDocument(doc)">
              <i class="pi pi-file-pdf text-red-500 text-[9px]"></i> {{ doc.name }}
            </button>
          </div>
        </div>
        <div v-if="item.damage_remarks" class="text-xs text-amber-700 bg-amber-50 dark:bg-amber-950/30 dark:text-amber-400 rounded p-2 mb-3">
          <strong>Damage/Remarks:</strong> {{ item.damage_remarks }}
        </div>
        <button v-if="isAppraiser" class="btn-primary w-full !text-xs" @click="selectForAppraisal(item)">
          <i class="pi pi-search text-[10px]"></i> Appraise This Item
        </button>
      </div>
      <div v-if="pendingAppraisals.length === 0" class="col-span-2 text-center py-12 text-gray-400">
        <i class="pi pi-check-circle text-3xl mb-2"></i>
        <p>No pending appraisals</p>
      </div>
    </div>

    <!-- Needs Approval (BM view) -->
    <div v-if="activeTab === 'approval'" class="space-y-4">
      <div v-for="item in pendingApprovals" :key="item.id" class="card !p-5">
        <div class="flex items-start justify-between mb-3">
          <div>
            <p class="font-semibold text-gray-900 dark:text-white text-sm">{{ item.customer_name }}</p>
            <p class="text-xs text-gray-500">Appraised on {{ item.appointment_date }}</p>
          </div>
          <span :class="getApprovalBadge(item.principal_suggested || 0)" class="badge text-[9px]">Needs: {{ getApprovalLevel(item.principal_suggested || 0) }}</span>
        </div>
        <p class="text-sm text-gray-700 dark:text-gray-300 mb-3">{{ item.item_description }}</p>

        <!-- Photo Gallery (for approver review) -->
        <div class="mb-3">
          <p class="text-[10px] font-medium text-gray-500 mb-1">Customer Photos ({{ item.photos.length }}) — click to enlarge</p>
          <div class="flex gap-1.5 overflow-x-auto pb-1">
            <img v-for="(photo, idx) in item.photos" :key="idx" :src="photo" class="h-14 w-14 rounded-lg object-cover border border-gray-200 cursor-pointer hover:ring-2 hover:ring-blue-400 transition hover:scale-105" :alt="`Photo ${idx + 1}`" @click="openLightbox(item.photos, idx)" />
          </div>
        </div>

        <!-- Supporting Documents -->
        <div v-if="item.documents.length > 0" class="mb-3">
          <p class="text-[10px] font-medium text-gray-500 mb-1">Supporting Documents — click to view</p>
          <div class="flex flex-wrap gap-1.5">
            <button v-for="doc in item.documents" :key="doc.name" class="inline-flex items-center gap-1 rounded-md bg-gray-100 dark:bg-gray-800 px-2 py-1 text-[10px] text-gray-600 dark:text-gray-400 cursor-pointer hover:bg-blue-50 hover:text-blue-700 dark:hover:bg-blue-950 transition" @click="openDocument(doc)">
              <i class="pi pi-file-pdf text-red-500 text-[9px]"></i> {{ doc.name }}
            </button>
          </div>
        </div>

        <div class="grid grid-cols-3 gap-3 mb-3">
          <div class="rounded-lg bg-gray-50 dark:bg-gray-800 p-3 text-center">
            <p class="text-[10px] text-gray-500">Customer Est.</p>
            <p class="text-sm font-bold">₱{{ item.customer_estimated_value.toLocaleString() }}</p>
          </div>
          <div class="rounded-lg bg-blue-50 dark:bg-blue-950/30 p-3 text-center">
            <p class="text-[10px] text-blue-600">Appraised Value</p>
            <p class="text-sm font-bold text-blue-700">₱{{ item.appraiser_value?.toLocaleString() }}</p>
          </div>
          <div class="rounded-lg bg-emerald-50 dark:bg-emerald-950/30 p-3 text-center">
            <p class="text-[10px] text-emerald-600">Principal (to lend)</p>
            <p class="text-sm font-bold text-emerald-700">₱{{ item.principal_suggested?.toLocaleString() }}</p>
          </div>
        </div>
        <div v-if="item.notes" class="text-xs text-gray-600 dark:text-gray-400 bg-gray-50 dark:bg-gray-800 rounded p-2 mb-3">
          <strong>Appraiser notes:</strong> {{ item.notes }}
        </div>
        <div class="flex gap-2">
          <button class="btn-success flex-1 !text-xs" @click="approveAppraisal(item.id)">
            <i class="pi pi-check text-[10px]"></i> Approve
          </button>
          <button class="btn-danger flex-1 !text-xs" @click="rejectAppraisal(item.id)">
            <i class="pi pi-times text-[10px]"></i> Reject (Re-evaluate)
          </button>
        </div>
      </div>
      <div v-if="pendingApprovals.length === 0" class="text-center py-12 text-gray-400">
        <i class="pi pi-check-circle text-3xl mb-2"></i>
        <p>No appraisals awaiting approval</p>
      </div>
    </div>

    <!-- Completed -->
    <div v-if="activeTab === 'completed'" class="table-container">
      <table class="w-full text-left">
        <thead>
          <tr>
            <th class="table-header">Customer</th>
            <th class="table-header">Item</th>
            <th class="table-header">Appraised</th>
            <th class="table-header">Principal</th>
            <th class="table-header">Status</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="item in completedAppraisals" :key="item.id" class="table-row">
            <td class="table-cell font-medium text-gray-900 dark:text-white">{{ item.customer_name }}</td>
            <td class="table-cell text-sm">{{ item.item_description }}</td>
            <td class="table-cell font-semibold">₱{{ item.appraiser_value?.toLocaleString() }}</td>
            <td class="table-cell font-semibold text-emerald-600">₱{{ item.principal_suggested?.toLocaleString() }}</td>
            <td class="table-cell"><span :class="item.status === 'APPROVED' ? 'badge-success' : 'badge-danger'" class="badge">{{ item.status }}</span></td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Appraisal Form Modal -->
    <div v-if="selectedAppraisal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" @click.self="selectedAppraisal = null">
      <div class="card max-w-lg w-full p-8 animate-slide-up">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Appraise Item</h2>
        <p class="text-xs text-gray-500 mb-6">{{ selectedAppraisal.customer_name }} — {{ selectedAppraisal.item_description }}</p>

        <div class="mb-4 rounded-lg bg-gray-50 dark:bg-gray-800 p-3 text-xs">
          <p><strong>Customer estimated:</strong> ₱{{ selectedAppraisal.customer_estimated_value.toLocaleString() }}</p>
          <p v-if="selectedAppraisal.damage_remarks"><strong>Damage:</strong> {{ selectedAppraisal.damage_remarks }}</p>
        </div>

        <div class="grid gap-4 mb-4">
          <div>
            <label class="input-label">Appraised Value (₱) *</label>
            <input v-model.number="appraisalForm.value" type="number" class="input" placeholder="Your appraised value" />
          </div>
          <div>
            <label class="input-label">Principal Amount to Lend (₱) *</label>
            <input v-model.number="appraisalForm.principal" type="number" class="input" placeholder="Amount to release" />
            <div v-if="appraisalForm.principal > 0" class="mt-1 flex items-center gap-2">
              <span class="text-[10px] text-gray-500">LTV: {{ appraisalForm.value > 0 ? ((appraisalForm.principal / appraisalForm.value) * 100).toFixed(1) : 0 }}%</span>
              <span class="text-[10px]">•</span>
              <span :class="getApprovalBadge(appraisalForm.principal)" class="badge text-[9px]">{{ getApprovalLevel(appraisalForm.principal) }}</span>
            </div>
          </div>
          <div>
            <label class="input-label">Appraiser Notes</label>
            <textarea v-model="appraisalForm.notes" class="input" rows="2" placeholder="Testing results, condition notes, authentication details..."></textarea>
          </div>
        </div>

        <div class="flex gap-3">
          <button class="btn-primary flex-1" :disabled="!appraisalForm.value || !appraisalForm.principal" @click="submitAppraisal">
            Submit Appraisal
          </button>
          <button class="btn-secondary" @click="selectedAppraisal = null">Cancel</button>
        </div>
      </div>
    </div>

    <!-- Photo Lightbox -->
    <div v-if="lightboxOpen" class="fixed inset-0 z-[60] flex items-center justify-center bg-black/90" @click.self="lightboxOpen = false">
      <button class="absolute top-4 right-4 rounded-full bg-white/10 p-2 text-white hover:bg-white/20" @click="lightboxOpen = false">
        <i class="pi pi-times text-xl"></i>
      </button>

      <button class="absolute left-4 top-1/2 -translate-y-1/2 rounded-full bg-white/10 p-3 text-white hover:bg-white/20" @click="lightboxPrev">
        <i class="pi pi-chevron-left text-xl"></i>
      </button>

      <div class="max-w-4xl max-h-[80vh] flex flex-col items-center">
        <img :src="lightboxImages[lightboxIndex]?.replace('w=300&h=300', 'w=800&h=800')" class="max-h-[70vh] max-w-full rounded-lg object-contain" />
        <p class="mt-3 text-sm text-white/70">{{ lightboxIndex + 1 }} / {{ lightboxImages.length }}</p>
      </div>

      <button class="absolute right-4 top-1/2 -translate-y-1/2 rounded-full bg-white/10 p-3 text-white hover:bg-white/20" @click="lightboxNext">
        <i class="pi pi-chevron-right text-xl"></i>
      </button>
    </div>
  </div>
</template>
