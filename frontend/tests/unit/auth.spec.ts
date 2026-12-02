import { setActivePinia, createPinia } from 'pinia'
import { beforeEach, describe, expect, it } from 'vitest'
import { useAuthStore } from '@/modules/Authentication/stores/auth'

describe('auth store', () => {
  beforeEach(() => setActivePinia(createPinia()))

  it('switches workspace and persists the slug', () => {
    const auth = useAuthStore()
    auth.switchWorkspace('birmingham')
    expect(auth.activeSlug).toBe('birmingham')
    expect(localStorage.getItem('skybodpass.workspace')).toBe('birmingham')
  })
})
