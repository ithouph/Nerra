'use client'

import { useAppStore } from '@/hooks/useAppStore'
import { ThemeSwitch } from './ThemeSwitch'
import { useEffect, useState } from 'react'
import { isSupabaseAvailable } from '@/services/db-service'

export function HeaderBar() {
  const { theme } = useAppStore()
  const [online, setOnline] = useState(true)

  useEffect(() => {
    const checkOnline = () => setOnline(isSupabaseAvailable())
    checkOnline()
    const interval = setInterval(checkOnline, 5000)
    return () => clearInterval(interval)
  }, [])

  return (
    <header
      className={`fixed top-0 right-0 left-64 h-16 ${
        theme === 'dark' ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200'
      } border-b shadow-sm flex items-center justify-between px-6`}
    >
      <div className="flex items-center gap-2">
        <div className={`w-3 h-3 rounded-full ${online ? 'bg-green-500' : 'bg-red-500'}`} />
        <span className="text-sm font-medium">{online ? 'Online' : 'Offline'}</span>
      </div>

      <ThemeSwitch />
    </header>
  )
}
