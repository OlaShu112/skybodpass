import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'
import { useBrandingStore } from '@/modules/Settings/stores/branding'
import './styles/theme.css'

const app = createApp(App).use(createPinia()).use(router)

// Branding (title, logos, favicon, footer) is public and loads in parallel with the first route.
useBrandingStore().load()

app.mount('#app')
