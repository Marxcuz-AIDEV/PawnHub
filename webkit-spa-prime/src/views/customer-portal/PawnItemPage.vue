<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { ITEM_CATEGORIES, ITEM_CONDITIONS } from '@/typings/loan.types'

const router = useRouter()
const step = ref(1)
const isSubmitting = ref(false)
const success = ref(false)

const item = ref({
  category: '',
  description: '',
  brand: '',
  model: '',
  serial_number: '',
  condition: '',
  damage_remarks: '',
  estimated_value: 0,
  photos: [] as string[],
  supporting_docs: [] as string[],
})

const acknowledgments = ref({
  appraisal_based_on_inspection: false,
  ownership_declared: false,
  information_accurate: false,
})

const appointment = ref({
  branch_id: '',
  preferred_date: '',
  preferred_time: '',
})

const timeSlots = ['9:00 AM', '9:30 AM', '10:00 AM', '10:30 AM', '11:00 AM', '11:30 AM', '1:00 PM', '1:30 PM', '2:00 PM', '2:30 PM', '3:00 PM', '3:30 PM', '4:00 PM']

const allAcknowledged = computed(() => acknowledgments.value.appraisal_based_on_inspection && acknowledgments.value.ownership_declared && acknowledgments.value.information_accurate)

function handlePhotoUpload(event: Event) {
  const target = event.target as HTMLInputElement
  if (target.files) {
    for (const file of Array.from(target.files)) {
      const url = URL.createObjectURL(file)
      item.value.photos.push(url)
    }
  }
  // Reset input so same file can be selected again
  target.value = ''
}

function handleSubmit() {
  isSubmitting.value = true
  setTimeout(() => {
    isSubmitting.value = false
    success.value = true
  }, 1500)
}
</script>

<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-950 p-6">
    <div class="mx-auto max-w-3xl">
      <!-- Success -->
      <div v-if="success" class="card p-12 text-center animate-fade-in">
        <div class="mb-4 text-5xl">✅</div>
        <h2 class="text-2xl font-bold text-gray-900">Item Submitted for Appraisal</h2>
        <p class="mt-2 text-gray-500">Your item has been submitted. Please bring it to the branch on your appointment date.</p>
        <div class="mt-4 rounded-lg bg-blue-50 p-4 text-sm text-blue-700">
          <p><strong>Important:</strong> Final appraisal value will be determined upon physical inspection at the branch. The online submission is for scheduling purposes only.</p>
        </div>
        <button class="btn-primary mt-6" @click="router.push('/portal/dashboard')">Back to Dashboard</button>
      </div>

      <!-- Form -->
      <div v-else>
        <div class="mb-8">
          <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Pawn an Item</h1>
          <p class="mt-1 text-sm text-gray-500">Submit your item details for appraisal. Step {{ step }} of 3</p>
        </div>

        <div class="card p-8">
          <!-- Step 1: Item Details -->
          <div v-if="step === 1">
            <h2 class="mb-1 text-lg font-semibold">Item Details</h2>
            <p class="mb-6 text-sm text-gray-500">Describe your item accurately. Appraisal will be based on physical inspection.</p>

            <div class="grid gap-4 md:grid-cols-2">
              <div>
                <label class="input-label">Item Category *</label>
                <select v-model="item.category" class="select">
                  <option value="" disabled>Select category</option>
                  <option v-for="cat in ITEM_CATEGORIES" :key="cat.value" :value="cat.value">{{ cat.label }}</option>
                </select>
              </div>
              <div>
                <label class="input-label">Condition *</label>
                <select v-model="item.condition" class="select">
                  <option value="" disabled>Select condition</option>
                  <option v-for="c in ITEM_CONDITIONS" :key="c.value" :value="c.value">{{ c.label }}</option>
                </select>
              </div>
              <div><label class="input-label">Brand</label><input v-model="item.brand" class="input" placeholder="e.g., Samsung, Rolex" /></div>
              <div><label class="input-label">Model</label><input v-model="item.model" class="input" placeholder="e.g., Galaxy S24, Submariner" /></div>
              <div><label class="input-label">Serial Number</label><input v-model="item.serial_number" class="input" placeholder="If available" /></div>
              <div><label class="input-label">Your Estimated Value (₱)</label><input v-model.number="item.estimated_value" type="number" class="input" placeholder="How much do you think it's worth?" /></div>
            </div>

            <div class="mt-4">
              <label class="input-label">Item Description *</label>
              <textarea v-model="item.description" class="input" rows="3" placeholder="Describe the item in detail: material, size, weight, color, distinguishing features..." required></textarea>
            </div>

            <div class="mt-4">
              <label class="input-label">Damage / Dents / Remarks</label>
              <textarea v-model="item.damage_remarks" class="input" rows="2" placeholder="Describe any scratches, dents, damages, missing parts, or defects. Leave blank if none."></textarea>
              <p class="mt-1 text-xs text-gray-400">Be honest — this helps the appraiser prepare and speeds up the process.</p>
            </div>

            <div class="mt-6">
              <label class="input-label">Item Photos * (multiple angles)</label>
              <div class="flex flex-wrap gap-2">
                <div v-for="(photo, idx) in item.photos" :key="idx" class="relative h-20 w-20 rounded-lg border overflow-hidden bg-gray-100">
                  <img :src="photo" class="h-full w-full object-cover" />
                  <button class="absolute top-0.5 right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[8px] text-white" @click="item.photos.splice(idx, 1)">✕</button>
                </div>
                <label class="flex h-20 w-20 cursor-pointer items-center justify-center rounded-lg border-2 border-dashed border-gray-300 text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">
                  <input type="file" accept="image/*" class="sr-only" @change="handlePhotoUpload" multiple />
                  <div class="text-center">
                    <i class="pi pi-camera text-lg"></i>
                    <p class="text-[9px] mt-0.5">Add</p>
                  </div>
                </label>
              </div>
              <p class="mt-1 text-xs text-gray-400">Upload clear photos from multiple angles. Include close-ups of any damage.</p>
            </div>

            <div class="mt-4">
              <label class="input-label">Supporting Documents (receipts, certificates, warranty)</label>
              <input type="file" multiple accept="image/*,.pdf" class="input text-sm" />
            </div>

            <div class="mt-6 flex justify-end">
              <button :disabled="!item.category || !item.description" class="btn-primary" @click="step = 2">Continue →</button>
            </div>
          </div>

          <!-- Step 2: Acknowledgments -->
          <div v-if="step === 2">
            <h2 class="mb-1 text-lg font-semibold">Declarations & Acknowledgments</h2>
            <p class="mb-6 text-sm text-gray-500">Please read and acknowledge the following</p>

            <div class="space-y-4">
              <label class="flex items-start gap-3 rounded-lg border border-gray-100 p-4 cursor-pointer hover:bg-gray-50 transition">
                <input v-model="acknowledgments.appraisal_based_on_inspection" type="checkbox" class="mt-0.5 h-4 w-4 rounded border-gray-300 text-blue-600" />
                <div>
                  <p class="text-sm font-medium text-gray-900">Appraisal Based on Physical Inspection</p>
                  <p class="text-xs text-gray-500 mt-1">I understand that the final appraisal value will be determined only upon physical inspection of the item at the branch. Online submission is for scheduling purposes only and does not guarantee any loan amount.</p>
                </div>
              </label>

              <label class="flex items-start gap-3 rounded-lg border border-gray-100 p-4 cursor-pointer hover:bg-gray-50 transition">
                <input v-model="acknowledgments.ownership_declared" type="checkbox" class="mt-0.5 h-4 w-4 rounded border-gray-300 text-blue-600" />
                <div>
                  <p class="text-sm font-medium text-gray-900">Ownership Declaration (Art. 2085, Civil Code)</p>
                  <p class="text-xs text-gray-500 mt-1">I declare that I am the absolute owner of this item or have legal authority to pledge it. I understand that making a false declaration is punishable by law.</p>
                </div>
              </label>

              <label class="flex items-start gap-3 rounded-lg border border-gray-100 p-4 cursor-pointer hover:bg-gray-50 transition">
                <input v-model="acknowledgments.information_accurate" type="checkbox" class="mt-0.5 h-4 w-4 rounded border-gray-300 text-blue-600" />
                <div>
                  <p class="text-sm font-medium text-gray-900">Accuracy of Information</p>
                  <p class="text-xs text-gray-500 mt-1">I confirm that all information provided, including the item description, condition, and damage remarks, is true and accurate to the best of my knowledge.</p>
                </div>
              </label>
            </div>

            <div class="mt-6 flex justify-between">
              <button class="btn-secondary" @click="step = 1">← Back</button>
              <button :disabled="!allAcknowledged" class="btn-primary" @click="step = 3">Continue →</button>
            </div>
          </div>

          <!-- Step 3: Book Appointment -->
          <div v-if="step === 3">
            <h2 class="mb-1 text-lg font-semibold">Book Appraisal Appointment</h2>
            <p class="mb-6 text-sm text-gray-500">Select when you'll bring the item for physical inspection</p>

            <div class="grid gap-4 md:grid-cols-2">
              <div>
                <label class="input-label">Preferred Date *</label>
                <input v-model="appointment.preferred_date" type="date" class="input" :min="new Date().toISOString().split('T')[0]" />
              </div>
              <div>
                <label class="input-label">Preferred Time *</label>
                <select v-model="appointment.preferred_time" class="select">
                  <option value="" disabled>Select time slot</option>
                  <option v-for="slot in timeSlots" :key="slot" :value="slot">{{ slot }}</option>
                </select>
              </div>
            </div>

            <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4">
              <h3 class="text-sm font-semibold text-amber-800">What to bring:</h3>
              <ul class="mt-2 space-y-1 text-xs text-amber-700">
                <li>✓ The item to be pawned</li>
                <li>✓ Valid government-issued photo ID</li>
                <li>✓ Supporting documents (receipts, certificates) if available</li>
                <li>✓ Original box/case if available (for electronics/watches)</li>
              </ul>
            </div>

            <div class="mt-6 flex justify-between">
              <button class="btn-secondary" @click="step = 2">← Back</button>
              <button :disabled="!appointment.preferred_date || !appointment.preferred_time || isSubmitting" class="btn-success" @click="handleSubmit">
                {{ isSubmitting ? 'Submitting...' : '✓ Submit & Book Appointment' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
