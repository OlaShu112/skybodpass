/// <reference types="vite/client" />
import 'vue-router'

declare module 'vue-router' {
  interface RouteMeta {
    auth?: boolean
    guest?: boolean
    title?: string
    /** Permission key required to open this route (super admins always pass). */
    permission?: string
  }
}
