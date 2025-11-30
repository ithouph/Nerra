import { Product, Client, Sale, Debt, Invoice } from '@/types/models'

const STORAGE_KEYS = {
  PRODUCTS: 'ms_shop_products',
  CLIENTS: 'ms_shop_clients',
  SALES: 'ms_shop_sales',
  DEBTS: 'ms_shop_debts',
  INVOICES: 'ms_shop_invoices',
  SYNC_QUEUE: 'ms_shop_sync_queue',
}

export const storage = {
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

  // Clients
  getClients: (): Client[] => {
    if (typeof window === 'undefined') return []
    const data = localStorage.getItem(STORAGE_KEYS.CLIENTS)
    return data ? JSON.parse(data) : []
  },

  saveClients: (clients: Client[]) => {
    if (typeof window === 'undefined') return
    localStorage.setItem(STORAGE_KEYS.CLIENTS, JSON.stringify(clients))
    addToSyncQueue('clients', clients)
  },

  // Sales
  getSales: (): Sale[] => {
    if (typeof window === 'undefined') return []
    const data = localStorage.getItem(STORAGE_KEYS.SALES)
    return data ? JSON.parse(data) : []
  },

  saveSales: (sales: Sale[]) => {
    if (typeof window === 'undefined') return
    localStorage.setItem(STORAGE_KEYS.SALES, JSON.stringify(sales))
    addToSyncQueue('sales', sales)
  },

  // Debts
  getDebts: (): Debt[] => {
    if (typeof window === 'undefined') return []
    const data = localStorage.getItem(STORAGE_KEYS.DEBTS)
    return data ? JSON.parse(data) : []
  },

  saveDebts: (debts: Debt[]) => {
    if (typeof window === 'undefined') return
    localStorage.setItem(STORAGE_KEYS.DEBTS, JSON.stringify(debts))
    addToSyncQueue('debts', debts)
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
