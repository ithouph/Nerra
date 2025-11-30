// Store Types
export const STORE_TYPES = [
  'retail',
  'food',
  'pharmacy',
  'electronics',
  'clothing',
] as const

export type StoreType = typeof STORE_TYPES[number]

// User Preferences
export interface UserPreferences {
  storeType: StoreType | null
  invoiceEnabled: boolean | null
  storeSetup: boolean
}

// Product
export interface Product {
  id: string
  name: string
  category: string
  price: number
  quantity: number
  date: string
}

// Client
export interface Client {
  id: string
  firstName: string
  lastName: string
  phone: string
  email?: string
  address?: string
  isPrimary: boolean
  date: string
}

// Sale
export interface Sale {
  id: string
  clientId?: string
  items: SaleItem[]
  total: number
  invoiceId?: string
  date: string
}

export interface SaleItem {
  productId: string
  quantity: number
  price: number
}

// Debt
export interface Debt {
  id: string
  clientId: string
  amount: number
  paid: number
  date: string
}

// Invoice
export interface Invoice {
  id: string
  clientId: string
  items: InvoiceItem[]
  total: number
  date: string
  status: 'draft' | 'sent' | 'paid'
}

export interface InvoiceItem {
  productId: string
  quantity: number
  price: number
}
