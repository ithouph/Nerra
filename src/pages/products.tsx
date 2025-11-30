import { useState, useEffect } from 'react'
import { useRouter } from 'next/router'
import { useAppStore } from '@/hooks/useAppStore'
import { storage } from '@/lib/storage-service'
import { Product } from '@/types/models'
import Link from 'next/link'
import { Plus, LogOut } from 'lucide-react'
import { ThemeSwitch } from '@/ui/ThemeSwitch'

export default function Products() {
  const router = useRouter()
  const { theme } = useAppStore()
  const [products, setProducts] = useState<Product[]>([])
  const [name, setName] = useState('')
  const [category, setCategory] = useState('')
  const [price, setPrice] = useState('')
  const [quantity, setQuantity] = useState('')

  useEffect(() => {
    const token = localStorage.getItem('auth-token')
    if (!token) {
      router.push('/access/login')
      return
    }
    setProducts(storage.getProducts())
  }, [router])

  const handleAddProduct = (e: React.FormEvent) => {
    e.preventDefault()
    if (name && category && price && quantity) {
      const newProduct: Product = {
        id: Date.now().toString(),
        name,
        category,
        price: parseFloat(price),
        quantity: parseInt(quantity),
        date: new Date().toISOString(),
      }
      const updated = [...products, newProduct]
      setProducts(updated)
      storage.saveProducts(updated)
      setName('')
      setCategory('')
      setPrice('')
      setQuantity('')
    }
  }

  const handleLogout = () => {
    localStorage.removeItem('auth-token')
    router.push('/access/login')
  }

  return (
    <div className={`min-h-screen ${theme === 'dark' ? 'bg-gray-900 text-white' : 'bg-gray-50 text-gray-900'}`}>
      <header className={`${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow`}>
        <div className="max-w-7xl mx-auto px-4 py-6 flex justify-between items-center">
          <Link href="/dashboard">
            <h1 className="text-3xl font-light text-blue-600 cursor-pointer">Nerra</h1>
          </Link>
          <div className="flex items-center gap-4">
            <ThemeSwitch />
            <button
              onClick={handleLogout}
              className="p-2 rounded-lg bg-red-600 text-white hover:bg-red-700 transition"
              title="Logout"
            >
              <LogOut size={20} />
            </button>
          </div>
        </div>
      </header>

      <main className="max-w-7xl mx-auto px-4 py-8">
        <div className={`rounded-lg ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-sm p-6 mb-8`}>
          <h2 className="text-2xl font-light mb-4 flex items-center gap-2">
            <Plus size={24} /> Add Product
          </h2>
          <form onSubmit={handleAddProduct} className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <input
              type="text"
              placeholder="Product Name"
              value={name}
              onChange={(e) => setName(e.target.value)}
              className={`px-4 py-2 rounded-lg border-2 focus:outline-none ${
                theme === 'dark' ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-300'
              }`}
              required
            />
            <input
              type="text"
              placeholder="Category"
              value={category}
              onChange={(e) => setCategory(e.target.value)}
              className={`px-4 py-2 rounded-lg border-2 focus:outline-none ${
                theme === 'dark' ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-300'
              }`}
              required
            />
            <input
              type="number"
              placeholder="Price"
              value={price}
              onChange={(e) => setPrice(e.target.value)}
              className={`px-4 py-2 rounded-lg border-2 focus:outline-none ${
                theme === 'dark' ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-300'
              }`}
              required
            />
            <input
              type="number"
              placeholder="Quantity"
              value={quantity}
              onChange={(e) => setQuantity(e.target.value)}
              className={`px-4 py-2 rounded-lg border-2 focus:outline-none ${
                theme === 'dark' ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-300'
              }`}
              required
            />
            <button
              type="submit"
              className="col-span-full md:col-span-1 lg:col-span-4 py-2 px-4 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition"
            >
              Add Product
            </button>
          </form>
        </div>

        <div className={`rounded-lg ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-sm p-6`}>
          <h2 className="text-2xl font-light mb-4">Products ({products.length})</h2>
          <div className="overflow-x-auto">
            <table className="w-full">
              <thead>
                <tr className={theme === 'dark' ? 'border-gray-700' : 'border-gray-300'}>
                  <th className="text-left py-3 px-4 font-semibold">Name</th>
                  <th className="text-left py-3 px-4 font-semibold">Category</th>
                  <th className="text-left py-3 px-4 font-semibold">Price</th>
                  <th className="text-left py-3 px-4 font-semibold">Quantity</th>
                  <th className="text-left py-3 px-4 font-semibold">Date</th>
                </tr>
              </thead>
              <tbody>
                {products.map((product) => (
                  <tr key={product.id} className={`border-t ${theme === 'dark' ? 'border-gray-700 hover:bg-gray-700' : 'border-gray-300 hover:bg-gray-50'}`}>
                    <td className="py-3 px-4">{product.name}</td>
                    <td className="py-3 px-4">{product.category}</td>
                    <td className="py-3 px-4">${product.price.toFixed(2)}</td>
                    <td className="py-3 px-4">{product.quantity}</td>
                    <td className="py-3 px-4 text-sm">{new Date(product.date).toLocaleDateString()}</td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>
  )
}
