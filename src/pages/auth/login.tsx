import { useState } from 'react'
import { useRouter } from 'next/router'
import { Chrome, Mail } from 'lucide-react'
import { useAppStore } from '@/store/app'
import { signInWithGoogle } from '@/lib/auth'

export default function Login() {
  const router = useRouter()
  const { theme } = useAppStore()
  const [loading, setLoading] = useState(false)
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')

  const handleGoogleSignIn = async () => {
    setLoading(true)
    const result = await signInWithGoogle()
    if (result?.error) {
      alert('Sign in failed: ' + result.error.message)
    }
    setLoading(false)
  }

  const handleEmailSignIn = (e: React.FormEvent) => {
    e.preventDefault()
    // Store credentials in session for demo
    if (email && password) {
      localStorage.setItem('auth-token', 'demo-token')
      router.push('/dashboard')
    }
  }

  return (
    <div className={`min-h-screen ${theme === 'dark' ? 'bg-gray-900' : 'bg-gradient-to-br from-blue-50 to-indigo-100'} flex items-center justify-center p-4`}>
      <div className={`w-full max-w-md rounded-2xl shadow-xl p-8 ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'}`}>
        {/* Logo */}
        <div className="text-center mb-8">
          <h1 className="text-3xl font-bold text-blue-600 mb-2">MS Shop</h1>
          <p className={`${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Store Management System</p>
        </div>

        {/* Google Sign In */}
        <button
          onClick={handleGoogleSignIn}
          disabled={loading}
          className="w-full mb-6 py-3 px-4 rounded-lg border-2 border-blue-600 text-blue-600 font-semibold hover:bg-blue-50 dark:hover:bg-gray-700 transition flex items-center justify-center gap-2"
        >
          <Chrome size={20} />
          {loading ? 'Signing in...' : 'Sign in with Google'}
        </button>

        {/* Divider */}
        <div className="relative mb-6">
          <div className={`absolute inset-0 flex items-center ${theme === 'dark' ? 'border-gray-700' : 'border-gray-300'}`}>
            <div className={`w-full border-t ${theme === 'dark' ? 'border-gray-700' : 'border-gray-300'}`}></div>
          </div>
          <div className={`relative flex justify-center text-sm font-medium ${theme === 'dark' ? 'bg-gray-800 text-gray-400' : 'bg-white text-gray-500'}`}>
            <span className={`px-2 ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'}`}>Or continue with email</span>
          </div>
        </div>

        {/* Email Form */}
        <form onSubmit={handleEmailSignIn} className="space-y-4">
          <div>
            <label className={`block text-sm font-medium mb-2 ${theme === 'dark' ? 'text-gray-300' : 'text-gray-700'}`}>
              Email Address
            </label>
            <input
              type="email"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              className={`w-full px-4 py-2 rounded-lg border-2 focus:outline-none focus:border-blue-600 transition ${
                theme === 'dark'
                  ? 'bg-gray-700 border-gray-600 text-white'
                  : 'bg-gray-50 border-gray-300 text-gray-900'
              }`}
              placeholder="you@example.com"
              required
            />
          </div>

          <div>
            <label className={`block text-sm font-medium mb-2 ${theme === 'dark' ? 'text-gray-300' : 'text-gray-700'}`}>
              Password
            </label>
            <input
              type="password"
              value={password}
              onChange={(e) => setPassword(e.target.value)}
              className={`w-full px-4 py-2 rounded-lg border-2 focus:outline-none focus:border-blue-600 transition ${
                theme === 'dark'
                  ? 'bg-gray-700 border-gray-600 text-white'
                  : 'bg-gray-50 border-gray-300 text-gray-900'
              }`}
              placeholder="••••••••"
              required
            />
          </div>

          <button
            type="submit"
            className="w-full mt-6 py-3 px-4 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition flex items-center justify-center gap-2"
          >
            <Mail size={20} />
            Sign in with Email
          </button>
        </form>

        {/* Sign Up Link */}
        <p className={`text-center mt-6 text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
          Don't have an account?{' '}
          <a href="/auth/signup" className="text-blue-600 hover:underline font-semibold">
            Sign up
          </a>
        </p>

        {/* Demo Info */}
        <div className={`mt-6 p-4 rounded-lg ${theme === 'dark' ? 'bg-gray-700' : 'bg-blue-50'}`}>
          <p className={`text-xs ${theme === 'dark' ? 'text-gray-300' : 'text-blue-700'}`}>
            Demo: Use any email/password to test. Data syncs with Supabase when online.
          </p>
        </div>
      </div>
    </div>
  )
}
