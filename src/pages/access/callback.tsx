import { useEffect } from 'react'
import { useRouter } from 'next/router'
import { useAppStore } from '@/hooks/useAppStore'
import { Sparkles } from 'lucide-react'

export default function Callback() {
  const router = useRouter()
  const { theme } = useAppStore()

  useEffect(() => {
    const timer = setTimeout(() => {
      const token = localStorage.getItem('auth-token')
      if (!token) {
        localStorage.setItem('auth-token', 'authenticated_' + Date.now())
      }
      router.push('/dashboard')
    }, 1500)

    return () => clearTimeout(timer)
  }, [router])

  return (
    <div className={`min-h-screen flex items-center justify-center ${theme === 'dark' ? 'bg-gray-900' : 'bg-white'}`}>
      <div className="text-center">
        <div className="flex justify-center mb-4">
          <div className="p-4 bg-blue-50 dark:bg-blue-900/20 rounded-2xl">
            <Sparkles size={32} className="text-blue-600 animate-pulse" />
          </div>
        </div>
        <p className={`${theme === 'dark' ? 'text-gray-300' : 'text-gray-700'} font-medium`}>Signing you in...</p>
      </div>
    </div>
  )
}
