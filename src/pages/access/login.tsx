import { useState } from 'react'
import { useRouter } from 'next/router'
import { Chrome, Loader2, Zap, Shield, TrendingUp } from 'lucide-react'
import { useAppStore } from '@/hooks/useAppStore'
import { signInWithGoogle } from '@/services/auth-service'

export default function LoginPage() {
  const router = useRouter()
  const { theme } = useAppStore()
  const [loading, setLoading] = useState(false)

  const handleGoogleSignIn = async () => {
    setLoading(true)
    const result = await signInWithGoogle()
    if (result?.error) {
      alert('Sign in failed: ' + result.error.message)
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
              className="w-full py-4 px-4 rounded-xl font-semibold transition flex items-center justify-center gap-2 disabled:opacity-50 bg-gradient-to-r from-blue-600 to-purple-600 text-white hover:opacity-90 shadow-lg"
            >
              {loading ? (
                <>
                  <Loader2 size={20} className="animate-spin" />
                  Signing in...
                </>
              ) : (
                <>
                  <Chrome size={20} />
                  Sign In with Google
                </>
              )}
            </button>

            {/* Sign Up Link */}
            <p className={`text-center mt-6 text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              Don't have an account?{' '}
              <a href="/auth/signup" className="text-blue-600 hover:text-blue-700 font-semibold transition">
                Create one
              </a>
            </p>
          </div>
        </div>
      </div>
    </div>
  )
}
