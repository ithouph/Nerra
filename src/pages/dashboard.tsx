import { useState, useEffect } from 'react'
import { useRouter } from 'next/router'
import { useAppStore } from '@/hooks/useAppStore'
import { storage } from '@/lib/storage-service'
import { DashboardContainer } from '@/ui/DashboardContainer'
import { Card, StatCard, Button } from '@/ui'
import { BarChart3, Users, ShoppingCart, AlertCircle, ArrowRight, TrendingUp, DollarSign, Zap, Clock } from 'lucide-react'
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
      router.push('/access/login')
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

  const containerVariants = {
    hidden: { opacity: 0 },
    visible: {
      opacity: 1,
      transition: { staggerChildren: 0.1, delayChildren: 0.2 },
    },
  }

  const itemVariants = {
    hidden: { opacity: 0, y: 20 },
    visible: { opacity: 1, y: 0, transition: { duration: 0.5 } },
  }

  return (
    <DashboardContainer>
      <motion.div initial="hidden" animate="visible" variants={containerVariants}>
        {/* Welcome Section with Gradient */}
        <motion.div variants={itemVariants} className="mb-12">
          <div className={`rounded-3xl backdrop-blur-xl p-8 border relative overflow-hidden ${theme === 'dark' ? 'bg-gradient-to-br from-gray-800/50 to-gray-900/50 border-gray-700/50' : 'bg-gradient-to-br from-blue-50/50 to-purple-50/50 border-gray-200/50'}`}>
            <div className="absolute top-0 right-0 w-72 h-72 bg-gradient-to-br from-blue-500/10 to-purple-500/10 rounded-full blur-3xl -mr-32 -mt-32" />
            <div className="relative">
              <h1 className="text-5xl font-black mb-3 bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Welcome Back to Nerra</h1>
              <p className={`text-lg font-medium ${theme === 'dark' ? 'text-gray-300' : 'text-gray-700'}`}>
                Here's your store performance at a glance
              </p>
            </div>
          </div>
        </motion.div>

        {/* Premium Stats Grid */}
        <motion.div variants={itemVariants} className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
          {[
            { icon: ShoppingCart, title: 'Products', value: stats.products, color: 'blue', trend: '+12%' },
            { icon: Users, title: 'Clients', value: stats.clients, color: 'purple', trend: '+8%' },
            { icon: DollarSign, title: 'Revenue', value: `$${stats.revenue.toFixed(0)}`, color: 'green', trend: '+24%' },
            { icon: AlertCircle, title: 'Pending Debts', value: stats.debts, color: 'red', trend: '-5%' },
          ].map((card, i) => (
            <motion.div key={i} initial={{ opacity: 0, y: 20, scale: 0.9 }} animate={{ opacity: 1, y: 0, scale: 1 }} transition={{ delay: i * 0.1, duration: 0.5 }} whileHover={{ y: -8 }} className={`rounded-3xl backdrop-blur-xl p-6 border relative overflow-hidden cursor-pointer transition group ${
              card.color === 'blue' ? (theme === 'dark' ? 'bg-gradient-to-br from-blue-900/30 to-blue-800/30 border-blue-700/50 hover:border-blue-600' : 'bg-gradient-to-br from-blue-50 to-blue-100/50 border-blue-300/50 hover:border-blue-400') :
              card.color === 'purple' ? (theme === 'dark' ? 'bg-gradient-to-br from-purple-900/30 to-purple-800/30 border-purple-700/50 hover:border-purple-600' : 'bg-gradient-to-br from-purple-50 to-purple-100/50 border-purple-300/50 hover:border-purple-400') :
              card.color === 'green' ? (theme === 'dark' ? 'bg-gradient-to-br from-green-900/30 to-green-800/30 border-green-700/50 hover:border-green-600' : 'bg-gradient-to-br from-green-50 to-green-100/50 border-green-300/50 hover:border-green-400') :
              (theme === 'dark' ? 'bg-gradient-to-br from-red-900/30 to-red-800/30 border-red-700/50 hover:border-red-600' : 'bg-gradient-to-br from-red-50 to-red-100/50 border-red-300/50 hover:border-red-400')
            }`}>
              <div className="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br opacity-20 rounded-full blur-2xl -mr-16 -mt-16" />
              <div className="relative flex justify-between items-start mb-8">
                <div className={`p-3 rounded-2xl ${card.color === 'blue' ? (theme === 'dark' ? 'bg-blue-500/20' : 'bg-blue-500/10') : card.color === 'purple' ? (theme === 'dark' ? 'bg-purple-500/20' : 'bg-purple-500/10') : card.color === 'green' ? (theme === 'dark' ? 'bg-green-500/20' : 'bg-green-500/10') : (theme === 'dark' ? 'bg-red-500/20' : 'bg-red-500/10')}`}>
                  <card.icon size={24} className={card.color === 'blue' ? 'text-blue-600' : card.color === 'purple' ? 'text-purple-600' : card.color === 'green' ? 'text-green-600' : 'text-red-600'} />
                </div>
                <motion.div initial={{ opacity: 0 }} animate={{ opacity: 1 }} className={`text-xs font-bold px-2 py-1 rounded-lg ${card.color === 'green' ? (theme === 'dark' ? 'bg-green-500/20 text-green-300' : 'bg-green-100 text-green-700') : (theme === 'dark' ? 'bg-red-500/20 text-red-300' : 'bg-red-100 text-red-700')}`}>
                  {card.trend}
                </motion.div>
              </div>
              <p className={`text-sm font-medium mb-2 opacity-75 ${theme === 'dark' ? 'text-gray-300' : 'text-gray-700'}`}>{card.title}</p>
              <p className={`text-3xl font-black bg-gradient-to-r ${card.color === 'blue' ? 'from-blue-600 to-blue-400' : card.color === 'purple' ? 'from-purple-600 to-purple-400' : card.color === 'green' ? 'from-green-600 to-green-400' : 'from-red-600 to-red-400'} bg-clip-text text-transparent`}>
                {card.value}
              </p>
            </motion.div>
          ))}
        </motion.div>

        {/* Quick Actions */}
        <motion.div variants={itemVariants} className="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-12">
          <motion.div whileHover={{ y: -8 }} className={`rounded-3xl backdrop-blur-xl p-8 border ${theme === 'dark' ? 'bg-gradient-to-br from-gray-800/50 to-gray-900/50 border-gray-700/50' : 'bg-gradient-to-br from-white/50 to-gray-50/50 border-gray-200/50'} cursor-pointer group transition`}>
            <div className="flex items-center gap-4 mb-4">
              <div className="p-4 rounded-2xl bg-gradient-to-br from-blue-500/20 to-blue-400/20">
                <Zap size={28} className="text-blue-600" />
              </div>
              <h3 className="text-xl font-bold">Quick Actions</h3>
            </div>
            <div className="space-y-3">
              <Link href="/products"><motion.button whileHover={{ x: 4 }} className={`w-full text-left py-3 px-4 rounded-xl transition ${theme === 'dark' ? 'hover:bg-gray-700/50' : 'hover:bg-gray-100'} flex items-center justify-between group`}>
                <span className="font-semibold">Add Product</span>
                <ArrowRight size={16} className="opacity-0 group-hover:opacity-100 transition" />
              </motion.button></Link>
              <Link href="/clients"><motion.button whileHover={{ x: 4 }} className={`w-full text-left py-3 px-4 rounded-xl transition ${theme === 'dark' ? 'hover:bg-gray-700/50' : 'hover:bg-gray-100'} flex items-center justify-between group`}>
                <span className="font-semibold">Add Client</span>
                <ArrowRight size={16} className="opacity-0 group-hover:opacity-100 transition" />
              </motion.button></Link>
              <Link href="/invoices"><motion.button whileHover={{ x: 4 }} className={`w-full text-left py-3 px-4 rounded-xl transition ${theme === 'dark' ? 'hover:bg-gray-700/50' : 'hover:bg-gray-100'} flex items-center justify-between group`}>
                <span className="font-semibold">Create Invoice</span>
                <ArrowRight size={16} className="opacity-0 group-hover:opacity-100 transition" />
              </motion.button></Link>
            </div>
          </motion.div>

          <motion.div whileHover={{ y: -8 }} className={`rounded-3xl backdrop-blur-xl p-8 border ${theme === 'dark' ? 'bg-gradient-to-br from-gray-800/50 to-gray-900/50 border-gray-700/50' : 'bg-gradient-to-br from-white/50 to-gray-50/50 border-gray-200/50'} cursor-pointer group transition`}>
            <div className="flex items-center gap-4 mb-4">
              <div className="p-4 rounded-2xl bg-gradient-to-br from-green-500/20 to-green-400/20">
                <TrendingUp size={28} className="text-green-600" />
              </div>
              <h3 className="text-xl font-bold">Performance</h3>
            </div>
            <div className="space-y-3">
              <div className={`py-2 px-3 rounded-lg ${theme === 'dark' ? 'bg-gray-700/30' : 'bg-gray-100/50'}`}>
                <p className="text-sm opacity-75">Today's Sales</p>
                <p className="text-2xl font-black text-green-600">${stats.revenue.toFixed(0)}</p>
              </div>
              <div className={`py-2 px-3 rounded-lg ${theme === 'dark' ? 'bg-gray-700/30' : 'bg-gray-100/50'}`}>
                <p className="text-sm opacity-75">Active Clients</p>
                <p className="text-2xl font-black text-blue-600">{stats.clients}</p>
              </div>
            </div>
          </motion.div>

          <motion.div whileHover={{ y: -8 }} className={`rounded-3xl backdrop-blur-xl p-8 border ${theme === 'dark' ? 'bg-gradient-to-br from-gray-800/50 to-gray-900/50 border-gray-700/50' : 'bg-gradient-to-br from-white/50 to-gray-50/50 border-gray-200/50'} cursor-pointer group transition`}>
            <div className="flex items-center gap-4 mb-4">
              <div className="p-4 rounded-2xl bg-gradient-to-br from-purple-500/20 to-purple-400/20">
                <Clock size={28} className="text-purple-600" />
              </div>
              <h3 className="text-xl font-bold">Pending</h3>
            </div>
            <div className="space-y-3">
              <div className={`py-2 px-3 rounded-lg ${theme === 'dark' ? 'bg-gray-700/30' : 'bg-gray-100/50'}`}>
                <p className="text-sm opacity-75">Unpaid Invoices</p>
                <p className="text-2xl font-black text-amber-600">0</p>
              </div>
              <div className={`py-2 px-3 rounded-lg ${theme === 'dark' ? 'bg-gray-700/30' : 'bg-gray-100/50'}`}>
                <p className="text-sm opacity-75">Outstanding Debts</p>
                <p className="text-2xl font-black text-red-600">{stats.debts}</p>
              </div>
            </div>
          </motion.div>
        </motion.div>
      </motion.div>
    </DashboardContainer>
  )
}
