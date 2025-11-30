import { createClient } from '@supabase/supabase-js'
import { storage, getSyncQueue, clearSyncQueue } from './storage-service'

const SUPABASE_URL = process.env.NEXT_PUBLIC_SUPABASE_URL || ''
const SUPABASE_KEY = process.env.NEXT_PUBLIC_SUPABASE_ANON_KEY || ''

export const supabase = SUPABASE_URL && SUPABASE_KEY 
  ? createClient(SUPABASE_URL, SUPABASE_KEY)
  : null

let isOnline = typeof navigator !== 'undefined' ? navigator.onLine : true

if (typeof window !== 'undefined') {
  window.addEventListener('online', () => {
    isOnline = true
    syncWithSupabase()
  })
  window.addEventListener('offline', () => {
    isOnline = false
  })
}

export const isSupabaseAvailable = () => isOnline && supabase !== null

export async function syncWithSupabase() {
  if (!isSupabaseAvailable()) return

  try {
    const queue = getSyncQueue()
    
    for (const item of queue) {
      switch (item.type) {
        case 'users':
          await supabase?.from('users').upsert(item.data)
          break
        case 'projects':
          await supabase?.from('projects').upsert(item.data)
          break
        case 'products':
          await supabase?.from('products').upsert(item.data)
          break
        case 'customers':
          await supabase?.from('customers').upsert(item.data)
          break
        case 'transactions':
          await supabase?.from('transactions').upsert(item.data)
          break
        case 'receivables':
          await supabase?.from('receivables').upsert(item.data)
          break
        case 'invoices':
          await supabase?.from('invoices').upsert(item.data)
          break
      }
    }

    clearSyncQueue()
  } catch (error) {
    console.error('Sync error:', error)
  }
}

// Periodic sync
if (typeof window !== 'undefined') {
  setInterval(() => {
    if (isSupabaseAvailable()) {
      syncWithSupabase()
    }
  }, 30000)
}
