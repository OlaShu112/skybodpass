import { defineStore } from 'pinia'

const KEY = 'skybodpass.ui'
const load = (): any => {
  try { return JSON.parse(localStorage.getItem(KEY) || '{}') } catch { return {} }
}

/** Per-viewer UI preferences: sidebar state and which dashboard widgets are shown. */
export const useUiStore = defineStore('ui', {
  state: () => {
    const saved = load()
    return {
      collapsed: !!saved.collapsed,
      openGroups: (saved.openGroups ?? {}) as Record<string, boolean>,
      widgets: { stats: true, compliance: true, activity: true, queue: true, ...(saved.widgets ?? {}) } as Record<string, boolean>,
    }
  },
  actions: {
    persist() {
      try {
        localStorage.setItem(KEY, JSON.stringify({ collapsed: this.collapsed, openGroups: this.openGroups, widgets: this.widgets }))
      } catch { /* storage unavailable */ }
    },
    toggleCollapsed() { this.collapsed = !this.collapsed; this.persist() },
    setGroup(key: string, open: boolean) { this.openGroups[key] = open; this.persist() },
    toggleWidget(key: string) { this.widgets[key] = !this.widgets[key]; this.persist() },
  },
})
