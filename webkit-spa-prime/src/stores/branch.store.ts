import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { mockBranches, getNotifications } from '@/mock/data'

export const useBranchStore = defineStore('branch', () => {
  const branches = ref(mockBranches)
  const activeBranchId = ref(mockBranches[0]?.branch_id || '')

  const activeBranch = computed(() => {
    return branches.value.find((b) => b.branch_id === activeBranchId.value) || branches.value[0]
  })

  const notificationCount = computed(() => getNotifications().length)

  function setActiveBranch(branchId: string) {
    activeBranchId.value = branchId
  }

  return {
    branches,
    activeBranchId,
    activeBranch,
    notificationCount,
    setActiveBranch,
  }
})
