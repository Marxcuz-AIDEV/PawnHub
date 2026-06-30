import { useAuthStore } from '@/stores/auth.store'

/**
 * Anonymize customer name based on viewer's role.
 * Only TELLER and CUSTOMER (viewing own data) see full names.
 * All other roles see masked names: "J***n D***z"
 */
export function anonymizeName(fullName: string): string {
  const authStore = useAuthStore()

  // Teller sees full names (they need it for face-to-face transactions)
  if (authStore.hasRole('TELLER')) return fullName

  // Customer sees their own name (handled differently — portal always shows own data)
  if (authStore.hasRole('CUSTOMER')) return fullName

  // All other roles: mask the name
  return maskName(fullName)
}

/**
 * Mask a name: show first and last letter of each word, mask the middle.
 * "Juan Santos Dela Cruz" → "J**n S****s D**a C**z"
 */
function maskName(name: string): string {
  return name.split(' ').map((word) => {
    if (word.length <= 2) return word
    const first = word[0]
    const last = word[word.length - 1]
    const middle = '*'.repeat(Math.min(word.length - 2, 3))
    return `${first}${middle}${last}`
  }).join(' ')
}

/**
 * Anonymize contact number: show last 4 digits only.
 * "+63-917-123-4567" → "****4567"
 */
export function anonymizeContact(contact: string): string {
  const authStore = useAuthStore()
  if (authStore.hasRole('TELLER') || authStore.hasRole('CUSTOMER')) return contact
  const digits = contact.replace(/\D/g, '')
  return '****' + digits.slice(-4)
}

/**
 * Anonymize email: show first 2 chars + domain.
 * "juan.delacruz@email.com" → "ju***@email.com"
 */
export function anonymizeEmail(email: string | null): string {
  if (!email) return '—'
  const authStore = useAuthStore()
  if (authStore.hasRole('TELLER') || authStore.hasRole('CUSTOMER')) return email
  const [local, domain] = email.split('@')
  return `${local.slice(0, 2)}***@${domain}`
}
