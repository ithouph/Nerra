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
  ChevronDown,
  Menu,
  X,
} from 'lucide-react'
import { useState } from 'react'

const navItems = [
  { href: '/app', label: 'Dashboard', icon: Home },
  { href: '/app/inventory/products', label: 'Products', icon: Package },
  { href: '/app/inventory/clients', label: 'Clients', icon: Users },
  { href: '/app/sales', label: 'Sales', icon: ShoppingCart },
  { href: '/app/sales/invoices', label: 'Invoices', icon: FileText },
  { href: '/app/finance', label: 'Debts', icon: AlertCircle },
  { href: '/statistics', label: 'Analytics', icon: BarChart3 },
  { href: '/app/admin/settings', label: 'Settings', icon: Settings },
]

export function NavBar() {
  const { theme } = useAppStore()
  const router = useRouter()
  const [isOpen, setIsOpen] = useState(false)

  const handleLogout = () => {
    localStorage.removeItem('auth-token')
    router.push('/auth')
  }

  return (
    <>
      {/* Desktop Sidebar */}
      <aside
        className={`hidden lg:fixed lg:left-0 lg:top-0 lg:flex lg:flex-col lg:w-64 lg:h-screen lg:border-r ${
          theme === 'dark'
            ? 'lg:bg-gray-800 lg:border-gray-700'
            : 'lg:bg-white lg:border-gray-200'
        }`}
      >
        {/* Logo */}
        <div className="p-6 border-b border-gray-700 bg-gradient-to-br from-blue-600 to-blue-500">
          <Link href="/dashboard">
            <h1 className="text-2xl font-bold text-white cursor-pointer drop-shadow-lg">
              ✨ Nerra
            </h1>
            <p className="text-xs text-blue-100 mt-1">Store Management</p>
          </Link>
        </div>

        {/* Menu Items */}
        <nav className="flex-1 p-4 space-y-2 overflow-y-auto">
          {navItems.map((item) => {
            const Icon = item.icon
            const isActive = router.pathname === item.href

            return (
              <Link key={item.href} href={item.href}>
                <div
                  className={`flex items-center gap-3 px-4 py-3 rounded-lg transition cursor-pointer ${
                    isActive
                      ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg'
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
        <div className="p-4 border-t border-gray-700">
          <button
            onClick={handleLogout}
            className="w-full flex items-center gap-3 px-4 py-3 rounded-lg bg-gradient-to-r from-red-600 to-red-700 text-white hover:shadow-lg transition font-medium"
          >
            <LogOut size={20} />
            Sign Out
          </button>
        </div>
      </aside>

      {/* Mobile Header */}
      <div
        className={`lg:hidden fixed top-0 left-0 right-0 h-16 bg-gradient-to-r from-blue-600 to-blue-500 border-b border-blue-700 shadow-lg z-40`}
      >
        <div className="flex items-center justify-between px-4 h-full">
          <Link href="/dashboard">
            <h1 className="text-xl font-bold text-white cursor-pointer">
              ✨ Nerra
            </h1>
          </Link>
          <button
            onClick={() => setIsOpen(!isOpen)}
            className={`p-2 rounded-lg ${theme === 'dark' ? 'hover:bg-gray-700' : 'hover:bg-gray-100'}`}
          >
            {isOpen ? <X size={24} /> : <Menu size={24} />}
          </button>
        </div>
      </div>

      {/* Mobile Menu */}
      {isOpen && (
        <div
          className={`lg:hidden fixed top-16 left-0 right-0 ${
            theme === 'dark' ? 'bg-gray-800' : 'bg-white'
          } shadow-lg z-30`}
        >
          <nav className="p-4 space-y-2">
            {navItems.map((item) => {
              const Icon = item.icon
              const isActive = router.pathname === item.href

              return (
                <Link key={item.href} href={item.href}>
                  <div
                    onClick={() => setIsOpen(false)}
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
            <button
              onClick={() => {
                handleLogout()
                setIsOpen(false)
              }}
              className="w-full flex items-center gap-3 px-4 py-3 rounded-lg bg-red-600 text-white hover:bg-red-700 transition font-medium mt-4"
            >
              <LogOut size={20} />
              Sign Out
            </button>
          </nav>
        </div>
      )}
    </>
  )
}
