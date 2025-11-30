import { useState, useEffect } from 'react'
import { useRouter } from 'next/router'
import { useAppStore } from '@/hooks/useAppStore'
import { storage } from '@/services/storage-service'
import { DashboardContainer } from '@/ui/DashboardContainer'
import { BarChart3, Users, ShoppingCart, AlertCircle } from 'lucide-react'
import { motion } from 'framer-motion'

export default function DashboardPage() {
  const router = useRouter()
  const { theme } = useAppStore()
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
  }, [router])

  return (
    <DashboardContainer>
      <div>
        {/* Welcome Section */}
        <div className="mb-8">
          <h1 className="text-4xl font-bold mb-2">Welcome Back</h1>
          <p className={theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}>
            Here's what happening with your store today
          </p>
        </div>

        {/* Stats Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
          {[
            { icon: ShoppingCart, title: 'Products', value: stats.products, color: 'blue' },
            { icon: Users, title: 'Clients', value: stats.clients, color: 'purple' },
            { icon: BarChart3, title: 'Sales', value: stats.sales, color: 'green' },
            { icon: AlertCircle, title: 'Debts', value: stats.debts, color: 'red' },
          ].map((card, i) => (
            <motion.div
              key={i}
              initial={{ opacity: 0, y: 20 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ delay: i * 0.1 }}
              className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6 hover:shadow-lg transition`}
            >
              <div className={`w-12 h-12 rounded-lg flex items-center justify-center mb-4 ${
                {
                  blue: 'bg-blue-100 text-blue-600 dark:bg-blue-900 dark:text-blue-300',
                  purple: 'bg-purple-100 text-purple-600 dark:bg-purple-900 dark:text-purple-300',
                  green: 'bg-green-100 text-green-600 dark:bg-green-900 dark:text-green-300',
                  red: 'bg-red-100 text-red-600 dark:bg-red-900 dark:text-red-300',
                }[card.color]
              }`}>
                <card.icon size={24} />
              </div>
              <p className={`text-sm font-medium mb-1 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
                {card.title}
              </p>
              <p className="text-3xl font-bold">{card.value}</p>
            </motion.div>
          ))}
        </div>

        {/* Quick Start */}
        <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
          <h2 className="text-2xl font-bold mb-4">Quick Start</h2>
          <p className={`mb-4 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
            Get started by:
          </p>
          <ul className={`space-y-2 ${theme === 'dark' ? 'text-gray-300' : 'text-gray-700'}`}>
            <li>✅ Set up your Supabase project (follow SUPABASE_SETUP.md)</li>
            <li>✅ Add your API keys to .env.local</li>
            <li>✅ Start adding products and clients</li>
            <li>✅ Track sales and invoices in real-time</li>
          </ul>
        </div>
      </div>
    </DashboardContainer>
  )
}
