<script setup lang="ts">
import { ref, computed } from 'vue'
import { mockBranches } from '@/mock/data'

const selectedBranch = ref('')
const selectedDate = ref('')
const selectedTime = ref('')
const selectedPurpose = ref('')
const notes = ref('')
const success = ref(false)
const currentMonth = ref(new Date())

const purposes = [
  { value: 'PAWN_NEW', label: 'Pawn a new item', icon: '💎' },
  { value: 'REDEEM', label: 'Redeem / Claim item', icon: '🔓' },
  { value: 'RENEW', label: 'Renew pawn ticket', icon: '🔄' },
  { value: 'INQUIRY', label: 'General inquiry', icon: '❓' },
  { value: 'PAYMENT', label: 'Make a payment', icon: '💳' },
  { value: 'DOCUMENT', label: 'Request documents', icon: '📄' },
]

// Generate time slots based on selected branch operating hours
const timeSlots = computed(() => {
  const branch = mockBranches.find((b) => b.branch_id === selectedBranch.value)
  if (!branch) return []

  const { open, close, lunch_start, lunch_end } = branch.operating_hours
  const slots: { time: string; available: boolean }[] = []

  let [h, m] = open.split(':').map(Number)
  const [closeH, closeM] = close.split(':').map(Number)
  const [lunchSH] = lunch_start.split(':').map(Number)
  const [lunchEH] = lunch_end.split(':').map(Number)

  while (h < closeH || (h === closeH && m < closeM)) {
    // Skip last 30 min (no new appointments near closing)
    if (h === closeH - 1 && m >= 30 && closeM === 0) break
    if (h >= closeH) break

    const isLunch = h >= lunchSH && h < lunchEH
    const ampm = h >= 12 ? 'PM' : 'AM'
    const displayH = h > 12 ? h - 12 : h === 0 ? 12 : h
    const timeStr = `${displayH}:${String(m).padStart(2, '0')} ${ampm}`

    // Randomly mark some as unavailable for demo
    const pseudoBooked = (h * 60 + m) % 7 === 0

    slots.push({ time: timeStr, available: !isLunch && !pseudoBooked })

    m += 30
    if (m >= 60) { m = 0; h++ }
  }

  return slots
})

const selectedBranchData = computed(() => mockBranches.find((b) => b.branch_id === selectedBranch.value))

// Calendar generation
const calendarDays = computed(() => {
  const year = currentMonth.value.getFullYear()
  const month = currentMonth.value.getMonth()
  const firstDay = new Date(year, month, 1).getDay()
  const daysInMonth = new Date(year, month + 1, 0).getDate()
  const today = new Date()
  today.setHours(0, 0, 0, 0)

  const branch = mockBranches.find((b) => b.branch_id === selectedBranch.value)
  const operatingDays = branch?.operating_days || ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']
  const dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']

  const days: { date: number; disabled: boolean; isToday: boolean; dateStr: string; closedDay: boolean }[] = []

  for (let i = 0; i < firstDay; i++) {
    days.push({ date: 0, disabled: true, isToday: false, dateStr: '', closedDay: false })
  }

  for (let d = 1; d <= daysInMonth; d++) {
    const dateObj = new Date(year, month, d)
    const dayOfWeek = dateObj.getDay()
    const isPast = dateObj < today
    const isClosed = !operatingDays.includes(dayNames[dayOfWeek])
    const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`

    days.push({
      date: d,
      disabled: isPast || isClosed,
      isToday: dateObj.getTime() === today.getTime(),
      dateStr,
      closedDay: isClosed,
    })
  }

  return days
})

const monthLabel = computed(() => {
  return currentMonth.value.toLocaleDateString('en-PH', { month: 'long', year: 'numeric' })
})

function prevMonth() {
  const d = new Date(currentMonth.value)
  d.setMonth(d.getMonth() - 1)
  currentMonth.value = d
}

function nextMonth() {
  const d = new Date(currentMonth.value)
  d.setMonth(d.getMonth() + 1)
  currentMonth.value = d
}

function selectDate(day: any) {
  if (day.disabled || day.date === 0) return
  selectedDate.value = day.dateStr
}

function bookAppointment() {
  success.value = true
}

const isFormValid = computed(() => selectedBranch.value && selectedDate.value && selectedTime.value && selectedPurpose.value)
</script>

<template>
  <div class="p-6">
    <div class="page-header">
      <div>
        <h1 class="page-title">Book an Appointment</h1>
        <p class="page-subtitle">Schedule a visit to any branch</p>
      </div>
    </div>

    <!-- Success -->
    <div v-if="success" class="card max-w-lg mx-auto p-10 text-center animate-fade-in">
      <div class="text-5xl mb-4">📅</div>
      <h2 class="text-xl font-bold text-gray-900 dark:text-white">Appointment Booked!</h2>
      <div class="mt-4 rounded-lg bg-blue-50 dark:bg-blue-950/30 p-4 text-sm text-left">
        <div class="grid gap-2">
          <div><span class="text-gray-500">Branch:</span> <strong>{{ mockBranches.find(b => b.branch_id === selectedBranch)?.branch_name }}</strong></div>
          <div><span class="text-gray-500">Date:</span> <strong>{{ selectedDate }}</strong></div>
          <div><span class="text-gray-500">Time:</span> <strong>{{ selectedTime }}</strong></div>
          <div><span class="text-gray-500">Purpose:</span> <strong>{{ purposes.find(p => p.value === selectedPurpose)?.label }}</strong></div>
        </div>
      </div>
      <p class="mt-4 text-xs text-gray-500">A confirmation will be sent to your registered contact. Please arrive 5 minutes before your slot.</p>
      <button class="btn-primary mt-6" @click="success = false; selectedDate = ''; selectedTime = ''">Book Another</button>
    </div>

    <!-- Booking Form -->
    <div v-else class="grid gap-6 lg:grid-cols-3">
      <!-- Left: Calendar -->
      <div class="lg:col-span-2">
        <!-- Branch Selection -->
        <div class="card mb-4 !p-4">
          <label class="input-label">Select Branch</label>
          <select v-model="selectedBranch" class="select">
            <option value="" disabled>Choose a branch</option>
            <option v-for="b in mockBranches" :key="b.branch_id" :value="b.branch_id">{{ b.branch_name }} — {{ b.city_municipality }}</option>
          </select>
        </div>

        <!-- Calendar -->
        <div class="card !p-5">
          <div class="flex items-center justify-between mb-4">
            <button class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800" @click="prevMonth">
              <i class="pi pi-chevron-left text-sm"></i>
            </button>
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">{{ monthLabel }}</h3>
            <button class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800" @click="nextMonth">
              <i class="pi pi-chevron-right text-sm"></i>
            </button>
          </div>

          <!-- Day headers -->
          <div class="grid grid-cols-7 gap-1 mb-2">
            <div v-for="day in ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']" :key="day" class="text-center text-[10px] font-semibold text-gray-400 uppercase">
              {{ day }}
            </div>
          </div>

          <!-- Calendar grid -->
          <div class="grid grid-cols-7 gap-1">
            <button
              v-for="(day, idx) in calendarDays"
              :key="idx"
              :disabled="day.disabled"
              :class="[
                'h-10 rounded-lg text-sm font-medium transition',
                day.date === 0 ? 'invisible' : '',
                day.disabled ? 'text-gray-300 dark:text-gray-700 cursor-not-allowed' : 'hover:bg-blue-50 dark:hover:bg-blue-950/30 cursor-pointer',
                selectedDate === day.dateStr ? 'bg-blue-600 text-white hover:bg-blue-700' : '',
                day.isToday && selectedDate !== day.dateStr ? 'ring-2 ring-blue-300 ring-inset' : '',
              ]"
              @click="selectDate(day)"
            >
              {{ day.date || '' }}
            </button>
          </div>

          <p class="mt-3 text-[10px] text-gray-400">
            <span v-if="selectedBranchData">
              Hours: {{ selectedBranchData.operating_hours.open }} – {{ selectedBranchData.operating_hours.close }} |
              Lunch: {{ selectedBranchData.operating_hours.lunch_start }} – {{ selectedBranchData.operating_hours.lunch_end }} |
              Open: {{ selectedBranchData.operating_days.join(', ') }}
            </span>
            <span v-else>Select a branch to see available days.</span>
          </p>
        </div>

        <!-- Time Slots -->
        <div v-if="selectedDate" class="card mt-4 !p-5 animate-fade-in">
          <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Available Time Slots — {{ selectedDate }}</h3>
          <div class="grid grid-cols-4 gap-2 sm:grid-cols-7">
            <button
              v-for="slot in timeSlots"
              :key="slot.time"
              :disabled="!slot.available"
              :class="[
                'rounded-lg border px-2 py-2 text-xs font-medium transition',
                !slot.available ? 'border-gray-100 bg-gray-50 text-gray-300 cursor-not-allowed dark:border-gray-800 dark:bg-gray-900 dark:text-gray-700' : '',
                slot.available && selectedTime !== slot.time ? 'border-gray-200 hover:border-blue-400 hover:bg-blue-50 dark:border-gray-700 dark:hover:border-blue-600' : '',
                selectedTime === slot.time ? 'border-blue-500 bg-blue-600 text-white' : '',
              ]"
              @click="slot.available && (selectedTime = slot.time)"
            >
              {{ slot.time }}
            </button>
          </div>
          <p class="mt-2 text-[10px] text-gray-400">Gray = fully booked</p>
        </div>
      </div>

      <!-- Right: Purpose & Summary -->
      <div>
        <!-- Purpose -->
        <div class="card !p-5 mb-4">
          <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Purpose of Visit</h3>
          <div class="space-y-2">
            <label
              v-for="p in purposes"
              :key="p.value"
              :class="selectedPurpose === p.value ? 'border-blue-500 bg-blue-50 ring-1 ring-blue-500/20 dark:bg-blue-950/30' : 'border-gray-100 hover:border-gray-200 dark:border-gray-800'"
              class="flex cursor-pointer items-center gap-3 rounded-lg border p-3 transition"
            >
              <input v-model="selectedPurpose" type="radio" :value="p.value" class="sr-only" />
              <span class="text-lg">{{ p.icon }}</span>
              <span class="text-xs font-medium text-gray-700 dark:text-gray-300">{{ p.label }}</span>
            </label>
          </div>
        </div>

        <!-- Notes -->
        <div class="card !p-5 mb-4">
          <label class="input-label">Additional Notes (optional)</label>
          <textarea v-model="notes" class="input" rows="2" placeholder="Any special requests or details..."></textarea>
        </div>

        <!-- Summary & Book -->
        <div class="card !p-5">
          <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Summary</h3>
          <div class="space-y-2 text-xs text-gray-600 dark:text-gray-400 mb-4">
            <div class="flex justify-between"><span>Branch:</span> <strong class="text-gray-900 dark:text-white">{{ selectedBranch ? mockBranches.find(b => b.branch_id === selectedBranch)?.branch_name : '—' }}</strong></div>
            <div class="flex justify-between"><span>Date:</span> <strong class="text-gray-900 dark:text-white">{{ selectedDate || '—' }}</strong></div>
            <div class="flex justify-between"><span>Time:</span> <strong class="text-gray-900 dark:text-white">{{ selectedTime || '—' }}</strong></div>
            <div class="flex justify-between"><span>Purpose:</span> <strong class="text-gray-900 dark:text-white">{{ purposes.find(p => p.value === selectedPurpose)?.label || '—' }}</strong></div>
          </div>
          <button :disabled="!isFormValid" class="btn-success w-full" @click="bookAppointment">
            Confirm Appointment
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
