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
  themeMode: 'auto' | 'light' | 'dark'
  setTheme: (theme: 'light' | 'dark') => void
  setThemeMode: (mode: 'auto' | 'light' | 'dark') => void
  toggleTheme: () => void
  getEffectiveTheme: () => 'light' | 'dark'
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

// Helper to detect system theme preference
const getSystemTheme = (): 'light' | 'dark' => {
  if (typeof window !== 'undefined') {
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
  }
  return 'light'
}

export const useAppStore = create<AppStore>((set, get) => ({
  theme: typeof window !== 'undefined' ? getSystemTheme() : 'light',
  themeMode: 'auto',
  setTheme: (theme) => set({ theme }),
  setThemeMode: (mode) => {
    if (mode === 'auto') {
      set({ themeMode: mode, theme: getSystemTheme() })
      // Listen for system theme changes
      if (typeof window !== 'undefined') {
        const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)')
        const handleChange = (e: MediaQueryListEvent) => {
          set({ theme: e.matches ? 'dark' : 'light' })
        }
        mediaQuery.addEventListener('change', handleChange)
      }
    } else {
      set({ themeMode: mode, theme: mode })
    }
  },
  toggleTheme: () => set((state) => ({ theme: state.theme === 'light' ? 'dark' : 'light', themeMode: 'light' })),
  getEffectiveTheme: () => {
    const state = get()
    if (state.themeMode === 'auto') {
      return getSystemTheme()
    }
    return state.theme
  },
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
