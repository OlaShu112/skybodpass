import { api } from '@/services/api'

/** Download an authenticated file; surfaces the server's JSON error (e.g. failed integrity check). */
export async function downloadFile(url: string, filename: string): Promise<void> {
  try {
    const res = await api.get(url, { responseType: 'blob' })
    const href = URL.createObjectURL(res.data)
    const a = document.createElement('a')
    a.href = href
    a.download = filename
    a.click()
    URL.revokeObjectURL(href)
  } catch (e: any) {
    const blob = e.response?.data
    if (blob instanceof Blob) {
      try { throw new Error(JSON.parse(await blob.text()).message) } catch (inner: any) { throw inner instanceof SyntaxError ? new Error('Download failed.') : inner }
    }
    throw new Error('Download failed.')
  }
}
