import { useState, useEffect } from 'react'
import { useRouter } from 'next/router'
import { useAppStore } from '@/hooks/useAppStore'
import { storage } from '@/services/storage-service'
import { Client } from '@/types/models'
import { DashboardContainer } from '@/ui/DashboardContainer'
import { HorizontalTabs } from '@/ui/HorizontalTabs'
import { Plus, Loader2, Users } from 'lucide-react'
import { motion } from 'framer-motion'

export default function ClientsPage() {
  const router = useRouter()
  const { theme } = useAppStore()
  const [clients, setClients] = useState<Client[]>([])
  const [loading, setLoading] = useState(false)
  const [firstName, setFirstName] = useState('')
  const [lastName, setLastName] = useState('')
  const [phone, setPhone] = useState('')
  const [email, setEmail] = useState('')
  const [address, setAddress] = useState('')
  const [activeTab, setActiveTab] = useState('all')

  useEffect(() => {
    const token = localStorage.getItem('auth-token')
    if (!token) {
      router.push('/auth/login')
      return
    }
    setClients(storage.getClients())
  }, [router])

  const handleAddClient = (e: React.FormEvent) => {
    e.preventDefault()
    setLoading(true)
    
    if (firstName && lastName && phone) {
      const newClient: Client = {
        id: Date.now().toString(),
        firstName,
        lastName,
        phone,
        email,
        address,
        isPrimary: false,
        date: new Date().toISOString(),
      }
      const updated = [...clients, newClient]
      setClients(updated)
      storage.saveClients(updated)
      setFirstName('')
      setLastName('')
      setPhone('')
      setEmail('')
      setAddress('')
    }
    setLoading(false)
  }

  const tabs = [
    { id: 'all', label: '👥 All', count: clients.length },
    { id: 'vip', label: '⭐ VIP', count: clients.filter(c => c.isPrimary).length },
  ]

  const filteredClients = activeTab === 'all' ? clients : clients.filter(c => c.isPrimary)

  return (
    <DashboardContainer>
      <div>
        <h1 className="text-4xl font-bold mb-2">👥 Clients</h1>
        <p className={`mb-8 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Manage your customer relationships</p>

        {/* Stats */}
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
          <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} className={`rounded-2xl ${theme === 'dark' ? 'bg-gradient-to-br from-blue-900 to-blue-800' : 'bg-gradient-to-br from-blue-50 to-blue-100'} shadow-md p-6 border-2 border-blue-300 dark:border-blue-700`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-blue-200' : 'text-blue-700'}`}>Total Clients</p>
            <p className={`text-3xl font-bold ${theme === 'dark' ? 'text-white' : 'text-blue-900'}`}>{clients.length}</p>
          </motion.div>
          <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 0.1 }} className={`rounded-2xl ${theme === 'dark' ? 'bg-gradient-to-br from-purple-900 to-purple-800' : 'bg-gradient-to-br from-purple-50 to-purple-100'} shadow-md p-6 border-2 border-purple-300 dark:border-purple-700`}>
            <p className={`text-sm font-medium mb-2 ${theme === 'dark' ? 'text-purple-200' : 'text-purple-700'}`}>VIP Clients</p>
            <p className={`text-3xl font-bold ${theme === 'dark' ? 'text-white' : 'text-purple-900'}`}>{clients.filter(c => c.isPrimary).length}</p>
          </motion.div>
        </div>

        {/* Tabs */}
        <HorizontalTabs tabs={tabs} activeTab={activeTab} onTabChange={setActiveTab} theme={theme} />

        {/* Add Form */}
        <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} className={`rounded-2xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6 mb-8`}>
          <h2 className="text-2xl font-bold mb-4 flex items-center gap-2">
            <Plus size={24} /> Add New Client
          </h2>
          <form onSubmit={handleAddClient} className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <input
              type="text"
              placeholder="First Name"
              value={firstName}
              onChange={(e) => setFirstName(e.target.value)}
              className={`px-4 py-2 rounded-xl border-2 focus:outline-none focus:ring-2 focus:ring-blue-500 ${
                theme === 'dark' ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-300'
              }`}
              required
            />
            <input
              type="text"
              placeholder="Last Name"
              value={lastName}
              onChange={(e) => setLastName(e.target.value)}
              className={`px-4 py-2 rounded-xl border-2 focus:outline-none focus:ring-2 focus:ring-blue-500 ${
                theme === 'dark' ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-300'
              }`}
              required
            />
            <input
              type="tel"
              placeholder="Phone"
              value={phone}
              onChange={(e) => setPhone(e.target.value)}
              className={`px-4 py-2 rounded-xl border-2 focus:outline-none focus:ring-2 focus:ring-blue-500 ${
                theme === 'dark' ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-300'
              }`}
              required
            />
            <input
              type="email"
              placeholder="Email"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              className={`px-4 py-2 rounded-xl border-2 focus:outline-none focus:ring-2 focus:ring-blue-500 ${
                theme === 'dark' ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-300'
              }`}
            />
            <button
              type="submit"
              disabled={loading}
              className="col-span-full md:col-span-2 lg:col-span-1 py-2 px-4 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition flex items-center justify-center gap-2 disabled:opacity-50"
            >
              {loading ? <Loader2 size={20} className="animate-spin" /> : <Plus size={20} />}
            </button>
          </form>
        </motion.div>

        {/* Clients List */}
        <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} className={`rounded-2xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
          <div className="flex items-center justify-between mb-4">
            <h2 className="text-2xl font-bold flex items-center gap-2">
              <Users size={24} /> Clients ({filteredClients.length})
            </h2>
          </div>
          <div className="overflow-x-auto">
            <table className="w-full">
              <thead>
                <tr className={`border-b-2 ${theme === 'dark' ? 'border-gray-700' : 'border-gray-300'}`}>
                  <th className="text-left py-3 px-4 font-semibold">Name</th>
                  <th className="text-left py-3 px-4 font-semibold">Phone</th>
                  <th className="text-left py-3 px-4 font-semibold">Email</th>
                  <th className="text-left py-3 px-4 font-semibold">Type</th>
                  <th className="text-left py-3 px-4 font-semibold">Date</th>
                </tr>
              </thead>
              <tbody>
                {filteredClients.length === 0 ? (
                  <tr>
                    <td colSpan={5} className="py-8 text-center text-gray-500">📭 No clients found</td>
                  </tr>
                ) : (
                  filteredClients.map((client) => (
                    <tr key={client.id} className={`border-t ${theme === 'dark' ? 'border-gray-700 hover:bg-gray-700' : 'border-gray-300 hover:bg-gray-50'}`}>
                      <td className="py-3 px-4 font-medium">{client.firstName} {client.lastName}</td>
                      <td className="py-3 px-4">{client.phone}</td>
                      <td className="py-3 px-4 text-sm text-blue-600">{client.email}</td>
                      <td className="py-3 px-4">
                        <span className={`px-2 py-1 rounded-full text-xs font-semibold ${
                          client.isPrimary 
                            ? 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200'
                            : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200'
                        }`}>
                          {client.isPrimary ? '⭐ VIP' : '👤 Regular'}
                        </span>
                      </td>
                      <td className="py-3 px-4 text-sm">{new Date(client.date).toLocaleDateString()}</td>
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
