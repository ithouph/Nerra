export interface Product {
  id: string
  name: string
  category: string
  price: number
  quantity: number
  date: string
}

export interface Client {
  id: string
  name: string
  phone: string
  address: string
  email: string
  isPrimary: boolean
  date: string
}

export interface Sale {
  id: string
  clientId: string
  items: SaleItem[]
  total: number
  date: string
}

export interface SaleItem {
  productId: string
  quantity: number
  price: number
}

export interface Debt {
  id: string
  clientId: string
  amount: number
  paid: number
  date: string
}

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
