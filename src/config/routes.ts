// Route Configuration for Nerra

export const routes = {
  // Public Routes
  home: '/',
  
  // Auth Routes
  auth: '/auth',
  authCallback: '/auth/callback',
  authOnboarding: '/auth/onboarding',
  
  // App Routes - Dashboard
  dashboard: '/app',
  
  // App Routes - Inventory
  inventory: {
    products: '/app/inventory/products',
    clients: '/app/inventory/clients',
  },
  
  // App Routes - Sales
  sales: {
    index: '/app/sales',
    invoices: '/app/sales/invoices',
  },
  
  // App Routes - Finance
  finance: {
    debts: '/app/finance',
    statistics: '/app/finance/statistics',
  },
  
  // App Routes - Admin
  admin: {
    settings: '/app/admin/settings',
  },
}

// Protected Routes (require authentication)
export const protectedRoutes = [
  '/app',
  '/app/inventory/products',
  '/app/inventory/clients',
  '/app/sales',
  '/app/sales/invoices',
  '/app/finance',
  '/app/finance/statistics',
  '/app/admin/settings',
]

// Public Routes (no authentication required)
export const publicRoutes = [
  '/',
  '/auth',
  '/auth/callback',
  '/auth/onboarding',
]

// Route Groups for Navigation
export const routeGroups = {
  inventory: {
    label: 'Inventory',
    routes: [
      { path: routes.inventory.products, label: 'Products', icon: 'ShoppingCart' },
      { path: routes.inventory.clients, label: 'Customers', icon: 'Users' },
    ],
  },
  sales: {
    label: 'Sales',
    routes: [
      { path: routes.sales.index, label: 'Transactions', icon: 'TrendingUp' },
      { path: routes.sales.invoices, label: 'Invoices', icon: 'FileText' },
    ],
  },
  finance: {
    label: 'Finance',
    routes: [
      { path: routes.finance.debts, label: 'Receivables', icon: 'DollarSign' },
      { path: routes.finance.statistics, label: 'Statistics', icon: 'BarChart3' },
    ],
  },
  admin: {
    label: 'Settings',
    routes: [
      { path: routes.admin.settings, label: 'Settings', icon: 'Settings' },
    ],
  },
}
