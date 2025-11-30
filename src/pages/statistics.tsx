import { useState, useEffect } from 'react'
import { useRouter } from 'next/router'
import { useAppStore } from '@/hooks/useAppStore'
import { storage } from '@/services/storage-service'
import { DashboardContainer } from '@/ui/DashboardContainer'

export default function StatisticsPage() {
  const router = useRouter()
  const { theme } = useAppStore()
  const [stats, setStats] = useState({
    totalProducts: 0,
    totalClients: 0,
    totalSales: 0,
    totalInvoices: 0,
    totalDebts: 0,
    totalRevenue: 0,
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
    const invoices = storage.getInvoices()
    const debts = storage.getDebts()

    setStats({
      totalProducts: products.length,
      totalClients: clients.length,
      totalSales: sales.length,
      totalInvoices: invoices.length,
      totalDebts: debts.length,
      totalRevenue: sales.reduce((sum, s) => sum + s.total, 0),
    })
  }, [router])

  return (
    <DashboardContainer>
      <div>
        <h1 className="text-4xl font-bold mb-8">Business Analytics</h1>

        {/* Overview Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
          <StatCard theme={theme} title="Total Products" value={stats.totalProducts} color="blue" />
          <StatCard theme={theme} title="Total Clients" value={stats.totalClients} color="purple" />
          <StatCard theme={theme} title="Total Sales" value={stats.totalSales} color="green" />
          <StatCard theme={theme} title="Total Invoices" value={stats.totalInvoices} color="orange" />
          <StatCard theme={theme} title="Pending Debts" value={stats.totalDebts} color="red" />
          <div className={`rounded-xl ${theme === 'dark' ? 'bg-gradient-to-br from-blue-900 to-purple-900' : 'bg-gradient-to-br from-blue-50 to-purple-50'} shadow-md p-6`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-blue-200' : 'text-blue-700'}`}>
              Total Revenue
            </p>
            <p className={`text-4xl font-bold ${theme === 'dark' ? 'text-white' : 'text-blue-900'}`}>
              ${stats.totalRevenue.toFixed(2)}
            </p>
          </div>
        </div>

        {/* Additional Insights */}
        <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
          <h2 className="text-2xl font-bold mb-4">Quick Insights</h2>
          <ul className={`space-y-3 ${theme === 'dark' ? 'text-gray-300' : 'text-gray-700'}`}>
            <li>
              ✓ <strong>Avg Revenue per Sale:</strong> ${stats.totalSales > 0 ? (stats.totalRevenue / stats.totalSales).toFixed(2) : '0.00'}
            </li>
            <li>
              ✓ <strong>Products in Stock:</strong> {stats.totalProducts}
            </li>
            <li>
              ✓ <strong>Active Clients:</strong> {stats.totalClients}
            </li>
            <li>
              ✓ <strong>Outstanding Invoices:</strong> {stats.totalInvoices}
            </li>
            <li>
              ✓ <strong>Pending Collections:</strong> ${stats.totalDebts}
            </li>
          </ul>
        </div>
      </div>
    </DashboardContainer>
  )
}

interface StatCardProps {
  theme: string
  title: string
  value: number | string
  color: string
}

function StatCard({ theme, title, value, color }: StatCardProps) {
  const colorClasses: Record<string, string> = {
    blue: theme === 'dark' ? 'bg-blue-900' : 'bg-blue-50',
    purple: theme === 'dark' ? 'bg-purple-900' : 'bg-purple-50',
    green: theme === 'dark' ? 'bg-green-900' : 'bg-green-50',
    orange: theme === 'dark' ? 'bg-orange-900' : 'bg-orange-50',
    red: theme === 'dark' ? 'bg-red-900' : 'bg-red-50',
  }

  return (
    <div className={`rounded-xl ${colorClasses[color]} shadow-md p-6`}>
      <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-gray-200' : 'text-gray-600'}`}>
        {title}
      </p>
      <p className={`text-3xl font-bold ${theme === 'dark' ? 'text-white' : 'text-gray-900'}`}>
        {value}
      </p>
    </div>
  )
}
