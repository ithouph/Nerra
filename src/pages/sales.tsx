import { useState, useEffect } from 'react'
import { useRouter } from 'next/router'
import { useAppStore } from '@/hooks/useAppStore'
import { storage } from '@/services/storage-service'
import { Sale } from '@/types/models'
import { DashboardContainer } from '@/ui/DashboardContainer'
import { QuantityAdjuster } from '@/ui/QuantityAdjuster'
import { BarChart3, Plus } from 'lucide-react'
import { motion } from 'framer-motion'

interface SalesData {
  id: string
  quantity: number
  price: number
}

export default function SalesPage() {
  const router = useRouter()
  const { theme } = useAppStore()
  const [sales, setSales] = useState<Sale[]>([])
  const [totalRevenue, setTotalRevenue] = useState(0)
  const [quantities, setQuantities] = useState<{ [key: string]: number }>({})

  useEffect(() => {
    const token = localStorage.getItem('auth-token')
    if (!token) {
      router.push('/auth/login')
      return
    }
    const allSales = storage.getSales()
    setSales(allSales)
    setTotalRevenue(allSales.reduce((sum, s) => sum + s.total, 0))
  }, [router])

  const handleQuantityChange = (id: string, value: number) => {
    setQuantities({ ...quantities, [id]: value })
  }

  const colorVariants = ['default', 'blue', 'green', 'pink'] as const
  const sizeVariants = ['sm', 'md', 'lg'] as const

  return (
    <DashboardContainer>
      <div>
        <h1 className="text-4xl font-bold mb-8">💰 Sales Tracking</h1>

        {/* Revenue Stats */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
          <motion.div
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6 hover:shadow-lg transition`}
          >
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              Total Sales
            </p>
            <p className="text-3xl font-bold text-blue-600">{sales.length}</p>
          </motion.div>
          <motion.div
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ delay: 0.1 }}
            className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6 hover:shadow-lg transition`}
          >
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              Total Revenue
            </p>
            <p className="text-3xl font-bold text-green-600">${totalRevenue.toFixed(2)}</p>
          </motion.div>
          <motion.div
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ delay: 0.2 }}
            className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6 hover:shadow-lg transition`}
          >
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              Average Sale
            </p>
            <p className="text-3xl font-bold text-purple-600">
              ${sales.length > 0 ? (totalRevenue / sales.length).toFixed(2) : '0.00'}
            </p>
          </motion.div>
        </div>

        {/* Quick Add Section */}
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ delay: 0.3 }}
          className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-8 mb-8`}
        >
          <h2 className="text-2xl font-bold mb-6 flex items-center gap-2">
            <Plus size={24} className="text-blue-600" />
            Quick Add Items (Quantity Selector)
          </h2>

          {/* Horizontal Quick Selectors */}
          <div className="flex flex-wrap gap-4 mb-8">
            {[0, 2, 59, 58, 57].map((initialQty, idx) => (
              <motion.div
                key={idx}
                initial={{ opacity: 0, scale: 0.8 }}
                animate={{ opacity: 1, scale: 1 }}
                transition={{ delay: 0.1 * idx }}
                className="flex flex-col items-center gap-2"
              >
                <span className="text-xs text-gray-500 font-medium">Item {idx + 1}</span>
                <QuantityAdjuster
                  value={quantities[`item-${idx}`] || initialQty}
                  onChange={(val) => handleQuantityChange(`item-${idx}`, val)}
                  size="md"
                  variant="compact"
                  color={colorVariants[idx % colorVariants.length]}
                />
              </motion.div>
            ))}
          </div>

          {/* Detailed Form Examples */}
          <div className="border-t border-gray-300 dark:border-gray-700 pt-8">
            <h3 className="text-lg font-semibold mb-6">Detailed Sales Items</h3>
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
              {[
                { label: 'Product A', color: 'default' as const },
                { label: 'Product B', color: 'blue' as const },
                { label: 'Product C', color: 'green' as const },
                { label: 'Product D', color: 'pink' as const },
              ].map((product, idx) => (
                <motion.div
                  key={idx}
                  initial={{ opacity: 0, x: -20 }}
                  animate={{ opacity: 1, x: 0 }}
                  transition={{ delay: 0.05 * idx }}
                  className={`p-4 rounded-lg ${theme === 'dark' ? 'bg-gray-700' : 'bg-gray-50'} flex items-center justify-between`}
                >
                  <div className="flex-1">
                    <p className="font-semibold">{product.label}</p>
                    <p className={`text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
                      Price: $10.00
                    </p>
                  </div>
                  <QuantityAdjuster
                    value={quantities[`product-${idx}`] || 0}
                    onChange={(val) => handleQuantityChange(`product-${idx}`, val)}
                    size="md"
                    variant="compact"
                    color={product.color}
                  />
                </motion.div>
              ))}
            </div>
          </div>
        </motion.div>

        {/* Sales List */}
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ delay: 0.4 }}
          className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}
        >
          <h2 className="text-2xl font-bold mb-4 flex items-center gap-2">
            <BarChart3 size={24} /> Recent Sales History
          </h2>
          <div className="overflow-x-auto">
            <table className="w-full">
              <thead>
                <tr className={`border-b ${theme === 'dark' ? 'border-gray-700' : 'border-gray-300'}`}>
                  <th className="text-left py-3 px-4 font-semibold">Sale ID</th>
                  <th className="text-left py-3 px-4 font-semibold">Items</th>
                  <th className="text-left py-3 px-4 font-semibold">Total</th>
                  <th className="text-left py-3 px-4 font-semibold">Date</th>
                </tr>
              </thead>
              <tbody>
                {sales.length === 0 ? (
                  <tr>
                    <td colSpan={4} className="py-8 text-center text-gray-500">
                      🛒 No sales recorded yet - Start adding items!
                    </td>
                  </tr>
                ) : (
                  sales.map((sale, idx) => (
                    <motion.tr
                      key={sale.id}
                      initial={{ opacity: 0 }}
                      animate={{ opacity: 1 }}
                      transition={{ delay: 0.05 * idx }}
                      className={`border-t ${theme === 'dark' ? 'border-gray-700 hover:bg-gray-700' : 'border-gray-300 hover:bg-gray-50'}`}
                    >
                      <td className="py-3 px-4 font-mono text-sm">{sale.id.slice(0, 8)}</td>
                      <td className="py-3 px-4">{sale.items.length} items</td>
                      <td className="py-3 px-4 font-semibold text-green-600">${sale.total.toFixed(2)}</td>
                      <td className="py-3 px-4 text-sm">{new Date(sale.date).toLocaleDateString()}</td>
                    </motion.tr>
                  ))
                )}
              </tbody>
            </table>
          </div>
        </motion.div>
      </div>
    </DashboardContainer>
  )
}
