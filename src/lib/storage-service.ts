import { Product, Client, Sale, Debt, Invoice, User, Project } from '@/types/models'

const STORAGE_KEYS = {
  USERS: 'nerra_users',
  PROJECTS: 'nerra_projects',
  PRODUCTS: 'nerra_products',
  CUSTOMERS: 'nerra_customers',
  TRANSACTIONS: 'nerra_transactions',
  RECEIVABLES: 'nerra_receivables',
  INVOICES: 'nerra_invoices',
  SYNC_QUEUE: 'nerra_sync_queue',
}

export const storage = {
  // Users
  getUsers: (): User[] => {
    if (typeof window === 'undefined') return []
    const data = localStorage.getItem(STORAGE_KEYS.USERS)
    return data ? JSON.parse(data) : []
  },

  saveUsers: (users: User[]) => {
    if (typeof window === 'undefined') return
    localStorage.setItem(STORAGE_KEYS.USERS, JSON.stringify(users))
    addToSyncQueue('users', users)
  },

  // Projects
  getProjects: (): Project[] => {
    if (typeof window === 'undefined') return []
    const data = localStorage.getItem(STORAGE_KEYS.PROJECTS)
    return data ? JSON.parse(data) : []
  },

  saveProjects: (projects: Project[]) => {
    if (typeof window === 'undefined') return
    localStorage.setItem(STORAGE_KEYS.PROJECTS, JSON.stringify(projects))
    addToSyncQueue('projects', projects)
  },

  // Products
  getProducts: (): Product[] => {
    if (typeof window === 'undefined') return []
    const data = localStorage.getItem(STORAGE_KEYS.PRODUCTS)
    return data ? JSON.parse(data) : []
  },

  saveProducts: (products: Product[]) => {
    if (typeof window === 'undefined') return
    localStorage.setItem(STORAGE_KEYS.PRODUCTS, JSON.stringify(products))
    addToSyncQueue('products', products)
  },

  // Customers (formerly Clients)
  getClients: (): Client[] => {
    if (typeof window === 'undefined') return []
    const data = localStorage.getItem(STORAGE_KEYS.CUSTOMERS)
    return data ? JSON.parse(data) : []
  },

  saveClients: (clients: Client[]) => {
    if (typeof window === 'undefined') return
    localStorage.setItem(STORAGE_KEYS.CUSTOMERS, JSON.stringify(clients))
    addToSyncQueue('customers', clients)
  },

  // Transactions (formerly Sales)
  getSales: (): Sale[] => {
    if (typeof window === 'undefined') return []
    const data = localStorage.getItem(STORAGE_KEYS.TRANSACTIONS)
    return data ? JSON.parse(data) : []
  },

  saveSales: (sales: Sale[]) => {
    if (typeof window === 'undefined') return
    localStorage.setItem(STORAGE_KEYS.TRANSACTIONS, JSON.stringify(sales))
    addToSyncQueue('transactions', sales)
  },

  // Receivables (formerly Debts)
  getDebts: (): Debt[] => {
    if (typeof window === 'undefined') return []
    const data = localStorage.getItem(STORAGE_KEYS.RECEIVABLES)
    return data ? JSON.parse(data) : []
  },

  saveDebts: (debts: Debt[]) => {
    if (typeof window === 'undefined') return
    localStorage.setItem(STORAGE_KEYS.RECEIVABLES, JSON.stringify(debts))
    addToSyncQueue('receivables', debts)
  },

  // Invoices
  getInvoices: (): Invoice[] => {
    if (typeof window === 'undefined') return []
    const data = localStorage.getItem(STORAGE_KEYS.INVOICES)
    return data ? JSON.parse(data) : []
  },

  saveInvoices: (invoices: Invoice[]) => {
    if (typeof window === 'undefined') return
    localStorage.setItem(STORAGE_KEYS.INVOICES, JSON.stringify(invoices))
    addToSyncQueue('invoices', invoices)
  },

  clearAll: () => {
    if (typeof window === 'undefined') return
    Object.values(STORAGE_KEYS).forEach(key => localStorage.removeItem(key))
  },
}

function addToSyncQueue(type: string, data: any) {
  if (typeof window === 'undefined') return
  const queue = JSON.parse(localStorage.getItem(STORAGE_KEYS.SYNC_QUEUE) || '[]')
  queue.push({
    type,
    data,
    timestamp: new Date().toISOString(),
  })
  localStorage.setItem(STORAGE_KEYS.SYNC_QUEUE, JSON.stringify(queue))
}

export const getSyncQueue = () => {
  if (typeof window === 'undefined') return []
  return JSON.parse(localStorage.getItem(STORAGE_KEYS.SYNC_QUEUE) || '[]')
}

export const clearSyncQueue = () => {
  if (typeof window === 'undefined') return
  localStorage.removeItem(STORAGE_KEYS.SYNC_QUEUE)
}
