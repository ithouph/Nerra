import { useState } from 'react'
import { useRouter } from 'next/router'
import { useAppStore } from '@/hooks/useAppStore'
import { AuthContainer } from '@/ui/AuthContainer'
import { Loader2, ArrowRight } from 'lucide-react'

export default function SignupPage() {
  const router = useRouter()
  const { theme, setUser } = useAppStore()
  const [loading, setLoading] = useState(false)
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [name, setName] = useState('')

  const handleSignup = (e: React.FormEvent) => {
    e.preventDefault()
    setLoading(true)
    if (email && password && name) {
      setUser({
        id: Date.now().toString(),
        email,
        name,
      })
      localStorage.setItem('auth-token', 'demo-token-' + Date.now())
      localStorage.setItem('user-name', name)
      
      setTimeout(() => {
        router.push('/auth/onboarding')
      }, 300)
    }
    setLoading(false)
  }

  return (
    <div className={`min-h-screen flex items-center justify-center ${theme === 'dark' ? 'bg-gray-900' : 'bg-gradient-to-br from-blue-50 via-white to-purple-50'}`}>
      <div className="w-full max-w-2xl px-4">
        <div className="mx-auto max-w-md">
          {/* Logo */}
          <div className="text-center mb-10">
            <h1 className="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-2">
              ✨ Nerra
            </h1>
            <p className={`text-lg ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              Create Your Store Account
            </p>
          </div>

          {/* Card */}
          <div className={`rounded-2xl shadow-2xl p-8 ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'}`}>
            <h2 className={`text-2xl font-bold mb-2 ${theme === 'dark' ? 'text-white' : 'text-gray-900'}`}>
              Get Started
            </h2>
            <p className={`text-sm mb-8 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              Join thousands of store owners managing their business with Nerra
            </p>

            {/* Form */}
            <form onSubmit={handleSignup} className="space-y-4">
              <div>
                <label className={`block text-sm font-semibold mb-2 ${theme === 'dark' ? 'text-gray-300' : 'text-gray-700'}`}>
                  Full Name
                </label>
                <input
                  type="text"
                  value={name}
                  onChange={(e) => setName(e.target.value)}
                  className={`w-full px-4 py-3 rounded-xl border-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-0 transition ${
                    theme === 'dark'
                      ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400 focus:border-gray-600'
                      : 'bg-gray-50 border-gray-300 text-gray-900 placeholder-gray-400 focus:border-gray-300'
                  }`}
                  placeholder="John Doe"
                  required
                />
              </div>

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
                <label className={`block text-sm font-semibold mb-2 ${theme === 'dark' ? 'text-gray-300' : 'text-gray-700'}`}>
                  Password
                </label>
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
                <p className={`text-xs mt-2 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-500'}`}>
                  At least 8 characters recommended
                </p>
              </div>

              <button
                type="submit"
                disabled={loading}
                className="w-full mt-8 py-3 px-4 rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold hover:opacity-90 transition flex items-center justify-center gap-2 disabled:opacity-50 shadow-lg"
              >
                {loading ? (
                  <>
                    <Loader2 size={20} className="animate-spin" />
                    Creating Account...
                  </>
                ) : (
                  <>
                    Create Account
                    <ArrowRight size={20} />
                  </>
                )}
              </button>
            </form>

            {/* Divider */}
            <div className={`my-6 border-t ${theme === 'dark' ? 'border-gray-700' : 'border-gray-200'}`} />

            {/* Sign In Link */}
            <p className={`text-center text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              Already have an account?{' '}
              <a href="/auth/login" className="text-blue-600 hover:text-blue-700 font-semibold transition">
                Sign in here
              </a>
            </p>

            {/* Terms */}
            <p className={`text-center text-xs mt-6 ${theme === 'dark' ? 'text-gray-500' : 'text-gray-500'}`}>
              By creating an account, you agree to our{' '}
              <a href="#" className="text-blue-600 hover:underline">
                Terms of Service
              </a>
            </p>
          </div>

          {/* Demo Banner */}
          <div className={`mt-6 text-center p-4 rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-blue-50 border border-blue-200'}`}>
            <p className={`text-xs ${theme === 'dark' ? 'text-gray-300' : 'text-blue-800'}`}>
              🎯 <span className="font-semibold">Test Drive:</span> Use any email/password to explore Nerra
            </p>
          </div>
        </div>
      </div>
    </div>
  )
}
