import { describe, it, expect, vi, beforeEach } from 'vitest'
import { mount } from '@vue/test-utils'
import { createPinia, setActivePinia } from 'pinia'
import { createRouter, createMemoryHistory } from 'vue-router'
import LoginPage from '@/views/LoginPage.vue'

// Mock import.meta.env
vi.stubGlobal('import', {
  meta: {
    env: {
      VITE_API_URL: 'http://localhost',
      VITE_QUICK_LOGIN_ENABLED: 'true',
      MODE: 'development',
    },
  },
})

const router = createRouter({
  history: createMemoryHistory(),
  routes: [
    { path: '/login', component: LoginPage },
    { path: '/dashboard', component: { template: '<div>Dashboard</div>' } },
    { path: '/mfa', component: { template: '<div>MFA</div>' } },
    { path: '/register', component: { template: '<div>Register</div>' } },
  ],
})

describe('LoginPage', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
  })

  it('VT-1.1: renders email and password fields', () => {
    const wrapper = mount(LoginPage, {
      global: { plugins: [router, createPinia()] },
    })

    expect(wrapper.find('[data-testid="login-email-input"]').exists()).toBe(true)
    expect(wrapper.find('[data-testid="login-password-input"]').exists()).toBe(true)
  })

  it('VT-1.2: shows quick login panel when env allows', () => {
    const wrapper = mount(LoginPage, {
      global: { plugins: [router, createPinia()] },
    })

    expect(wrapper.find('[data-testid="quick-login-panel"]').exists()).toBe(true)
  })

  it('VT-1.2: quick login panel has 6 role buttons', () => {
    const wrapper = mount(LoginPage, {
      global: { plugins: [router, createPinia()] },
    })

    const panel = wrapper.find('[data-testid="quick-login-panel"]')
    expect(panel.findAll('button').length).toBe(6)
  })

  it('VT-1.4: displays error message on failed login', async () => {
    global.fetch = vi.fn().mockResolvedValue({
      json: () => Promise.resolve({
        success: false,
        error_code: 'AUTH_INVALID_CREDENTIALS',
        error_message: 'The provided credentials are incorrect.',
      }),
    })

    const wrapper = mount(LoginPage, {
      global: { plugins: [router, createPinia()] },
    })

    await wrapper.find('[data-testid="login-email-input"]').setValue('wrong@test.com')
    await wrapper.find('[data-testid="login-password-input"]').setValue('wrongpass')
    await wrapper.find('[data-testid="login-form"]').trigger('submit')

    // Wait for async
    await vi.waitFor(() => {
      expect(wrapper.find('[data-testid="login-error-message"]').exists()).toBe(true)
    })
  })

  it('VT-1.6: submit button exists and is enabled', () => {
    const wrapper = mount(LoginPage, {
      global: { plugins: [router, createPinia()] },
    })

    const button = wrapper.find('[data-testid="login-submit-button"]')
    expect(button.exists()).toBe(true)
    expect(button.attributes('disabled')).toBeUndefined()
  })
})
