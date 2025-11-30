import { useState, useEffect } from 'react'
import { BarChart3, Users, ShoppingCart, AlertCircle, LogOut } from 'lucide-react'
import { ThemeToggle } from '@/components/ThemeToggle'
import { useAppStore } from '@/store/app'
import { storage } from '@/lib/storage'
import { isSupabaseAvailable } from '@/lib/supabase'
import Link from 'next/link'
import { useRouter } from 'next/router'

export default function Dashboard() {
  const router = useRouter()
  const { theme } = useAppStore()
  const [online, setOnline] = useState(true)
  const [stats, setStats] = useState({
    products: 0,
    clients: 0,
    sales: 0,
    debts: 0,
  })

  useEffect(() => {
    const token = localStorage.getItem('auth-token')
    if (!token) {
      router.push('/auth/login')
      return
    }

    const products = storage.getProducts()
    const clients = storage.getClients()
    const sales = storage.getSales()
    const debts = storage.getDebts()

    setStats({
      products: products.length,
      clients: clients.length,
      sales: sales.length,
      debts: debts.length,
    })

    const checkOnline = () => setOnline(isSupabaseAvailable())
    checkOnline()
    window.addEventListener('online', checkOnline)
    window.addEventListener('offline', checkOnline)

    return () => {
      window.removeEventListener('online', checkOnline)
      window.removeEventListener('offline', checkOnline)
    }
  }, [router])

  const handleLogout = () => {
    localStorage.removeItem('auth-token')
    router.push('/auth/login')
  }

  return (
    <div className={`min-h-screen ${theme === 'dark' ? 'bg-gray-900 text-white' : 'bg-gray-50 text-gray-900'}`}>
      <header className={`${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow`}>
        <div className="max-w-7xl mx-auto px-4 py-6 flex justify-between items-center">
          <div>
            <h1 className="text-3xl font-bold text-blue-600">MS Shop</h1>
            <p className={`text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Dashboard</p>
          </div>
          <div className="flex items-center gap-4">
            <div className="flex items-center gap-2">
              <div className={`w-3 h-3 rounded-full ${online ? 'bg-green-500' : 'bg-red-500'}`}></div>
              <span className="text-sm">{online ? 'Online' : 'Offline'}</span>
            </div>
            <ThemeToggle />
            <button
              onClick={handleLogout}
              className="p-2 rounded-lg bg-red-600 text-white hover:bg-red-700 transition"
              title="Logout"
            >
              <LogOut size={20} />
            </button>
          </div>
        </div>
      </header>

      <main className="max-w-7xl mx-auto px-4 py-8">
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
          <StatsCard
            icon={ShoppingCart}
            title="Products"
            value={stats.products}
            color="blue"
            theme={theme}
          />
          <StatsCard
            icon={Users}
            title="Clients"
            value={stats.clients}
            color="purple"
            theme={theme}
          />
          <StatsCard
            icon={BarChart3}
            title="Sales"
            value={stats.sales}
            color="green"
            theme={theme}
          />
          <StatsCard
            icon={AlertCircle}
            title="Debts"
            value={stats.debts}
            color="red"
            theme={theme}
          />
        </div>

        <div className={`rounded-lg ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
          <h2 className="text-xl font-bold mb-4">Quick Actions</h2>
          <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
            <ActionButton href="/products" label="Products" theme={theme} />
            <ActionButton href="/clients" label="Clients" theme={theme} />
            <ActionButton href="/sales" label="Sales" theme={theme} />
            <ActionButton href="/invoices" label="Invoices" theme={theme} />
            <ActionButton href="/debts" label="Debts" theme={theme} />
            <ActionButton href="/stock" label="Stock" theme={theme} />
            <ActionButton href="/statistics" label="Statistics" theme={theme} />
            <ActionButton href="/settings" label="Settings" theme={theme} />
          </div>
        </div>
      </main>
    </div>
  )
}

interface StatsCardProps {
  icon: React.ComponentType<any>
  title: string
  value: number
  color: string
  theme: string
}

function StatsCard({ icon: Icon, title, value, color, theme }: StatsCardProps) {
  const colorMap: Record<string, string> = {
    blue: 'bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-300',
    purple: 'bg-purple-100 dark:bg-purple-900 text-purple-600 dark:text-purple-300',
    green: 'bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-300',
    red: 'bg-red-100 dark:bg-red-900 text-red-600 dark:text-red-300',
  }

  return (
    <div className={`rounded-lg ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
      <div className={`${colorMap[color] || colorMap.blue} w-12 h-12 rounded-lg flex items-center justify-center mb-4`}>
        <Icon size={24} />
      </div>
      <p className={`text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>{title}</p>
      <p className="text-3xl font-bold">{value}</p>
    </div>
  )
}

interface ActionButtonProps {
  href: string
  label: string
  theme: string
}

function ActionButton({ href, label, theme }: ActionButtonProps) {
  return (
    <Link href={href}>
      <div className={`p-3 rounded-lg text-center font-medium transition cursor-pointer ${
        theme === 'dark'
          ? 'bg-gray-700 hover:bg-gray-600 text-white'
          : 'bg-gray-100 hover:bg-gray-200 text-gray-900'
      }`}>
        {label}
      </div>
    </Link>
  )
}
