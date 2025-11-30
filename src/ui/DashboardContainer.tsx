'use client'

import { useAppStore } from '@/hooks/useAppStore'
import { NavigationSidebar } from '../NavigationSidebar'
import { HeaderBar } from '../HeaderBar'
import { PageLoadingBar } from '../PageLoadingBar'

export function DashboardContainer({ children }: { children: React.ReactNode }) {
  const { theme } = useAppStore()

  return (
    <div className={`${theme === 'dark' ? 'bg-gray-900' : 'bg-gray-50'} min-h-screen`}>
      <NavigationSidebar />
      <HeaderBar />
      <main className="ml-64 mt-16 p-6">
        <PageLoadingBar>{children}</PageLoadingBar>
      </main>
    </div>
  )
}
