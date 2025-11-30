import { useState, useEffect } from 'react'
import { useRouter } from 'next/router'
import { useAppStore } from '@/hooks/useAppStore'
import { storage } from '@/services/storage-service'
import { Invoice } from '@/types/models'
import { DashboardContainer } from '@/ui/DashboardContainer'
import { HorizontalTabs } from '@/ui/HorizontalTabs'
import { FileText, Plus } from 'lucide-react'
import { motion } from 'framer-motion'

export default function InvoicesPage() {
  const router = useRouter()
  const { theme } = useAppStore()
  const [invoices, setInvoices] = useState<Invoice[]>([])
  const [activeTab, setActiveTab] = useState('all')

  useEffect(() => {
    const token = localStorage.getItem('auth-token')
    if (!token) {
      router.push('/auth/login')
      return
    }
    setInvoices(storage.getInvoices())
  }, [router])

  const paidCount = invoices.filter(i => i.status === 'paid').length
  const pendingCount = invoices.filter(i => i.status !== 'paid').length

  const filteredInvoices = activeTab === 'all' 
    ? invoices 
    : activeTab === 'paid'
      ? invoices.filter(i => i.status === 'paid')
      : invoices.filter(i => i.status !== 'paid')

  const tabs = [
    { id: 'all', label: '📋 All', count: invoices.length },
    { id: 'paid', label: '✅ Paid', count: paidCount },
    { id: 'pending', label: '⏳ Pending', count: pendingCount },
  ]

  return (
    <DashboardContainer>
      <div>
        <h1 className="text-4xl font-bold mb-2">📄 Invoices</h1>
        <p className={`mb-8 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Manage your invoices and payment status</p>

        {/* Status Cards */}
        <div className="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
          <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} className={`rounded-2xl ${theme === 'dark' ? 'bg-gradient-to-br from-blue-900 to-blue-800' : 'bg-gradient-to-br from-blue-50 to-blue-100'} shadow-md p-6 border-2 border-blue-300 dark:border-blue-700`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-blue-200' : 'text-blue-700'}`}>Total</p>
            <p className={`text-3xl font-bold ${theme === 'dark' ? 'text-white' : 'text-blue-900'}`}>{invoices.length}</p>
          </motion.div>
          <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 0.1 }} className={`rounded-2xl ${theme === 'dark' ? 'bg-gradient-to-br from-green-900 to-green-800' : 'bg-gradient-to-br from-green-50 to-green-100'} shadow-md p-6 border-2 border-green-300 dark:border-green-700`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-green-200' : 'text-green-700'}`}>Paid</p>
            <p className={`text-3xl font-bold ${theme === 'dark' ? 'text-white' : 'text-green-900'}`}>${invoices.filter(i => i.status === 'paid').reduce((s, i) => s + i.total, 0).toFixed(2)}</p>
          </motion.div>
          <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 0.2 }} className={`rounded-2xl ${theme === 'dark' ? 'bg-gradient-to-br from-yellow-900 to-yellow-800' : 'bg-gradient-to-br from-yellow-50 to-yellow-100'} shadow-md p-6 border-2 border-yellow-300 dark:border-yellow-700`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-yellow-200' : 'text-yellow-700'}`}>Pending</p>
            <p className={`text-3xl font-bold ${theme === 'dark' ? 'text-white' : 'text-yellow-900'}`}>{pendingCount}</p>
          </motion.div>
          <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 0.3 }} className={`rounded-2xl ${theme === 'dark' ? 'bg-gradient-to-br from-purple-900 to-purple-800' : 'bg-gradient-to-br from-purple-50 to-purple-100'} shadow-md p-6 border-2 border-purple-300 dark:border-purple-700`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-purple-200' : 'text-purple-700'}`}>Total Value</p>
            <p className={`text-3xl font-bold ${theme === 'dark' ? 'text-white' : 'text-purple-900'}`}>${invoices.reduce((sum, i) => sum + i.total, 0).toFixed(2)}</p>
          </motion.div>
        </div>

        {/* Tabs */}
        <HorizontalTabs tabs={tabs} activeTab={activeTab} onTabChange={setActiveTab} theme={theme} />

        {/* Invoices List */}
        <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} className={`rounded-2xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
          <div className="flex items-center justify-between mb-4">
            <h2 className="text-2xl font-bold flex items-center gap-2">
              <FileText size={24} /> Invoices ({filteredInvoices.length})
            </h2>
            <button className="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
              <Plus size={20} /> New
            </button>
          </div>
          <div className="overflow-x-auto">
            <table className="w-full">
              <thead>
                <tr className={`border-b-2 ${theme === 'dark' ? 'border-gray-700' : 'border-gray-300'}`}>
                  <th className="text-left py-3 px-4 font-semibold">Invoice ID</th>
                  <th className="text-left py-3 px-4 font-semibold">Amount</th>
                  <th className="text-left py-3 px-4 font-semibold">Status</th>
                  <th className="text-left py-3 px-4 font-semibold">Date</th>
                </tr>
              </thead>
              <tbody>
                {filteredInvoices.length === 0 ? (
                  <tr>
                    <td colSpan={4} className="py-8 text-center text-gray-500">
                      📭 No invoices found
                    </td>
                  </tr>
                ) : (
                  filteredInvoices.map((invoice) => (
                    <tr key={invoice.id} className={`border-t ${theme === 'dark' ? 'border-gray-700 hover:bg-gray-700' : 'border-gray-300 hover:bg-gray-50'}`}>
                      <td className="py-3 px-4 font-mono text-sm">{invoice.id.slice(0, 8)}</td>
                      <td className="py-3 px-4 font-semibold text-blue-600">${invoice.total.toFixed(2)}</td>
                      <td className="py-3 px-4">
                        <span className={`px-3 py-1 rounded-full text-xs font-semibold ${
                          invoice.status === 'paid'
                            ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
                            : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200'
                        }`}>
                          {invoice.status === 'paid' ? '✅ Paid' : '⏳ Pending'}
                        </span>
                      </td>
                      <td className="py-3 px-4 text-sm">{new Date(invoice.date).toLocaleDateString()}</td>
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
