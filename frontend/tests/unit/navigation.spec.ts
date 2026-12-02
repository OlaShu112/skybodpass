import { describe, expect, it } from 'vitest'
import { navigation, allNavItems, adminPath, ADMIN_BASE } from '@/modules/Platform/navigation'

describe('super admin navigation', () => {
  it('contains the 13 specified groups', () => {
    expect(navigation.map((g) => g.label)).toEqual([
      'Overview', 'User Management', 'Compliance Management', 'Organisation Management', 'Recruitment & Workforce',
      'Customer Management', 'Finance', 'Referrals', 'Subscriptions', 'Communication', 'Reporting & Analytics',
      'Security & Access Control', 'System Administration',
    ])
  })

  it('has unique paths once duplicates are merged and every path is absolute', () => {
    const items = allNavItems()
    expect(new Set(items.map((i) => i.path)).size).toBe(items.length)
    expect(items.every((i) => i.path.startsWith('/'))).toBe(true)
  })

  it('protects built sections with a permission', () => {
    const roles = allNavItems().find((i) => i.path === '/security/roles')
    expect(roles?.permission).toBe('roles.view')
  })

  it('mounts portal links under /admin', () => {
    expect(ADMIN_BASE).toBe('/admin')
    expect(adminPath('/settings')).toBe('/admin/settings')
  })

  it('exposes settings and role management with permissions', () => {
    const items = allNavItems()
    expect(items.find((i) => i.path === '/settings')?.permission).toBe('settings.view')
    expect(items.find((i) => i.path === '/settings/roles')?.permission).toBe('roles.view')
  })
})
