<script setup lang="ts">
import { ref, computed } from 'vue'
import { anonymizeName } from '@/utils/anonymize'

const maturedTickets = ref([
  { loan_id: 'loan-002', ticket_number: 'MNL-2026-000002', customer_name: 'Maria Garcia', item: 'Samsung Galaxy S24 Ultra', principal: 25000, maturity_date: '2026-07-15', days_overdue: 10, letter_sent: false, letter_date: null },
  { loan_id: 'loan-004', ticket_number: 'MNL-2026-000004', customer_name: 'Ana Lim Reyes', item: 'Rolex Submariner Date', principal: 50000, maturity_date: '2026-04-20', days_overdue: 65, letter_sent: true, letter_date: '2026-05-20' },
  { loan_id: 'loan-009', ticket_number: 'MNL-2026-000008', customer_name: 'Ricardo Aquino', item: '18k Gold Bracelet, 28g', principal: 80000, maturity_date: '2026-07-05', days_overdue: 0, letter_sent: false, letter_date: null },
])

const successMsg = ref('')
const selectedTicket = ref<any>(null)
const showPreview = ref(false)

const pendingLetters = computed(() => maturedTickets.value.filter((t) => !t.letter_sent && t.days_overdue > 0))

function generateLetter(ticket: any) {
  selectedTicket.value = ticket
  showPreview.value = true
}

function sendLetter() {
  if (selectedTicket.value) {
    selectedTicket.value.letter_sent = true
    selectedTicket.value.letter_date = new Date().toISOString().split('T')[0]
    showPreview.value = false
    successMsg.value = `Demand letter generated for ${selectedTicket.value.ticket_number}`
    setTimeout(() => { successMsg.value = '' }, 3000)
  }
}

function sendToCustomerAccount() {
  if (selectedTicket.value) {
    selectedTicket.value.letter_sent = true
    selectedTicket.value.letter_date = new Date().toISOString().split('T')[0]
    showPreview.value = false
    successMsg.value = `Notice sent to ${selectedTicket.value.customer_name}'s account (in-app notification + notice document). Customer will see it upon login.`
    setTimeout(() => { successMsg.value = '' }, 5000)
  }
}

function printLetter() {
  window.print()
}
</script>

<template>
  <div class="p-6">
    <div class="page-header">
      <div>
        <h1 class="page-title">Demand Letters</h1>
        <p class="page-subtitle">Generate demand/reminder letters for matured pawn tickets</p>
      </div>
      <span class="badge badge-warning">{{ pendingLetters.length }} letters pending</span>
    </div>

    <div v-if="successMsg" class="mb-4 flex items-center gap-2 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700 ring-1 ring-inset ring-emerald-200 animate-fade-in">
      <i class="pi pi-check-circle"></i> {{ successMsg }}
    </div>

    <!-- Matured Tickets Table -->
    <div class="table-container">
      <table class="w-full text-left">
        <thead>
          <tr>
            <th class="table-header">Ticket</th>
            <th class="table-header">Customer</th>
            <th class="table-header">Item</th>
            <th class="table-header">Principal</th>
            <th class="table-header">Maturity</th>
            <th class="table-header">Days Overdue</th>
            <th class="table-header">Letter Status</th>
            <th class="table-header text-right">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="t in maturedTickets" :key="t.loan_id" class="table-row">
            <td class="table-cell font-mono text-xs font-medium">{{ t.ticket_number }}</td>
            <td class="table-cell">{{ anonymizeName(t.customer_name) }}</td>
            <td class="table-cell text-sm">{{ t.item }}</td>
            <td class="table-cell font-semibold">₱{{ t.principal.toLocaleString() }}</td>
            <td class="table-cell text-xs">{{ t.maturity_date }}</td>
            <td class="table-cell"><span :class="t.days_overdue > 30 ? 'text-red-600 font-bold' : t.days_overdue > 0 ? 'text-amber-600' : 'text-gray-400'" class="text-sm">{{ t.days_overdue > 0 ? t.days_overdue + ' days' : 'Due soon' }}</span></td>
            <td class="table-cell">
              <span v-if="t.letter_sent" class="badge badge-success">Sent {{ t.letter_date }}</span>
              <span v-else class="badge badge-warning">Not sent</span>
            </td>
            <td class="table-cell text-right">
              <button v-if="!t.letter_sent && t.days_overdue > 0" class="btn-primary !py-1.5 !px-3 !text-xs" @click="generateLetter(t)">
                Generate Letter
              </button>
              <button v-else-if="t.letter_sent" class="text-xs text-blue-600 hover:text-blue-700" @click="generateLetter(t)">
                View / Reprint
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Letter Preview Modal -->
    <div v-if="showPreview && selectedTicket" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" @click.self="showPreview = false">
      <div class="card max-w-2xl w-full p-8 animate-slide-up max-h-[85vh] overflow-y-auto">
        <div class="flex justify-between mb-4">
          <h2 class="text-lg font-bold text-gray-900 dark:text-white">Demand Letter Preview</h2>
          <button class="text-gray-400 hover:text-gray-600" @click="showPreview = false"><i class="pi pi-times"></i></button>
        </div>

        <!-- Letter Content — Philippine Legal Notice Format per PD 114 -->
        <div class="border rounded-lg p-8 bg-white dark:bg-gray-900 text-sm leading-relaxed text-gray-800 dark:text-gray-200">
          <div class="text-center mb-6">
            <h3 class="text-base font-bold uppercase">PAWNSHOP</h3>
            <p class="text-xs text-gray-500">Main Branch - Manila | 123 Rizal Avenue, Sta. Cruz, Manila</p>
            <p class="text-xs text-gray-500">BSP License No. BSP-PW-2024-001 | Tel: +63-2-8123-4567</p>
            <hr class="mt-3 border-gray-300" />
          </div>

          <p class="text-center text-xs font-bold uppercase mb-4 tracking-wider">NOTICE OF MATURITY AND DEMAND FOR REDEMPTION</p>
          <p class="text-center text-xs text-gray-500 mb-6">(Pursuant to Presidential Decree No. 114 and BSP Circular No. 938)</p>

          <p class="text-right text-xs text-gray-500 mb-6">Date: {{ new Date().toLocaleDateString('en-PH', { year: 'numeric', month: 'long', day: 'numeric' }) }}</p>

          <p class="mb-2"><strong>TO:</strong></p>
          <p class="mb-4 ml-4">{{ selectedTicket.customer_name }}<br><span class="text-xs text-gray-500">[Address on file per KYC records]</span></p>

          <p class="mb-4"><strong>RE: Pawn Ticket No. {{ selectedTicket.ticket_number }}</strong></p>

          <p class="mb-3">Dear Sir/Madam,</p>

          <p class="mb-3">Please be informed that your pawn ticket bearing the following details has <strong>matured</strong> and remains unredeemed:</p>

          <div class="border rounded p-3 mb-4 bg-gray-50 dark:bg-gray-800 text-xs">
            <div class="grid grid-cols-2 gap-1">
              <div><strong>Pawn Ticket No.:</strong> {{ selectedTicket.ticket_number }}</div>
              <div><strong>Date of Pawn:</strong> {{ selectedTicket.maturity_date }}</div>
              <div><strong>Item Pledged:</strong> {{ selectedTicket.item }}</div>
              <div><strong>Principal Amount:</strong> ₱{{ selectedTicket.principal.toLocaleString() }}</div>
              <div><strong>Maturity Date:</strong> {{ selectedTicket.maturity_date }}</div>
              <div><strong>Days Overdue:</strong> {{ selectedTicket.days_overdue }} days</div>
            </div>
          </div>

          <p class="mb-3">In accordance with <strong>Presidential Decree No. 114</strong> (Pawnshop Regulation Act) and applicable <strong>BSP Circulars</strong>, you are hereby given formal notice that:</p>

          <ol class="list-decimal ml-6 mb-4 space-y-2 text-xs">
            <li>Your pledged item is currently in the <strong>grace period</strong>, during which interest and liquidated damages of two percent (2%) per month continue to accrue on the principal amount.</li>
            <li>You have the right to <strong>redeem</strong> the pledged item by paying the total obligation (principal + accrued interest + damages) at any time before the expiration of the grace period.</li>
            <li>You also have the option to <strong>renew</strong> the pawn ticket, subject to settlement of outstanding interest and compliance with current regulations.</li>
            <li>Should you fail to redeem or renew within the grace period, the pledged item shall be <strong>disposed of at public auction</strong> in accordance with the procedures set forth under PD 114, specifically:
              <ul class="list-disc ml-4 mt-1 space-y-1">
                <li>Written notice to the pledgor (this notice)</li>
                <li>Publication in at least two (2) newspapers of general circulation at least six (6) days before the auction</li>
                <li>Public auction conducted by a licensed auctioneer in the same city/municipality</li>
              </ul>
            </li>
            <li>Any <strong>surplus</strong> from the auction proceeds (after deducting the total obligation) shall be held for your benefit and may be claimed within one (1) year from the date of auction.</li>
          </ol>

          <p class="mb-4">You are hereby <strong>demanded</strong> to redeem or renew your pawn ticket at our branch during operating hours to avoid the disposition of your pledged item.</p>

          <p class="mb-3">For inquiries, please contact our branch or visit in person with your pawn ticket and valid government ID.</p>

          <p class="mb-8">This notice is issued without prejudice to any other rights and remedies available under the law.</p>

          <p class="mb-1">Respectfully,</p>

          <div class="mt-8 border-t pt-4">
            <p class="font-medium">Elena Demo</p>
            <p class="text-xs text-gray-500">Branch Manager</p>
            <p class="text-xs text-gray-500">Main Branch - Manila</p>
          </div>

          <div class="mt-6 border-t pt-3 text-[9px] text-gray-400">
            <p>CC: File Copy | Customer Account (in-app)</p>
            <p>This notice complies with the requirements of PD 114 Section 14-15 and BSP Circular No. 938.</p>
          </div>
        </div>

        <div class="flex gap-3 mt-4">
          <button class="btn-primary" @click="sendLetter">{{ selectedTicket.letter_sent ? 'Reprint' : 'Confirm & Generate' }}</button>
          <button class="btn-success" @click="sendToCustomerAccount">
            <i class="pi pi-send text-xs"></i> Send to Customer Account
          </button>
          <button class="btn-secondary whitespace-nowrap" @click="printLetter"><i class="pi pi-print text-xs"></i> Print</button>
          <button class="btn-secondary" @click="showPreview = false">Close</button>
        </div>
      </div>
    </div>
  </div>
</template>
