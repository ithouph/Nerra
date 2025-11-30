// Store Types
export const STORE_TYPES = [
  'retail',
  'food',
  'pharmacy',
  'electronics',
  'clothing',
] as const

export type StoreType = typeof STORE_TYPES[number]

// Project Types (6 custom types)
export const PROJECT_TYPES = [
  'ecommerce',
  'saas',
  'blog',
  'portfolio',
  'mobile_app',
  'custom',
] as const

export type ProjectType = typeof PROJECT_TYPES[number]

// Programming Languages
export const PROGRAMMING_LANGUAGES = [
  'javascript',
  'typescript',
  'python',
  'java',
  'csharp',
  'php',
  'ruby',
  'go',
  'rust',
] as const

export type ProgrammingLanguage = typeof PROGRAMMING_LANGUAGES[number]

// User
export interface User {
  id: string
  email: string
  name: string
  avatar?: string
  createdAt: string
  updatedAt: string
}

// Project
export interface Project {
  id: string
  userId: string
  name: string
  description: string
  type: ProjectType
  language: ProgrammingLanguage
  setup: boolean
  createdAt: string
  updatedAt: string
}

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

// Sale / Transaction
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

// Debt / Receivable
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
