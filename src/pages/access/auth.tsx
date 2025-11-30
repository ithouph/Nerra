import { useState, useEffect } from 'react'
import { useRouter } from 'next/router'
import { Chrome, Loader2, ArrowRight, Sparkles } from 'lucide-react'
import { useAppStore } from '@/hooks/useAppStore'
import { signInWithGoogle } from '@/lib/auth-service'
import { ThemeSwitch } from '@/ui/ThemeSwitch'
import { motion } from 'framer-motion'
import Link from 'next/link'

export default function AuthPage() {
  const router = useRouter()
  const { theme } = useAppStore()
  const [loading, setLoading] = useState<'google' | 'guest' | null>(null)
  const [error, setError] = useState<string | null>(null)

  // Redirect if already authenticated
  useEffect(() => {
    const token = typeof window !== 'undefined' ? localStorage.getItem('auth-token') : null
    if (token) {
      router.push('/dashboard')
    }
  }, [router])

  const handleGoogleSignIn = async () => {
    setLoading('google')
    setError(null)
    try {
      const result = await signInWithGoogle()
      if (result?.error) {
        setError('Sign in failed: ' + result.error.message)
        setLoading(null)
      }
    } catch (err) {
      console.error('Auth error:', err)
      setError('An error occurred. Please try again.')
      setLoading(null)
    }
  }

  const handleGuestLogin = async () => {
    setLoading('guest')
    setError(null)
    try {
      const guestToken = 'guest_' + Date.now()
      
      // Set in localStorage (client-side)
      localStorage.setItem('auth-token', guestToken)
      
      // Set in cookie (server-side middleware)
      const maxAge = 24 * 60 * 60 // 24 hours in seconds
      document.cookie = `auth-token=${guestToken}; max-age=${maxAge}; path=/; SameSite=Lax`
      
      // Wait for cookie to be set
      await new Promise(resolve => setTimeout(resolve, 100))
      
      // Navigate to dashboard
      router.push('/dashboard')
    } catch (err) {
      console.error('Guest login error:', err)
      setError('Failed to sign in as guest. Please try again.')
      setLoading(null)
    }
  }

  return (
    <div className={`min-h-screen flex flex-col items-center justify-center ${theme === 'dark' ? 'bg-gray-900' : 'bg-white'}`}>
      {/* Header */}
      <motion.header initial={{ opacity: 0 }} animate={{ opacity: 1 }} className={`absolute top-0 w-full border-b ${theme === 'dark' ? 'border-gray-800' : 'border-gray-200'}`}>
        <div className="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
          <Link href="/">
            <div className="flex items-center gap-3 cursor-pointer">
              <div className="p-2 bg-blue-600 rounded-lg">
                <Sparkles className="text-white" size={24} />
              </div>
              <h1 className="text-2xl font-light text-gray-900 dark:text-white">Nerra</h1>
            </div>
          </Link>
          <ThemeSwitch />
        </div>
      </motion.header>

      {/* Main */}
      <main className="flex items-center justify-center min-h-screen w-full px-6">
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.5 }}
          className="max-w-md w-full text-center"
        >
          {/* Icon */}
          <motion.div
            initial={{ scale: 0 }}
            animate={{ scale: 1 }}
            transition={{ delay: 0.2, duration: 0.4 }}
            className="mb-8 flex justify-center"
          >
            <div className="p-6 bg-blue-50 dark:bg-blue-900/20 rounded-2xl">
              <Sparkles size={48} className="text-blue-600" />
            </div>
          </motion.div>

          {/* Title */}
          <motion.h2
            initial={{ opacity: 0, y: 10 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ delay: 0.3, duration: 0.4 }}
            className="text-4xl font-light mb-2 text-gray-900 dark:text-white"
          >
            Welcome Back
          </motion.h2>

          {/* Description */}
          <motion.p
            initial={{ opacity: 0, y: 10 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ delay: 0.4, duration: 0.4 }}
            className={`text-lg mb-12 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}
          >
            Sign in to your store
          </motion.p>

          {/* Error Message */}
          {error && (
            <motion.div
              initial={{ opacity: 0, y: -10 }}
              animate={{ opacity: 1, y: 0 }}
              className="mb-6 p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg text-red-700 dark:text-red-300 text-sm"
            >
              {error}
            </motion.div>
          )}

          {/* Buttons */}
          <motion.div
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            transition={{ delay: 0.5, duration: 0.4 }}
            className="space-y-3"
          >
            {/* Google Button */}
            <motion.button
              whileHover={{ scale: 1.02 }}
              whileTap={{ scale: 0.98 }}
              onClick={handleGoogleSignIn}
              disabled={loading !== null}
              type="button"
              className="w-full py-3 px-4 rounded-lg font-medium transition flex items-center justify-center gap-2 disabled:opacity-50 bg-blue-600 hover:bg-blue-700 text-white"
            >
              {loading === 'google' ? (
                <>
                  <Loader2 size={20} className="animate-spin" />
                  <span>Signing in...</span>
                </>
              ) : (
                <>
                  <Chrome size={20} />
                  <span>Continue with Google</span>
                  <ArrowRight size={16} className="ml-auto" />
                </>
              )}
            </motion.button>

            {/* Guest Button */}
            <motion.button
              whileHover={{ scale: 1.02 }}
              whileTap={{ scale: 0.98 }}
              onClick={handleGuestLogin}
              disabled={loading !== null}
              type="button"
              className={`w-full py-3 px-4 rounded-lg font-medium transition flex items-center justify-center gap-2 disabled:opacity-50 ${
                theme === 'dark'
                  ? 'bg-gray-800 hover:bg-gray-700 text-white'
                  : 'bg-gray-100 hover:bg-gray-200 text-gray-900'
              }`}
            >
              {loading === 'guest' ? (
                <>
                  <Loader2 size={20} className="animate-spin" />
                  <span>Loading...</span>
                </>
              ) : (
                <>
                  <span>Continue as Guest</span>
                  <ArrowRight size={16} className="ml-auto" />
                </>
              )}
            </motion.button>
          </motion.div>
        </motion.div>
      </main>
    </div>
  )
}
