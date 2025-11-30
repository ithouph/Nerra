import { useState, useEffect } from 'react'
import { useRouter } from 'next/router'
import { useAppStore } from '@/hooks/useAppStore'
import { storage } from '@/services/storage-service'
import { Invoice } from '@/types/models'
import { DashboardContainer } from '@/ui/DashboardContainer'
import { FileText } from 'lucide-react'

export default function InvoicesPage() {
  const router = useRouter()
  const { theme } = useAppStore()
  const [invoices, setInvoices] = useState<Invoice[]>([])

  useEffect(() => {
    const token = localStorage.getItem('auth-token')
    if (!token) {
      router.push('/auth/login')
      return
    }
    setInvoices(storage.getInvoices())
  }, [router])

  return (
    <DashboardContainer>
      <div>
        <h1 className="text-4xl font-bold mb-8">Invoices</h1>

        {/* Stats */}
        <div className="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
          <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              Total Invoices
            </p>
            <p className="text-3xl font-bold">{invoices.length}</p>
          </div>
          <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              Paid
            </p>
            <p className="text-3xl font-bold text-green-600">
              {invoices.filter(i => i.status === 'paid').length}
            </p>
          </div>
          <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              Pending
            </p>
            <p className="text-3xl font-bold text-yellow-600">
              {invoices.filter(i => i.status !== 'paid').length}
            </p>
          </div>
          <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              Total Value
            </p>
            <p className="text-3xl font-bold">
              ${invoices.reduce((sum, i) => sum + i.total, 0).toFixed(2)}
            </p>
          </div>
        </div>

        {/* Invoices List */}
        <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
          <h2 className="text-2xl font-bold mb-4 flex items-center gap-2">
            <FileText size={24} /> All Invoices
          </h2>
          <div className="overflow-x-auto">
            <table className="w-full">
              <thead>
                <tr className={`border-b ${theme === 'dark' ? 'border-gray-700' : 'border-gray-300'}`}>
                  <th className="text-left py-3 px-4 font-semibold">Invoice ID</th>
                  <th className="text-left py-3 px-4 font-semibold">Total</th>
                  <th className="text-left py-3 px-4 font-semibold">Status</th>
                  <th className="text-left py-3 px-4 font-semibold">Date</th>
                </tr>
              </thead>
              <tbody>
                {invoices.length === 0 ? (
                  <tr>
                    <td colSpan={4} className="py-8 text-center text-gray-500">
                      No invoices yet
                    </td>
                  </tr>
                ) : (
                  invoices.map((invoice) => (
                    <tr key={invoice.id} className={`border-t ${theme === 'dark' ? 'border-gray-700 hover:bg-gray-700' : 'border-gray-300 hover:bg-gray-50'}`}>
                      <td className="py-3 px-4 font-mono text-sm">{invoice.id.slice(0, 8)}</td>
                      <td className="py-3 px-4 font-semibold">${invoice.total.toFixed(2)}</td>
                      <td className="py-3 px-4">
                        <span className={`px-3 py-1 rounded-full text-xs font-semibold ${
                          invoice.status === 'paid'
                            ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
                            : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200'
                        }`}>
                          {invoice.status}
                        </span>
                      </td>
                      <td className="py-3 px-4 text-sm">{new Date(invoice.date).toLocaleDateString()}</td>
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
