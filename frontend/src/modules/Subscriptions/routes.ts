import type { RouteRecordRaw } from 'vue-router'

/** Routes shown inside the authenticated app layout (sidebar + topbar). */
export const appRoutes: RouteRecordRaw[] = []

/** Routes shown outside the layout (login, public pages). */
export const publicRoutes: RouteRecordRaw[] = []
