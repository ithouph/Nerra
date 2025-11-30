import { create } from 'zustand'
import { UserPreferences, StoreType } from '@/types/models'

export interface User {
  id: string
  email: string
  name: string
  avatar?: string
}

interface AppStore {
  theme: 'light' | 'dark'
  setTheme: (theme: 'light' | 'dark') => void
  toggleTheme: () => void
  isOnline: boolean
  setIsOnline: (online: boolean) => void
  user: User | null
  setUser: (user: User | null) => void
  preferences: UserPreferences
  setPreferences: (prefs: Partial<UserPreferences>) => void
  storeType: StoreType | null
  setStoreType: (type: StoreType) => void
  invoiceEnabled: boolean
  setInvoiceEnabled: (enabled: boolean) => void
}

export const useAppStore = create<AppStore>((set) => ({
  theme: 'light',
  setTheme: (theme) => set({ theme }),
  toggleTheme: () => set((state) => ({ theme: state.theme === 'light' ? 'dark' : 'light' })),
  isOnline: true,
  setIsOnline: (online) => set({ isOnline: online }),
  user: null,
  setUser: (user) => set({ user }),
  preferences: {
    storeType: null,
    invoiceEnabled: false,
    storeSetup: false,
  },
  setPreferences: (prefs) =>
    set((state) => ({
      preferences: { ...state.preferences, ...prefs },
    })),
  storeType: null,
  setStoreType: (type: StoreType) => set({ storeType: type }),
  invoiceEnabled: false,
  setInvoiceEnabled: (enabled: boolean) => set({ invoiceEnabled: enabled }),
}))
