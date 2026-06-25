import { defineStore } from 'pinia'
import { ref } from 'vue'
import { mockLoans, mockRateSchedule, computeRedemption } from '@/mock/data'
import type { Loan, RateResult, LoanPrerequisites } from '@/typings/loan.types'

export const useLoanStore = defineStore('loan', () => {
  const loans = ref<any[]>([])
  const currentLoan = ref<any | null>(null)
  const isLoading = ref(false)
  const error = ref<string | null>(null)

  function search(filters: Record<string, string> = {}): void {
    isLoading.value = true
    setTimeout(() => {
      let results = [...mockLoans]
      if (filters.status) results = results.filter((l) => l.status === filters.status)
      if (filters.ticket_number) results = results.filter((l) => l.ticket_number.includes(filters.ticket_number))
      loans.value = results
      isLoading.value = false
    }, 300)
  }

  function getById(loanId: string): void {
    isLoading.value = true
    setTimeout(() => {
      currentLoan.value = mockLoans.find((l) => l.loan_id === loanId) || null
      isLoading.value = false
    }, 200)
  }

  function getByTicket(ticketNumber: string): any | null {
    return mockLoans.find((l) => l.ticket_number === ticketNumber) || null
  }

  function getApplicableRate(_branchId: string, category: string, amount: number): RateResult | null {
    const rate = mockRateSchedule.find(
      (r) => r.item_category === category && amount >= r.amount_tier_min && amount <= r.amount_tier_max
    )
    if (!rate) return null
    return {
      monthly_rate: rate.monthly_rate,
      effective_annual_rate: Math.pow(1 + rate.monthly_rate, 12) - 1,
      service_charge: Math.min(amount * 0.01, 5.00),
    }
  }

  function validatePrerequisites(_data: Record<string, unknown>): LoanPrerequisites {
    return {
      all_passed: true,
      checks: {
        kyc_verified: true,
        sanctions_clear: true,
        ownership_declared: true,
        tila_signed: true,
        service_charge_valid: true,
        item_photo_uploaded: true,
      },
    }
  }

  function getRedemptionAmount(loanId: string): any {
    const loan = mockLoans.find((l) => l.loan_id === loanId)
    if (!loan) return null
    return computeRedemption(loan)
  }

  async function create(loanData: Record<string, unknown>): Promise<{ success: boolean; loan?: any; ctr_triggered?: boolean }> {
    isLoading.value = true
    return new Promise((resolve) => {
      setTimeout(() => {
        const ticketNum = `MNL-2026-${String(mockLoans.length + 1).padStart(6, '0')}`
        const newLoan = {
          loan_id: 'loan-' + Date.now(),
          ticket_number: ticketNum,
          status: 'ACTIVE',
          ...loanData,
          customer: { full_name: 'New Customer', customer_id: loanData.customer_id },
          branch: { branch_name: 'Main Branch - Manila' },
        }
        mockLoans.push(newLoan as any)
        const ctr = Number(loanData.principal_amount || 0) >= 500000
        isLoading.value = false
        resolve({ success: true, loan: newLoan as any, ctr_triggered: ctr })
      }, 500)
    })
  }

  async function acknowledgeTila(_loanId: string): Promise<boolean> {
    return true
  }

  return {
    loans, currentLoan, isLoading, error,
    search, getById, getByTicket, getApplicableRate,
    validatePrerequisites, getRedemptionAmount, create, acknowledgeTila,
  }
})
