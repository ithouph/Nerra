import { useState, useEffect } from 'react'
import { useRouter } from 'next/router'
import { useAppStore } from '@/hooks/useAppStore'
import { storage } from '@/services/storage-service'
import { Debt } from '@/types/models'
import { DashboardContainer } from '@/ui/DashboardContainer'
import { AlertCircle } from 'lucide-react'

export default function DebtsPage() {
  const router = useRouter()
  const { theme } = useAppStore()
  const [debts, setDebts] = useState<Debt[]>([])
  const [totalDebts, setTotalDebts] = useState(0)

  useEffect(() => {
    const token = localStorage.getItem('auth-token')
    if (!token) {
      router.push('/auth/login')
      return
    }
    const allDebts = storage.getDebts()
    setDebts(allDebts)
    setTotalDebts(allDebts.reduce((sum, d) => sum + d.amount, 0))
  }, [router])

  return (
    <DashboardContainer>
      <div>
        <h1 className="text-4xl font-bold mb-8">Debt Management</h1>

        {/* Debt Stats */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
          <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              Total Outstanding
            </p>
            <p className="text-3xl font-bold">${totalDebts.toFixed(2)}</p>
          </div>
          <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              Number of Debtors
            </p>
            <p className="text-3xl font-bold">{debts.length}</p>
          </div>
          <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              Average Debt
            </p>
            <p className="text-3xl font-bold">
              ${debts.length > 0 ? (totalDebts / debts.length).toFixed(2) : '0.00'}
            </p>
          </div>
        </div>

        {/* Debts List */}
        <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
          <h2 className="text-2xl font-bold mb-4 flex items-center gap-2">
            <AlertCircle size={24} /> Outstanding Debts
          </h2>
          <div className="overflow-x-auto">
            <table className="w-full">
              <thead>
                <tr className={`border-b ${theme === 'dark' ? 'border-gray-700' : 'border-gray-300'}`}>
                  <th className="text-left py-3 px-4 font-semibold">Debt ID</th>
                  <th className="text-left py-3 px-4 font-semibold">Total Amount</th>
                  <th className="text-left py-3 px-4 font-semibold">Paid</th>
                  <th className="text-left py-3 px-4 font-semibold">Remaining</th>
                  <th className="text-left py-3 px-4 font-semibold">Status</th>
                  <th className="text-left py-3 px-4 font-semibold">Due Date</th>
                </tr>
              </thead>
              <tbody>
                {debts.length === 0 ? (
                  <tr>
                    <td colSpan={6} className="py-8 text-center text-gray-500">
                      No debts recorded
                    </td>
                  </tr>
                ) : (
                  debts.map((debt) => (
                    <tr key={debt.id} className={`border-t ${theme === 'dark' ? 'border-gray-700 hover:bg-gray-700' : 'border-gray-300 hover:bg-gray-50'}`}>
                      <td className="py-3 px-4 font-mono text-sm">{debt.id.slice(0, 8)}</td>
                      <td className="py-3 px-4 font-semibold">${debt.amount.toFixed(2)}</td>
                      <td className="py-3 px-4">${debt.paid.toFixed(2)}</td>
                      <td className="py-3 px-4 text-red-600 font-semibold">
                        ${(debt.amount - debt.paid).toFixed(2)}
                      </td>
                      <td className="py-3 px-4">
                        <span className="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                          pending
                        </span>
                      </td>
                      <td className="py-3 px-4 text-sm">{new Date(debt.date).toLocaleDateString()}</td>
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
