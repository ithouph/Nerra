import { useState, useEffect } from 'react'
import { useRouter } from 'next/router'
import { useAppStore } from '@/store/app'
import { storage } from '@/lib/storage'
import { Client } from '@/types'
import { DashboardLayout } from '@/components/layouts/DashboardLayout'
import { Plus, Loader2 } from 'lucide-react'

export default function ClientsPage() {
  const router = useRouter()
  const { theme } = useAppStore()
  const [clients, setClients] = useState<Client[]>([])
  const [loading, setLoading] = useState(false)
  const [name, setName] = useState('')
  const [phone, setPhone] = useState('')
  const [email, setEmail] = useState('')
  const [address, setAddress] = useState('')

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
    
    if (name && phone && email && address) {
      const newClient: Client = {
        id: Date.now().toString(),
        name,
        phone,
        email,
        address,
        isPrimary: false,
        date: new Date().toISOString(),
      }
      const updated = [...clients, newClient]
      setClients(updated)
      storage.saveClients(updated)
      setName('')
      setPhone('')
      setEmail('')
      setAddress('')
    }
    setLoading(false)
  }

  return (
    <DashboardLayout>
      <div>
        <h1 className="text-4xl font-bold mb-8">Clients Management</h1>

        {/* Add Form */}
        <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6 mb-8`}>
          <h2 className="text-2xl font-bold mb-4 flex items-center gap-2">
            <Plus size={24} /> Add New Client
          </h2>
          <form onSubmit={handleAddClient} className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <input
              type="text"
              placeholder="Full Name"
              value={name}
              onChange={(e) => setName(e.target.value)}
              className={`px-4 py-2 rounded-lg border-2 focus:outline-none ${
                theme === 'dark' ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-300'
              }`}
              required
            />
            <input
              type="email"
              placeholder="Email Address"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              className={`px-4 py-2 rounded-lg border-2 focus:outline-none ${
                theme === 'dark' ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-300'
              }`}
              required
            />
            <input
              type="tel"
              placeholder="Phone Number"
              value={phone}
              onChange={(e) => setPhone(e.target.value)}
              className={`px-4 py-2 rounded-lg border-2 focus:outline-none ${
                theme === 'dark' ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-300'
              }`}
              required
            />
            <input
              type="text"
              placeholder="Address"
              value={address}
              onChange={(e) => setAddress(e.target.value)}
              className={`px-4 py-2 rounded-lg border-2 focus:outline-none ${
                theme === 'dark' ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-300'
              }`}
              required
            />
            <button
              type="submit"
              disabled={loading}
              className="col-span-full md:col-span-1 lg:col-span-4 py-2 px-4 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition flex items-center justify-center gap-2 disabled:opacity-50"
            >
              {loading ? (
                <>
                  <Loader2 size={20} className="animate-spin" />
                  Adding...
                </>
              ) : (
                <>
                  <Plus size={20} />
                  Add Client
                </>
              )}
            </button>
          </form>
        </div>

        {/* Clients List */}
        <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
          <h2 className="text-2xl font-bold mb-4">All Clients ({clients.length})</h2>
          <div className="overflow-x-auto">
            <table className="w-full">
              <thead>
                <tr className={`border-b ${theme === 'dark' ? 'border-gray-700' : 'border-gray-300'}`}>
                  <th className="text-left py-3 px-4 font-semibold">Name</th>
                  <th className="text-left py-3 px-4 font-semibold">Email</th>
                  <th className="text-left py-3 px-4 font-semibold">Phone</th>
                  <th className="text-left py-3 px-4 font-semibold">Address</th>
                  <th className="text-left py-3 px-4 font-semibold">Date Added</th>
                </tr>
              </thead>
              <tbody>
                {clients.map((client) => (
                  <tr key={client.id} className={`border-t ${theme === 'dark' ? 'border-gray-700 hover:bg-gray-700' : 'border-gray-300 hover:bg-gray-50'}`}>
                    <td className="py-3 px-4 font-medium">{client.name}</td>
                    <td className="py-3 px-4">{client.email}</td>
                    <td className="py-3 px-4">{client.phone}</td>
                    <td className="py-3 px-4 text-sm">{client.address}</td>
                    <td className="py-3 px-4 text-sm">{new Date(client.date).toLocaleDateString()}</td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </DashboardLayout>
  )
}
