/**
 * Super Admin sidebar. Data-driven: add a group or item here and the sidebar, the
 * topbar search and the router placeholders all pick it up.
 * `permission` hides an item from users who lack it. `soon: true` = planned, not built yet.
 */
/** The admin portal lives under /admin; the public website owns "/". Item paths below are relative to it. */
export const ADMIN_BASE = '/admin'
export const adminPath = (path: string): string => (path === '/' ? ADMIN_BASE : ADMIN_BASE + path)

export interface NavItem { label: string; path: string; icon: string; permission?: string; soon?: boolean }
export interface NavGroup { key: string; label: string; icon: string; items: NavItem[] }

const i = (label: string, path: string, icon: string, permission?: string, soon = false): NavItem => ({ label, path, icon, permission, soon })
const s = (label: string, path: string, icon: string): NavItem => i(label, path, icon, undefined, true)

export const navigation: NavGroup[] = [
  {
    key: 'overview', label: 'Overview', icon: 'dashboard', items: [
      i('Dashboard', '/', 'dashboard', 'dashboard.view'),
      i('Verification Queue', '/compliance/verification-queue', 'shield', 'verification.view'),
      s('Tasks and Approvals', '/tasks', 'tasks'),
      s('Activity Centre', '/activity', 'activity'),
    ],
  },
  {
    key: 'users', label: 'User Management', icon: 'users', items: [
      i('All Users', '/users', 'users', 'users.view'),
      i('Carers and Workers', '/users/workers', 'user-check', 'users.view'),
      i('Providers', '/users/providers', 'building', 'users.view'),
      i('Administrators', '/users/administrators', 'user-cog', 'users.view'),
      i('Staff Accounts', '/users/staff', 'user', 'users.view'),
      i('Referral Partners', '/users/referral-partners', 'gift', 'users.view'),
      s('Invitations', '/users/invitations', 'mail'),
      i('Suspended Accounts', '/users/suspended', 'user-x', 'users.view'),
    ],
  },
  {
    key: 'compliance', label: 'Compliance Management', icon: 'shield', items: [
      i('Compliance Overview', '/compliance', 'gauge', 'compliance.view'),
      i('Verification Queue', '/compliance/verification-queue', 'shield', 'verification.view'),
      i('Compliance Passports', '/compliance/passports', 'file-check', 'compliance.view'),
      i('Evidence Management', '/compliance/evidence', 'folder', 'evidence.view'),
      s('Document Verification', '/compliance/document-verification', 'file'),
      i('Compliance Overrides', '/compliance/overrides', 'sliders', 'compliance.view'),
      i('Compliance Requirements', '/compliance/requirements', 'list', 'compliance.view'),
      s('Compliance Scoring', '/compliance/scoring', 'gauge'),
      i('Expiring Documents', '/compliance/expiring', 'clock', 'compliance.view'),
      i('Compliance History', '/compliance/history', 'history', 'compliance.view'),
    ],
  },
  {
    key: 'organisation', label: 'Organisation Management', icon: 'building', items: [
      s('Head Office', '/organisation/head-office', 'building'),
      i('Franchises', '/franchises', 'store', 'franchises.view'),
      i('Territories', '/territories', 'map', 'territories.view'),
      i('Independent Businesses', '/businesses', 'briefcase', 'businesses.view'),
      s('Organisation Memberships', '/organisation/memberships', 'link'),
      s('Workforce Sharing', '/organisation/workforce-sharing', 'network'),
    ],
  },
  {
    key: 'workforce', label: 'Recruitment & Workforce', icon: 'user-plus', items: [
      s('Recruitment', '/recruitment', 'user-plus'),
      s('Applications', '/recruitment/applications', 'file'),
      s('Onboarding', '/recruitment/onboarding', 'tasks'),
      s('Jobs and Vacancies', '/workforce/jobs', 'briefcase'),
      s('Placements', '/workforce/placements', 'calendar-check'),
      s('Scheduling', '/workforce/scheduling', 'calendar'),
      s('Timesheets', '/workforce/timesheets', 'timer'),
    ],
  },
  {
    key: 'customers', label: 'Customer Management', icon: 'target', items: [
      s('CRM Dashboard', '/crm', 'target'),
      s('Leads and Prospects', '/crm/leads', 'filter'),
      s('Clients', '/crm/clients', 'building'),
      s('Contacts', '/crm/contacts', 'contact'),
      s('Sales Pipeline', '/crm/pipeline', 'chart'),
      s('Contracts and Agreements', '/crm/contracts', 'signature'),
    ],
  },
  {
    key: 'finance', label: 'Finance', icon: 'pound', items: [
      s('Financial Overview', '/finance', 'pound'),
      s('Client Invoices', '/finance/client-invoices', 'receipt'),
      s('Worker Invoices', '/finance/worker-invoices', 'receipt'),
      s('Payments', '/finance/payments', 'card'),
      s('Expenses', '/finance/expenses', 'wallet'),
      s('Credit Notes', '/finance/credit-notes', 'file'),
      s('Franchise Royalties', '/finance/royalties', 'percent'),
      s('Reconciliation', '/finance/reconciliation', 'scale'),
      s('Financial Reports', '/finance/reports', 'chart'),
    ],
  },
  {
    key: 'referrals', label: 'Referrals', icon: 'gift', items: [
      s('Referral Overview', '/referrals', 'gift'),
      s('Referral Accounts', '/referrals/accounts', 'users'),
      s('Referral Tracking', '/referrals/tracking', 'activity'),
      s('Bonus Rules', '/referrals/bonus-rules', 'sliders'),
      s('Bonus Approvals', '/referrals/bonus-approvals', 'check'),
      s('Commissions', '/referrals/commissions', 'percent'),
      s('Referral Statements', '/referrals/statements', 'file'),
    ],
  },
  {
    key: 'subscriptions', label: 'Subscriptions', icon: 'layers', items: [
      s('Subscription Overview', '/subscriptions', 'layers'),
      s('Subscription Plans', '/subscriptions/plans', 'list'),
      s('Active Subscriptions', '/subscriptions/active', 'check'),
      s('Billing', '/subscriptions/billing', 'card'),
      s('Subscription History', '/subscriptions/history', 'history'),
    ],
  },
  {
    key: 'communication', label: 'Communication', icon: 'message', items: [
      s('Messages', '/communication/messages', 'message'),
      s('Email Templates', '/communication/templates', 'template'),
      s('Notifications', '/communication/notifications', 'bell'),
      s('Announcements', '/communication/announcements', 'megaphone'),
      s('Automation Rules', '/communication/automation', 'zap'),
      s('Delivery Logs', '/communication/delivery-logs', 'send'),
    ],
  },
  {
    key: 'reporting', label: 'Reporting & Analytics', icon: 'chart', items: [
      s('Platform Analytics', '/reports/analytics', 'chart'),
      s('Compliance Reports', '/reports/compliance', 'shield'),
      s('Recruitment Reports', '/reports/recruitment', 'user-plus'),
      s('Franchise Reports', '/reports/franchises', 'store'),
      s('Business Reports', '/reports/businesses', 'briefcase'),
      s('Financial Reports', '/finance/reports', 'chart'),
      s('Data Exports', '/reports/exports', 'download'),
    ],
  },
  {
    key: 'security', label: 'Security & Access Control', icon: 'lock', items: [
      i('Roles', '/security/roles', 'key', 'roles.view'),
      i('Permissions', '/security/permissions', 'lock', 'roles.view'),
      i('Role Assignments', '/security/role-assignments', 'user-cog', 'roles.view'),
      i('Active Sessions', '/security/sessions', 'monitor', 'security.view'),
      i('Login History', '/security/login-history', 'login', 'security.view'),
      i('Security Events', '/security/events', 'alert', 'security.view'),
      i('Audit Logs', '/security/audit-logs', 'scroll', 'audit.view'),
      s('Data Protection', '/security/data-protection', 'database'),
    ],
  },
  {
    key: 'system', label: 'System Administration', icon: 'settings', items: [
      i('Platform Settings', '/settings', 'settings', 'settings.view'),
      i('Branding', '/settings/branding', 'palette', 'settings.view'),
      i('Role Management', '/settings/roles', 'key', 'roles.view'),
      s('Document Categories', '/system/document-categories', 'tree'),
      s('System Health', '/system/health', 'heart'),
      s('Background Jobs', '/system/jobs', 'cpu'),
      s('Scheduled Tasks', '/system/scheduled-tasks', 'clock'),
      s('Backups', '/system/backups', 'disk'),
      s('Integrations', '/system/integrations', 'plug'),
      s('Maintenance Mode', '/system/maintenance', 'wrench'),
    ],
  },
]

/** All unique items (a few appear in two groups). */
export const allNavItems = (): NavItem[] => {
  const seen = new Map<string, NavItem>()
  navigation.forEach((g) => g.items.forEach((it) => { if (!seen.has(it.path)) seen.set(it.path, it) }))
  return [...seen.values()]
}
