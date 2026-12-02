import { defineStore } from 'pinia'
import { api } from '@/services/api'

export interface BrandingData {
  app_title: string
  footer_text: string | null
  app_logo_url: string | null
  favicon_url: string | null
  login_logo_url: string | null
}

const FALLBACK_TITLE = 'Skybod Care Pass'

/** Public branding (title, logos, footer) loaded once at start-up and updated when settings are saved. */
export const useBrandingStore = defineStore('branding', {
  state: () => ({
    appTitle: FALLBACK_TITLE,
    footerText: '© Skybod Healthcare Ltd. All rights reserved.' as string | null,
    appLogoUrl: null as string | null,
    faviconUrl: null as string | null,
    loginLogoUrl: null as string | null,
    loaded: false,
  }),
  actions: {
    async load() {
      try {
        this.apply((await api.get('/public/settings')).data.data)
      } catch {
        /* keep defaults: branding must never block the app */
      } finally {
        this.loaded = true
      }
    },
    apply(d: BrandingData) {
      this.appTitle = d.app_title || FALLBACK_TITLE
      this.footerText = d.footer_text
      this.appLogoUrl = d.app_logo_url
      this.faviconUrl = d.favicon_url
      this.loginLogoUrl = d.login_logo_url
      this.syncDocument()
    },
    /** Push the favicon into the page head. Titles are set per route (see router afterEach). */
    syncDocument() {
      if (typeof document === 'undefined') return
      let link = document.querySelector<HTMLLinkElement>('link[rel="icon"]')
      if (!link) {
        link = document.createElement('link')
        link.rel = 'icon'
        document.head.appendChild(link)
      }
      if (this.faviconUrl) {
        link.removeAttribute('type')
        link.href = this.faviconUrl
      }
    },
  },
})
