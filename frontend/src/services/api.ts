import axios from 'axios'

/** Axios instance for the Laravel API (Sanctum cookie auth). */
export const api = axios.create({
  baseURL: '/api',
  withCredentials: true,
  withXSRFToken: true,
  headers: { Accept: 'application/json' },
})

/** Fetch the CSRF cookie before login. */
export const csrf = () => axios.get('/sanctum/csrf-cookie', { withCredentials: true })

// Attach the active workspace to every request so the server can enforce tenant isolation.
api.interceptors.request.use((config) => {
  const slug = localStorage.getItem('skybodpass.workspace')
  if (slug) config.headers['X-Tenant'] = slug
  return config
})
