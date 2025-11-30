import { useState, useEffect } from 'react'
import { useRouter } from 'next/router'
import { BarChart3, Users, ShoppingCart, AlertCircle, ArrowRight, Sparkles } from 'lucide-react'
import { ThemeSwitch } from '@/ui/ThemeSwitch'
import { useAppStore } from '@/hooks/useAppStore'
import { storage } from '@/lib/storage-service'
import { isSupabaseAvailable } from '@/lib/db-service'
import Link from 'next/link'
import { motion } from 'framer-motion'

export default function Home() {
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
      router.push('/access/login')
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

  return (
    <div className={`min-h-screen ${theme === 'dark' ? 'bg-gray-900 text-white' : 'bg-white text-gray-900'}`}>
      {/* Header */}
      <motion.header initial={{ opacity: 0, y: -20 }} animate={{ opacity: 1, y: 0 }} className={`${theme === 'dark' ? 'bg-gray-800/50' : 'bg-gray-50/50'} backdrop-blur-xl border-b ${theme === 'dark' ? 'border-gray-700/50' : 'border-gray-200/50'}`}>
        <div className="max-w-7xl mx-auto px-4 py-6 flex justify-between items-center">
          <Link href="/dashboard" className="flex items-center gap-2 cursor-pointer group">
            <div className="p-2.5 bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl group-hover:shadow-lg group-hover:shadow-blue-500/30 transition">
              <Sparkles className="text-white" size={24} />
            </div>
            <div>
              <h1 className="text-2xl font-black bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Nerra</h1>
              <p className={`text-xs font-medium ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Dashboard</p>
            </div>
          </Link>
          <div className="flex items-center gap-4">
            <div className={`flex items-center gap-2 px-3 py-2 rounded-full ${theme === 'dark' ? 'bg-gray-700/50' : 'bg-gray-100/50'} backdrop-blur`}>
              <div className={`w-2 h-2 rounded-full ${online ? 'bg-green-500' : 'bg-red-500'}`}></div>
              <span className="text-xs font-medium">{online ? 'Online' : 'Offline'}</span>
            </div>
            <ThemeSwitch />
          </div>
        </div>
      </motion.header>

      {/* Main Content */}
      <main className="max-w-7xl mx-auto px-4 py-12">
        {/* Welcome Section */}
        <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.4 }} className="mb-12">
          <h2 className="text-5xl font-black mb-3">Welcome Back! 👋</h2>
          <p className={`text-lg font-light ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
            Here's what's happening with your store today
          </p>
        </motion.div>

        {/* Stats Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
          <StatsCard icon={ShoppingCart} title="Products" value={stats.products} color="blue" theme={theme} delay={0} />
          <StatsCard icon={Users} title="Clients" value={stats.clients} color="purple" theme={theme} delay={0.1} />
          <StatsCard icon={BarChart3} title="Sales" value={stats.sales} color="green" theme={theme} delay={0.2} />
          <StatsCard icon={AlertCircle} title="Debts" value={stats.debts} color="red" theme={theme} delay={0.3} />
        </div>

        {/* Quick Actions */}
        <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 0.4, duration: 0.4 }} className={`rounded-2xl backdrop-blur-xl p-8 border ${theme === 'dark' ? 'bg-gray-800/50 border-gray-700/50' : 'bg-gray-50/50 border-gray-200/50'}`}>
          <h3 className="text-2xl font-black mb-6 flex items-center gap-2">
            <span>⚡</span> Quick Actions
          </h3>
          <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
            <ActionButton href="/dashboard" label="Dashboard" emoji="[CHART]" theme={theme} delay={0} />
            <ActionButton href="/products" label="Products" emoji="📦" theme={theme} delay={0.05} />
            <ActionButton href="/clients" label="Clients" emoji="[USERS]" theme={theme} delay={0.1} />
            <ActionButton href="/sales" label="Sales" emoji="[DOLLAR]" theme={theme} delay={0.15} />
            <ActionButton href="/invoices" label="Invoices" emoji="[DOCUMENT]" theme={theme} delay={0.2} />
            <ActionButton href="/debts" label="Debts" emoji="[CREDITCARD]" theme={theme} delay={0.25} />
            <ActionButton href="/statistics" label="Analytics" emoji="📈" theme={theme} delay={0.3} />
            <ActionButton href="/settings" label="Settings" emoji="[SETTINGS]" theme={theme} delay={0.35} />
          </div>
        </motion.div>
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
  delay: number
}

function StatsCard({ icon: Icon, title, value, color, theme, delay }: StatsCardProps) {
  const colorMap: Record<string, { bg: string; border: string; icon: string }> = {
    blue: {
      bg: theme === 'dark' ? 'from-blue-900/20 to-blue-800/20' : 'from-blue-50 to-blue-100/50',
      border: theme === 'dark' ? 'border-blue-700/30' : 'border-blue-200/50',
      icon: 'text-blue-600',
    },
    purple: {
      bg: theme === 'dark' ? 'from-purple-900/20 to-purple-800/20' : 'from-purple-50 to-purple-100/50',
      border: theme === 'dark' ? 'border-purple-700/30' : 'border-purple-200/50',
      icon: 'text-purple-600',
    },
    green: {
      bg: theme === 'dark' ? 'from-green-900/20 to-green-800/20' : 'from-green-50 to-green-100/50',
      border: theme === 'dark' ? 'border-green-700/30' : 'border-green-200/50',
      icon: 'text-green-600',
    },
    red: {
      bg: theme === 'dark' ? 'from-red-900/20 to-red-800/20' : 'from-red-50 to-red-100/50',
      border: theme === 'dark' ? 'border-red-700/30' : 'border-red-200/50',
      icon: 'text-red-600',
    },
  }

  const colors = colorMap[color] || colorMap.blue

  return (
    <motion.div
      initial={{ opacity: 0, y: 20 }}
      animate={{ opacity: 1, y: 0 }}
      transition={{ delay, duration: 0.4 }}
      className={`rounded-2xl backdrop-blur-xl p-6 border bg-gradient-to-br ${colors.bg} ${colors.border} hover:shadow-xl transition-shadow group cursor-pointer`}
    >
      <div className={`w-12 h-12 rounded-xl ${colors.icon} bg-opacity-10 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform`}>
        <Icon size={24} className={colors.icon} />
      </div>
      <p className={`text-sm font-medium mb-1 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>{title}</p>
      <p className="text-3xl font-black">{value}</p>
    </motion.div>
  )
}

interface ActionButtonProps {
  href: string
  label: string
  emoji: string
  theme: string
  delay: number
}

function ActionButton({ href, label, emoji, theme, delay }: ActionButtonProps) {
  return (
    <Link href={href}>
      <motion.div
        initial={{ opacity: 0, scale: 0.9 }}
        animate={{ opacity: 1, scale: 1 }}
        transition={{ delay, duration: 0.3 }}
        whileHover={{ scale: 1.05, y: -2 }}
        whileTap={{ scale: 0.95 }}
        className={`p-4 rounded-xl text-center font-bold transition cursor-pointer group backdrop-blur-sm border ${
          theme === 'dark'
            ? 'bg-gray-700/30 hover:bg-gray-700/50 border-gray-600/30 text-white'
            : 'bg-gray-100/50 hover:bg-gray-200/50 border-gray-200/50 text-gray-900'
        }`}
      >
        <div className="text-2xl mb-2">{emoji}</div>
        <div className="text-xs">{label}</div>
        <div className="mt-1 opacity-0 group-hover:opacity-100 transition-opacity">
          <ArrowRight size={12} className="mx-auto" />
        </div>
      </motion.div>
    </Link>
  )
}
