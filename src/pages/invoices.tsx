import { useState, useEffect } from 'react'
import { useRouter } from 'next/router'
import { useAppStore } from '@/hooks/useAppStore'
import { storage } from '@/lib/storage-service'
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
      router.push('/access/login')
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
    { id: 'all', label: 'All', count: invoices.length },
    { id: 'paid', label: 'Paid', count: paidCount },
    { id: 'pending', label: 'Pending', count: pendingCount },
  ]

  return (
    <DashboardContainer>
      <div className="max-w-7xl mx-auto">
        {/* Header */}
        <motion.div initial={{ opacity: 0, y: 10 }} animate={{ opacity: 1, y: 0 }} className="mb-8">
          <h1 className="text-4xl font-light mb-1 text-gray-900 dark:text-white">Invoices</h1>
          <p className={`text-base ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Manage invoices and payments</p>
        </motion.div>

        {/* Stats Grid */}
        <motion.div initial={{ opacity: 0 }} animate={{ opacity: 1 }} className="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
          {[
            { label: 'Total', value: invoices.length, color: 'blue' },
            { label: 'Paid', value: `$${invoices.filter(i => i.status === 'paid').reduce((s, i) => s + i.total, 0).toFixed(0)}`, color: 'green' },
            { label: 'Pending', value: pendingCount, color: 'amber' },
            { label: 'Total Value', value: `$${invoices.reduce((sum, i) => sum + i.total, 0).toFixed(0)}`, color: 'blue' },
          ].map((stat, i) => (
            <motion.div key={i} initial={{ opacity: 0, y: 10 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: i * 0.05 }} className={`p-6 rounded-lg border ${theme === 'dark' ? 'bg-gray-800/50 border-gray-700/50' : 'bg-white border-gray-200'}`}>
              <p className={`text-xs font-medium mb-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>{stat.label}</p>
              <p className={`text-2xl font-light ${stat.color === 'blue' ? 'text-blue-600' : stat.color === 'green' ? 'text-green-600' : 'text-amber-600'}`}>{stat.value}</p>
            </motion.div>
          ))}
        </motion.div>

        {/* Tabs */}
        <HorizontalTabs tabs={tabs} activeTab={activeTab} onTabChange={setActiveTab} theme={theme} />

        {/* Invoices List */}
        <motion.div initial={{ opacity: 0, y: 10 }} animate={{ opacity: 1, y: 0 }} className={`rounded-lg border ${theme === 'dark' ? 'bg-gray-800/50 border-gray-700/50' : 'bg-white border-gray-200'}`}>
          <div className="p-6 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <h2 className="text-lg font-semibold text-gray-900 dark:text-white">
              Invoices ({filteredInvoices.length})
            </h2>
            <button className="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 transition flex items-center gap-2">
              <Plus size={16} /> New
            </button>
          </div>
          <div className="overflow-x-auto">
            <table className="w-full">
              <thead>
                <tr className={`border-b ${theme === 'dark' ? 'border-gray-700' : 'border-gray-200'}`}>
                  <th className={`text-left py-4 px-6 text-xs font-semibold ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>ID</th>
                  <th className={`text-left py-4 px-6 text-xs font-semibold ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Amount</th>
                  <th className={`text-left py-4 px-6 text-xs font-semibold ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Status</th>
                  <th className={`text-left py-4 px-6 text-xs font-semibold ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Date</th>
                </tr>
              </thead>
              <tbody>
                {filteredInvoices.length === 0 ? (
                  <tr>
                    <td colSpan={4} className="py-12 text-center text-gray-500">
                      No invoices found
                    </td>
                  </tr>
                ) : (
                  filteredInvoices.map((invoice) => (
                    <tr key={invoice.id} className={`border-b ${theme === 'dark' ? 'border-gray-700 hover:bg-gray-700/30' : 'border-gray-200 hover:bg-gray-50'} transition`}>
                      <td className="py-4 px-6 text-sm font-mono text-gray-900 dark:text-white">{invoice.id.slice(0, 8)}</td>
                      <td className="py-4 px-6 text-sm font-semibold text-blue-600">${invoice.total.toFixed(2)}</td>
                      <td className="py-4 px-6">
                        <span className={`px-3 py-1 rounded-full text-xs font-medium ${
                          invoice.status === 'paid'
                            ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300'
                            : 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300'
                        }`}>
                          {invoice.status === 'paid' ? 'Paid' : 'Pending'}
                        </span>
                      </td>
                      <td className={`py-4 px-6 text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
                        {new Date(invoice.date).toLocaleDateString()}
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
