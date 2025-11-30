import { useState } from 'react'
import { useRouter } from 'next/router'
import { Chrome, Mail, Loader2, Zap, Shield, TrendingUp } from 'lucide-react'
import { useAppStore } from '@/hooks/useAppStore'
import { signInWithGoogle } from '@/services/auth-service'
import { AuthContainer } from '@/ui/AuthContainer'

export default function LoginPage() {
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
    setLoading(true)
    if (email && password) {
      const token = localStorage.getItem('auth-token')
      const prefs = localStorage.getItem('store-preferences')
      
      localStorage.setItem('auth-token', 'demo-token-' + Date.now())
      
      setTimeout(() => {
        router.push(prefs ? '/dashboard' : '/auth/onboarding')
      }, 300)
    }
    setLoading(false)
  }

  return (
    <div className={`min-h-screen flex items-center justify-center ${theme === 'dark' ? 'bg-gray-900' : 'bg-gradient-to-br from-blue-50 via-white to-purple-50'}`}>
      <div className="w-full max-w-7xl px-4">
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
          {/* Left Side - Features */}
          <div className="hidden lg:block">
            <div className="space-y-8">
              <div>
                <h2 className="text-5xl font-bold mb-4 bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                  Welcome to Nerra
                </h2>
                <p className={`text-lg ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
                  Powerful store management made simple
                </p>
              </div>

              <div className="space-y-6">
                <div className="flex gap-4 items-start">
                  <div className="p-3 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg">
                    <Zap className="text-white" size={24} />
                  </div>
                  <div>
                    <h3 className={`font-semibold text-lg ${theme === 'dark' ? 'text-white' : 'text-gray-900'}`}>
                      Lightning Fast
                    </h3>
                    <p className={`text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
                      Offline-first architecture with automatic cloud sync
                    </p>
                  </div>
                </div>

                <div className="flex gap-4 items-start">
                  <div className="p-3 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg">
                    <Shield className="text-white" size={24} />
                  </div>
                  <div>
                    <h3 className={`font-semibold text-lg ${theme === 'dark' ? 'text-white' : 'text-gray-900'}`}>
                      Secure & Private
                    </h3>
                    <p className={`text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
                      Enterprise-grade security with encrypted data storage
                    </p>
                  </div>
                </div>

                <div className="flex gap-4 items-start">
                  <div className="p-3 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-lg">
                    <TrendingUp className="text-white" size={24} />
                  </div>
                  <div>
                    <h3 className={`font-semibold text-lg ${theme === 'dark' ? 'text-white' : 'text-gray-900'}`}>
                      Smart Analytics
                    </h3>
                    <p className={`text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
                      Real-time insights into sales, inventory, and customers
                    </p>
                  </div>
                </div>
              </div>

              {/* Stats */}
              <div className="grid grid-cols-3 gap-4 pt-8 border-t border-gray-200 dark:border-gray-700">
                <div>
                  <p className="text-2xl font-bold text-blue-600">10K+</p>
                  <p className={`text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Active Users</p>
                </div>
                <div>
                  <p className="text-2xl font-bold text-purple-600">99.9%</p>
                  <p className={`text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Uptime</p>
                </div>
                <div>
                  <p className="text-2xl font-bold text-indigo-600">24/7</p>
                  <p className={`text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Support</p>
                </div>
              </div>
            </div>
          </div>

          {/* Right Side - Login Form */}
          <div className={`rounded-2xl shadow-2xl p-8 ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'}`}>
            {/* Logo Mobile */}
            <div className="text-center mb-8 lg:hidden">
              <h1 className="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-2">
                ✨ Nerra
              </h1>
              <p className={`${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
                Modern Store Management
              </p>
            </div>

            {/* Heading */}
            <div className="mb-8 hidden lg:block">
              <h2 className={`text-2xl font-bold ${theme === 'dark' ? 'text-white' : 'text-gray-900'}`}>
                Sign In
              </h2>
              <p className={`text-sm mt-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
                Access your store dashboard
              </p>
            </div>

            {/* Google Sign In */}
            <button
              onClick={handleGoogleSignIn}
              disabled={loading}
              className={`w-full mb-4 py-3 px-4 rounded-xl font-semibold transition flex items-center justify-center gap-2 disabled:opacity-50 ${
                theme === 'dark'
                  ? 'bg-gray-700 hover:bg-gray-600 text-white border border-gray-600'
                  : 'bg-gray-50 hover:bg-gray-100 text-gray-900 border border-gray-200'
              }`}
            >
              {loading ? (
                <Loader2 size={20} className="animate-spin" />
              ) : (
                <Chrome size={20} />
              )}
              {loading ? 'Signing in...' : 'Continue with Google'}
            </button>

            {/* Divider */}
            <div className="relative mb-6">
              <div className={`absolute inset-0 flex items-center border-t ${theme === 'dark' ? 'border-gray-700' : 'border-gray-300'}`} />
              <div className={`relative flex justify-center text-xs font-medium ${theme === 'dark' ? 'bg-gray-800 text-gray-400' : 'bg-white text-gray-500'}`}>
                <span className={`px-2 ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'}`}>
                  OR EMAIL
                </span>
              </div>
            </div>

            {/* Email Form */}
            <form onSubmit={handleEmailSignIn} className="space-y-4">
              <div>
                <label className={`block text-sm font-semibold mb-2 ${theme === 'dark' ? 'text-gray-300' : 'text-gray-700'}`}>
                  Email Address
                </label>
                <input
                  type="email"
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                  className={`w-full px-4 py-3 rounded-xl border-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-0 transition ${
                    theme === 'dark'
                      ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400 focus:border-gray-600'
                      : 'bg-gray-50 border-gray-300 text-gray-900 placeholder-gray-400 focus:border-gray-300'
                  }`}
                  placeholder="you@example.com"
                  required
                />
              </div>

              <div>
                <div className="flex justify-between items-center mb-2">
                  <label className={`block text-sm font-semibold ${theme === 'dark' ? 'text-gray-300' : 'text-gray-700'}`}>
                    Password
                  </label>
                  <a href="#" className="text-sm text-blue-600 hover:text-blue-700 font-medium">
                    Forgot?
                  </a>
                </div>
                <input
                  type="password"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  className={`w-full px-4 py-3 rounded-xl border-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-0 transition ${
                    theme === 'dark'
                      ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400 focus:border-gray-600'
                      : 'bg-gray-50 border-gray-300 text-gray-900 placeholder-gray-400 focus:border-gray-300'
                  }`}
                  placeholder="••••••••"
                  required
                />
              </div>

              <button
                type="submit"
                disabled={loading}
                className="w-full mt-8 py-3 px-4 rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold hover:opacity-90 transition flex items-center justify-center gap-2 disabled:opacity-50 shadow-lg"
              >
                {loading ? (
                  <>
                    <Loader2 size={20} className="animate-spin" />
                    Signing in...
                  </>
                ) : (
                  <>
                    <Mail size={20} />
                    Sign In
                  </>
                )}
              </button>
            </form>

            {/* Sign Up Link */}
            <p className={`text-center mt-6 text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              Don't have an account?{' '}
              <a href="/auth/signup" className="text-blue-600 hover:text-blue-700 font-semibold transition">
                Create one
              </a>
            </p>

            {/* Demo Info */}
            <div className={`mt-8 p-4 rounded-xl ${theme === 'dark' ? 'bg-gray-700/50' : 'bg-blue-50 border border-blue-200'}`}>
              <p className={`text-xs ${theme === 'dark' ? 'text-gray-300' : 'text-blue-800'}`}>
                💡 <span className="font-semibold">Demo Mode:</span> Use any email/password to test. Data syncs with Supabase when configured.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  )
}
