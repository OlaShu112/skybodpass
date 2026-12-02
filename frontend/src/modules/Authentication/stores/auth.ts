import { defineStore } from 'pinia'
import { api, csrf } from '@/services/api'

export interface User { id: number; name: string; email: string; phone?: string | null; avatar_url?: string | null; type?: string; status?: string }
export interface Workspace { id: number; type: 'head_office' | 'franchise' | 'business'; name: string; slug: string; role: string }

interface MePayload { user: User; is_super_admin: boolean; roles: string[]; permissions: string[] }

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null as User | null,
    isSuperAdmin: false,
    roles: [] as string[],
    permissions: [] as string[],
    workspaces: [] as Workspace[],
    activeSlug: localStorage.getItem('skybodpass.workspace') as string | null,
    ready: false,
  }),
  getters: {
    isAuthenticated: (s) => !!s.user,
    activeWorkspace: (s) => s.workspaces.find((w) => w.slug === s.activeSlug) ?? null,
    /** Super admins can do everything; everyone else needs the permission key. */
    can: (s) => (key?: string | null) => !key || s.isSuperAdmin || s.permissions.includes(key),
  },
  actions: {
    /** Merge changes from the profile page so the topbar updates without a reload. */
    patchUser(partial: Partial<User>) {
      if (this.user) this.user = { ...this.user, ...partial }
    },
    apply(p: MePayload) {
      this.user = p.user
      this.isSuperAdmin = p.is_super_admin
      this.roles = p.roles
      this.permissions = p.permissions
    },
    async fetchUser() {
      try {
        this.apply((await api.get('/me')).data)
        await this.fetchWorkspaces()
      } catch {
        this.user = null
        this.permissions = []
        this.isSuperAdmin = false
      } finally {
        this.ready = true
      }
    },
    async fetchWorkspaces() {
      try {
        this.workspaces = (await api.get('/workspaces')).data.data
        if (!this.workspaces.some((w) => w.slug === this.activeSlug)) {
          this.switchWorkspace(this.workspaces[0]?.slug ?? null)
        }
      } catch {
        this.workspaces = []
      }
    },
    switchWorkspace(slug: string | null) {
      this.activeSlug = slug
      if (slug) localStorage.setItem('skybodpass.workspace', slug)
      else localStorage.removeItem('skybodpass.workspace')
    },
    async login(email: string, password: string) {
      await csrf()
      await api.post('/auth/login', { email, password })
      await this.fetchUser()
    },
    async logout() {
      try {
        await api.post('/auth/logout')
      } finally {
        this.user = null
        this.isSuperAdmin = false
        this.roles = []
        this.permissions = []
        this.workspaces = []
        this.switchWorkspace(null)
      }
    },
  },
})
