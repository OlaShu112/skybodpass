import { defineStore } from 'pinia'
import { api } from '@/services/api'

export interface DashboardData {
  stats: Record<string, number>
  compliance_status: { compliant: number; action_required: number; non_compliant: number; not_assessed: number; total: number }
  verification_activity: { date: string; label: string; count: number }[]
  verification_queue: { id: number; applicant: string; document: string; priority: string; status: string }[]
}

export const useDashboardStore = defineStore('dashboard', {
  state: () => ({ data: null as DashboardData | null, loading: false, error: '' }),
  getters: { pending: (s) => s.data?.stats.pending_verification ?? 0 },
  actions: {
    async load() {
      this.loading = true
      this.error = ''
      try {
        this.data = (await api.get('/admin/dashboard')).data.data
      } catch (e: any) {
        this.error = e.response?.data?.message ?? 'Unable to load the dashboard.'
      } finally {
        this.loading = false
      }
    },
  },
})
