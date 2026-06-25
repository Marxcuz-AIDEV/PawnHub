import { defineStore } from 'pinia'
import { ref } from 'vue'
import { mockCustomers } from '@/mock/data'
import type { Pagination } from '@/typings/customer.types'

export const useCustomerStore = defineStore('customer', () => {
  const customers = ref<any[]>([])
  const currentCustomer = ref<any | null>(null)
  const pagination = ref<Pagination | null>(null)
  const isLoading = ref(false)
  const error = ref<string | null>(null)

  function search(query: string, _page = 1): void {
    isLoading.value = true
    error.value = null

    setTimeout(() => {
      let results = [...mockCustomers]
      if (query) {
        const q = query.toLowerCase()
        results = results.filter(
          (c) =>
            c.full_name.toLowerCase().includes(q) ||
            c.contact_number.includes(q) ||
            (c.email && c.email.toLowerCase().includes(q))
        )
      }
      customers.value = results
      pagination.value = { current_page: 1, per_page: 15, total: results.length, last_page: 1 }
      isLoading.value = false
    }, 300)
  }

  function getProfile(customerId: string): void {
    isLoading.value = true
    setTimeout(() => {
      currentCustomer.value = mockCustomers.find((c) => c.customer_id === customerId) || null
      isLoading.value = false
    }, 200)
  }

  async function create(customerData: Record<string, unknown>): Promise<{ success: boolean; data?: any }> {
    isLoading.value = true
    return new Promise((resolve) => {
      setTimeout(() => {
        const newCustomer = {
          customer_id: 'cust-' + Date.now(),
          ...customerData,
          full_name: `${customerData.first_name} ${customerData.last_name}`,
          kyc_verified: false,
          sanctions_status: 'CLEAR',
          is_active: true,
          retention_expiry: '2031-06-23',
          created_at: new Date().toISOString(),
          ids: [],
          loans: [],
        }
        mockCustomers.push(newCustomer as any)
        isLoading.value = false
        resolve({ success: true, data: newCustomer })
      }, 500)
    })
  }

  return { customers, currentCustomer, pagination, isLoading, error, search, getProfile, create }
})
