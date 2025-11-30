'use client'

import { useAppStore } from '@/hooks/useAppStore'

export function AuthContainer({ children }: { children: React.ReactNode }) {
  const { theme } = useAppStore()

  return (
    <div
      className={`min-h-screen ${
        theme === 'dark'
          ? 'bg-gray-900'
          : 'bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50'
      } flex items-center justify-center p-4`}
    >
      {children}
    </div>
  )
}
