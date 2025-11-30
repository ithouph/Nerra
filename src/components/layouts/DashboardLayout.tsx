'use client'

import { useAppStore } from '@/store/app'
import { Sidebar } from '../Sidebar'
import { TopBar } from '../TopBar'
import { PageTransition } from '../PageTransition'

export function DashboardLayout({ children }: { children: React.ReactNode }) {
  const { theme } = useAppStore()

  return (
    <div className={`${theme === 'dark' ? 'bg-gray-900' : 'bg-gray-50'} min-h-screen`}>
      <Sidebar />
      <TopBar />
      <main className="ml-64 mt-16 p-6">
        <PageTransition>{children}</PageTransition>
      </main>
    </div>
  )
}
