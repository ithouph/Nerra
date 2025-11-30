import { useState, useEffect } from 'react'
import { useRouter } from 'next/router'
import { useAppStore } from '@/hooks/useAppStore'
import { storage } from '@/services/storage-service'
import { Debt } from '@/types/models'
import { DashboardContainer } from '@/ui/DashboardContainer'
import { HorizontalTabs } from '@/ui/HorizontalTabs'
import { AlertCircle, Plus } from 'lucide-react'
import { motion } from 'framer-motion'

export default function DebtsPage() {
  const router = useRouter()
  const { theme } = useAppStore()
  const [debts, setDebts] = useState<Debt[]>([])
  const [totalDebts, setTotalDebts] = useState(0)
  const [activeTab, setActiveTab] = useState('all')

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

  const paidDebts = debts.filter(d => d.paid >= d.amount).length
  const pendingDebts = debts.filter(d => d.paid < d.amount).length

  const filteredDebts = activeTab === 'all' 
    ? debts 
    : activeTab === 'paid'
      ? debts.filter(d => d.paid >= d.amount)
      : debts.filter(d => d.paid < d.amount)

  const tabs = [
    { id: 'all', label: '📋 All', count: debts.length },
    { id: 'paid', label: '✅ Settled', count: paidDebts },
    { id: 'pending', label: '⏳ Outstanding', count: pendingDebts },
  ]

  return (
    <DashboardContainer>
      <div>
        <h1 className="text-4xl font-bold mb-2">💳 Debt Management</h1>
        <p className={`mb-8 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Track and manage outstanding debts</p>

        {/* Debt Stats */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
          <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} className={`rounded-2xl ${theme === 'dark' ? 'bg-gradient-to-br from-red-900 to-red-800' : 'bg-gradient-to-br from-red-50 to-red-100'} shadow-md p-6 border-2 border-red-300 dark:border-red-700`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-red-200' : 'text-red-700'}`}>Total Outstanding</p>
            <p className={`text-3xl font-bold ${theme === 'dark' ? 'text-white' : 'text-red-900'}`}>${totalDebts.toFixed(2)}</p>
          </motion.div>
          <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 0.1 }} className={`rounded-2xl ${theme === 'dark' ? 'bg-gradient-to-br from-blue-900 to-blue-800' : 'bg-gradient-to-br from-blue-50 to-blue-100'} shadow-md p-6 border-2 border-blue-300 dark:border-blue-700`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-blue-200' : 'text-blue-700'}`}>Total Debtors</p>
            <p className={`text-3xl font-bold ${theme === 'dark' ? 'text-white' : 'text-blue-900'}`}>{debts.length}</p>
          </motion.div>
          <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 0.2 }} className={`rounded-2xl ${theme === 'dark' ? 'bg-gradient-to-br from-purple-900 to-purple-800' : 'bg-gradient-to-br from-purple-50 to-purple-100'} shadow-md p-6 border-2 border-purple-300 dark:border-purple-700`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-purple-200' : 'text-purple-700'}`}>Average Debt</p>
            <p className={`text-3xl font-bold ${theme === 'dark' ? 'text-white' : 'text-purple-900'}`}>${debts.length > 0 ? (totalDebts / debts.length).toFixed(2) : '0.00'}</p>
          </motion.div>
        </div>

        {/* Tabs */}
        <HorizontalTabs tabs={tabs} activeTab={activeTab} onTabChange={setActiveTab} theme={theme} />

        {/* Debts List */}
        <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} className={`rounded-2xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
          <div className="flex items-center justify-between mb-4">
            <h2 className="text-2xl font-bold flex items-center gap-2">
              <AlertCircle size={24} /> Debts ({filteredDebts.length})
            </h2>
            <button className="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
              <Plus size={20} /> New
            </button>
          </div>
          <div className="overflow-x-auto">
            <table className="w-full">
              <thead>
                <tr className={`border-b-2 ${theme === 'dark' ? 'border-gray-700' : 'border-gray-300'}`}>
                  <th className="text-left py-3 px-4 font-semibold">Debt ID</th>
                  <th className="text-left py-3 px-4 font-semibold">Total</th>
                  <th className="text-left py-3 px-4 font-semibold">Paid</th>
                  <th className="text-left py-3 px-4 font-semibold">Remaining</th>
                  <th className="text-left py-3 px-4 font-semibold">Status</th>
                </tr>
              </thead>
              <tbody>
                {filteredDebts.length === 0 ? (
                  <tr>
                    <td colSpan={5} className="py-8 text-center text-gray-500">
                      📭 No debts found
                    </td>
                  </tr>
                ) : (
                  filteredDebts.map((debt) => (
                    <tr key={debt.id} className={`border-t ${theme === 'dark' ? 'border-gray-700 hover:bg-gray-700' : 'border-gray-300 hover:bg-gray-50'}`}>
                      <td className="py-3 px-4 font-mono text-sm">{debt.id.slice(0, 8)}</td>
                      <td className="py-3 px-4 font-semibold">${debt.amount.toFixed(2)}</td>
                      <td className="py-3 px-4 text-green-600">${debt.paid.toFixed(2)}</td>
                      <td className="py-3 px-4 text-red-600 font-semibold">${(debt.amount - debt.paid).toFixed(2)}</td>
                      <td className="py-3 px-4">
                        <span className={`px-3 py-1 rounded-full text-xs font-semibold ${
                          debt.paid >= debt.amount
                            ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
                            : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'
                        }`}>
                          {debt.paid >= debt.amount ? '✅ Settled' : '⏳ Pending'}
                        </span>
                      </td>
                    </tr>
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
