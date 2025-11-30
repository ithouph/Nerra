import { create } from 'zustand'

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
}

export const useAppStore = create<AppStore>((set) => ({
  theme: 'light',
  setTheme: (theme) => set({ theme }),
  toggleTheme: () => set((state) => ({ theme: state.theme === 'light' ? 'dark' : 'light' })),
  isOnline: true,
  setIsOnline: (online) => set({ isOnline: online }),
  user: null,
  setUser: (user) => set({ user }),
}))
