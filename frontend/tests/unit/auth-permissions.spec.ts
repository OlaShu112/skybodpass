import { setActivePinia, createPinia } from 'pinia'
import { beforeEach, describe, expect, it } from 'vitest'
import { useAuthStore } from '@/modules/Authentication/stores/auth'

describe('auth store permissions', () => {
  beforeEach(() => setActivePinia(createPinia()))

  it('allows everything for a super admin', () => {
    const auth = useAuthStore()
    auth.isSuperAdmin = true
    expect(auth.can('roles.delete')).toBe(true)
  })

  it('only allows granted permissions otherwise', () => {
    const auth = useAuthStore()
    auth.permissions = ['users.view']
    expect(auth.can('users.view')).toBe(true)
    expect(auth.can('users.delete')).toBe(false)
    expect(auth.can(undefined)).toBe(true) // routes/items with no requirement
  })
})
