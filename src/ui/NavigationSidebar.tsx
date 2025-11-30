'use client'

import { useAppStore } from '@/hooks/useAppStore'
import Link from 'next/link'
import { useRouter } from 'next/router'
import {
  ShoppingCart,
  Users,
  BarChart3,
  AlertCircle,
  Settings,
  LogOut,
  Home,
  Package,
  FileText,
} from 'lucide-react'

const menuItems = [
  { href: '/app', label: 'Dashboard', icon: Home },
  { href: '/app/inventory/products', label: 'Products', icon: Package },
  { href: '/app/inventory/clients', label: 'Clients', icon: Users },
  { href: '/app/sales', label: 'Sales', icon: ShoppingCart },
  { href: '/app/sales/invoices', label: 'Invoices', icon: FileText },
  { href: '/app/finance', label: 'Debts', icon: AlertCircle },
  { href: '/statistics', label: 'Analytics', icon: BarChart3 },
  { href: '/app/admin/settings', label: 'Settings', icon: Settings },
]

export function NavigationSidebar() {
  const { theme } = useAppStore()
  const router = useRouter()

  const handleLogout = () => {
    localStorage.removeItem('auth-token')
    router.push('/auth')
  }

  return (
    <aside
      className={`${
        theme === 'dark' ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200'
      } border-r h-screen fixed left-0 top-0 w-64 overflow-y-auto`}
    >
      {/* Logo */}
      <div className="p-6 border-b border-gray-700">
        <h1 className="text-2xl font-bold text-blue-600">Nerra</h1>
      </div>

      {/* Menu Items */}
      <nav className="p-4 space-y-2">
        {menuItems.map((item) => {
          const Icon = item.icon
          const isActive = router.pathname === item.href

          return (
            <Link key={item.href} href={item.href}>
              <div
                className={`flex items-center gap-3 px-4 py-3 rounded-lg transition cursor-pointer ${
                  isActive
                    ? 'bg-blue-600 text-white'
                    : theme === 'dark'
                      ? 'text-gray-300 hover:bg-gray-700'
                      : 'text-gray-700 hover:bg-gray-100'
                }`}
              >
                <Icon size={20} />
                <span className="font-medium">{item.label}</span>
              </div>
            </Link>
          )
        })}
      </nav>

      {/* Logout */}
      <div className="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-700">
        <button
          onClick={handleLogout}
          className="w-full flex items-center gap-3 px-4 py-3 rounded-lg bg-red-600 text-white hover:bg-red-700 transition font-medium"
        >
          <LogOut size={20} />
          Sign Out
        </button>
      </div>
    </aside>
  )
}
