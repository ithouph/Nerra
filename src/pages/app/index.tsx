import { useState, useEffect } from 'react'
import { useRouter } from 'next/router'
import { useAppStore } from '@/hooks/useAppStore'
import { storage } from '@/lib/storage-service'
import { DashboardContainer } from '@/ui/DashboardContainer'
import { ArrowRight, TrendingUp, DollarSign, Users, ShoppingCart, AlertCircle, Zap, Clock } from 'lucide-react'
import { motion } from 'framer-motion'
import Link from 'next/link'

export default function DashboardPage() {
  const router = useRouter()
  const { theme } = useAppStore()
  const [stats, setStats] = useState({
    products: 0,
    clients: 0,
    sales: 0,
    debts: 0,
    revenue: 0,
  })

  useEffect(() => {
    const token = localStorage.getItem('auth-token')
    if (!token) {
      router.push('/auth')
      return
    }

    const products = storage.getProducts()
    const clients = storage.getClients()
    const sales = storage.getSales()
    const debts = storage.getDebts()
    const invoices = storage.getInvoices()
    const totalRevenue = invoices.reduce((sum, i) => sum + i.total, 0)

    setStats({
      products: products.length,
      clients: clients.length,
      sales: sales.length,
      debts: debts.length,
      revenue: totalRevenue,
    })
  }, [router])

  return (
    <DashboardContainer>
      <div className="max-w-7xl mx-auto">
        {/* Header */}
        <motion.div initial={{ opacity: 0, y: 10 }} animate={{ opacity: 1, y: 0 }} className="mb-12">
          <h1 className="text-5xl font-light mb-2 text-gray-900 dark:text-white">Welcome Back</h1>
          <p className={`text-lg ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Store performance overview</p>
        </motion.div>

        {/* Stats Grid */}
        <motion.div initial={{ opacity: 0 }} animate={{ opacity: 1 }} transition={{ staggerChildren: 0.05 }} className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-12">
          {[
            { icon: ShoppingCart, title: 'Products', value: stats.products, accent: 'blue' },
            { icon: Users, title: 'Clients', value: stats.clients, accent: 'blue' },
            { icon: DollarSign, title: 'Revenue', value: `$${stats.revenue.toFixed(0)}`, accent: 'green' },
            { icon: AlertCircle, title: 'Pending Debts', value: stats.debts, accent: 'red' },
          ].map((card, i) => (
            <motion.div key={i} initial={{ opacity: 0, y: 10 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: i * 0.05 }} whileHover={{ y: -2 }} className={`p-6 rounded-lg border transition ${theme === 'dark' ? 'bg-gray-800/50 border-gray-700/50 hover:border-gray-600/50' : 'bg-white border-gray-200 hover:border-gray-300'}`}>
              <div className="flex items-center justify-between mb-4">
                <div className={`p-3 rounded-lg ${card.accent === 'blue' ? (theme === 'dark' ? 'bg-blue-900/20' : 'bg-blue-50') : card.accent === 'green' ? (theme === 'dark' ? 'bg-green-900/20' : 'bg-green-50') : (theme === 'dark' ? 'bg-red-900/20' : 'bg-red-50')}`}>
                  <card.icon size={20} className={card.accent === 'blue' ? 'text-blue-600' : card.accent === 'green' ? 'text-green-600' : 'text-red-600'} />
                </div>
              </div>
              <p className={`text-sm font-medium mb-1 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>{card.title}</p>
              <p className="text-3xl font-light text-gray-900 dark:text-white">{card.value}</p>
            </motion.div>
          ))}
        </motion.div>

        {/* Quick Actions & Performance */}
        <motion.div initial={{ opacity: 0 }} animate={{ opacity: 1 }} transition={{ delay: 0.2 }} className="grid grid-cols-1 lg:grid-cols-3 gap-5">
          {/* Quick Actions */}
          <motion.div whileHover={{ y: -2 }} className={`p-8 rounded-lg border ${theme === 'dark' ? 'bg-gray-800/50 border-gray-700/50' : 'bg-white border-gray-200'}`}>
            <h2 className="text-lg font-semibold mb-6 text-gray-900 dark:text-white">Quick Actions</h2>
            <div className="space-y-3">
              {[
                { label: 'Add Product', href: '/app/inventory/products' },
                { label: 'Add Client', href: '/app/inventory/clients' },
                { label: 'Create Invoice', href: '/app/sales/invoices' },
              ].map((action) => (
                <Link key={action.label} href={action.href}>
                  <motion.button whileHover={{ x: 2 }} className={`w-full text-left py-3 px-4 rounded-lg transition flex items-center justify-between group ${theme === 'dark' ? 'hover:bg-gray-700/50' : 'hover:bg-gray-50'}`}>
                    <span className="text-sm font-medium text-gray-900 dark:text-white">{action.label}</span>
                    <ArrowRight size={16} className="opacity-0 group-hover:opacity-100 transition" />
                  </motion.button>
                </Link>
              ))}
            </div>
          </motion.div>

          {/* Performance */}
          <motion.div whileHover={{ y: -2 }} className={`p-8 rounded-lg border ${theme === 'dark' ? 'bg-gray-800/50 border-gray-700/50' : 'bg-white border-gray-200'}`}>
            <h2 className="text-lg font-semibold mb-6 text-gray-900 dark:text-white">Performance</h2>
            <div className="space-y-4">
              <div>
                <p className={`text-xs font-medium mb-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Today's Sales</p>
                <p className="text-2xl font-light text-green-600">${stats.revenue.toFixed(0)}</p>
              </div>
              <div>
                <p className={`text-xs font-medium mb-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Active Clients</p>
                <p className="text-2xl font-light text-blue-600">{stats.clients}</p>
              </div>
            </div>
          </motion.div>

          {/* Pending */}
          <motion.div whileHover={{ y: -2 }} className={`p-8 rounded-lg border ${theme === 'dark' ? 'bg-gray-800/50 border-gray-700/50' : 'bg-white border-gray-200'}`}>
            <h2 className="text-lg font-semibold mb-6 text-gray-900 dark:text-white">Status</h2>
            <div className="space-y-4">
              <div>
                <p className={`text-xs font-medium mb-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Unpaid Invoices</p>
                <p className="text-2xl font-light text-amber-600">0</p>
              </div>
              <div>
                <p className={`text-xs font-medium mb-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Outstanding Debts</p>
                <p className="text-2xl font-light text-red-600">{stats.debts}</p>
              </div>
            </div>
          </motion.div>
        </motion.div>
      </div>
    </DashboardContainer>
  )
}
