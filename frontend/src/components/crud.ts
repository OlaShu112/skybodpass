import type { Column } from './DataTable.vue'

export interface CrudField {
  key: string
  label: string
  type: 'text' | 'email' | 'password' | 'select' | 'textarea' | 'number' | 'checkbox' | 'date' | 'tags'
  options?: { value: any; label: string }[]
  optionsUrl?: string          // GET returning { data: [...] }
  optionLabel?: string         // default 'name'
  optionValue?: string         // default 'id'
  required?: boolean
  createOnly?: boolean         // shown only when creating (e.g. password)
  help?: string
  default?: any
}

export interface CrudAction {
  label: string
  url: (row: any) => string
  method?: 'post' | 'put' | 'delete'
  body?: (row: any) => any
  show?: (row: any) => boolean
  permission?: string
  confirm?: string
  danger?: boolean
}

export interface CrudConfig {
  title: string
  subtitle?: string
  entity: string                       // singular noun, e.g. "franchise"
  endpoint: string                     // e.g. /admin/franchises
  columns: Column[]
  badges?: string[]                    // column keys rendered as status badges
  traffic?: string[]                   // column keys rendered as traffic lights
  fields?: CrudField[]
  permissions?: { create?: string; update?: string; delete?: string }
  readOnly?: boolean
  noEdit?: boolean                     // create/delete only (e.g. overrides)
  actions?: CrudAction[]
  filters?: { key: string; label: string; options: { value: string; label: string }[] }[]
  defaultParams?: Record<string, any>
  defaultSort?: string
  defaultDir?: 'asc' | 'desc'
  searchPlaceholder?: string
  createLabel?: string
}
