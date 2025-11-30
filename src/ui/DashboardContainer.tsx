'use client'

import { useAppStore } from '@/hooks/useAppStore'
import { NavBar } from './NavBar'
import { PageLoadingBar } from './PageLoadingBar'

export function DashboardContainer({ children }: { children: React.ReactNode }) {
  const { theme } = useAppStore()

  return (
    <div className={`${theme === 'dark' ? 'bg-gray-900' : 'bg-gray-50'} min-h-screen`}>
      <NavBar />
      <main className="lg:ml-64 lg:mt-0 mt-16 p-4 lg:p-6">
        <PageLoadingBar>{children}</PageLoadingBar>
      </main>
    </div>
  )
}
