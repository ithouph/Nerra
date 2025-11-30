import { useState, useEffect } from 'react'
import { useRouter } from 'next/router'
import { useAppStore } from '@/hooks/useAppStore'
import { storage } from '@/services/storage-service'
import { Sale } from '@/types/models'
import { DashboardContainer } from '@/ui/DashboardContainer'
import { BarChart3 } from 'lucide-react'

export default function SalesPage() {
  const router = useRouter()
  const { theme } = useAppStore()
  const [sales, setSales] = useState<Sale[]>([])
  const [totalRevenue, setTotalRevenue] = useState(0)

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

  return (
    <DashboardContainer>
      <div>
        <h1 className="text-4xl font-bold mb-8">Sales Tracking</h1>

        {/* Revenue Stats */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
          <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              Total Sales
            </p>
            <p className="text-3xl font-bold">{sales.length}</p>
          </div>
          <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              Total Revenue
            </p>
            <p className="text-3xl font-bold">${totalRevenue.toFixed(2)}</p>
          </div>
          <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              Average Sale
            </p>
            <p className="text-3xl font-bold">
              ${sales.length > 0 ? (totalRevenue / sales.length).toFixed(2) : '0.00'}
            </p>
          </div>
        </div>

        {/* Sales List */}
        <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
          <h2 className="text-2xl font-bold mb-4 flex items-center gap-2">
            <BarChart3 size={24} /> Recent Sales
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
                      No sales recorded yet
                    </td>
                  </tr>
                ) : (
                  sales.map((sale) => (
                    <tr key={sale.id} className={`border-t ${theme === 'dark' ? 'border-gray-700 hover:bg-gray-700' : 'border-gray-300 hover:bg-gray-50'}`}>
                      <td className="py-3 px-4 font-mono text-sm">{sale.id.slice(0, 8)}</td>
                      <td className="py-3 px-4">{sale.items.length} items</td>
                      <td className="py-3 px-4 font-semibold">${sale.total.toFixed(2)}</td>
                      <td className="py-3 px-4 text-sm">{new Date(sale.date).toLocaleDateString()}</td>
                    </tr>
                  ))
                )}
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </DashboardContainer>
  )
}
