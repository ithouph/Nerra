import { useState } from 'react'
import { useRouter } from 'next/router'
import { Chrome, Loader2, ArrowRight, Sparkles } from 'lucide-react'
import { useAppStore } from '@/hooks/useAppStore'
import { signInWithGoogle } from '@/lib/auth-service'
import { motion } from 'framer-motion'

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
    <div className={`min-h-screen flex items-center justify-center ${theme === 'dark' ? 'bg-gray-900' : 'bg-white'}`}>
      {/* Animated background */}
      <div className="absolute inset-0 overflow-hidden pointer-events-none">
        <div className={`absolute top-0 right-0 w-96 h-96 rounded-full mix-blend-multiply filter blur-3xl opacity-20 ${theme === 'dark' ? 'bg-blue-500' : 'bg-blue-200'}`}></div>
        <div className={`absolute bottom-0 left-0 w-96 h-96 rounded-full mix-blend-multiply filter blur-3xl opacity-20 ${theme === 'dark' ? 'bg-purple-500' : 'bg-purple-200'}`}></div>
      </div>

      <div className="w-full max-w-7xl px-4 relative z-10">
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
          {/* Left - Hero Section */}
          <motion.div initial={{ opacity: 0, x: -20 }} animate={{ opacity: 1, x: 0 }} transition={{ duration: 0.6 }} className="hidden lg:block">
            <div className="space-y-8">
              {/* Logo + Title */}
              <div>
                <div className="flex items-center gap-3 mb-6">
                  <div className="p-3 bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl">
                    <Sparkles className="text-white" size={28} />
                  </div>
                  <h1 className="text-4xl font-black bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                    Nerra
                  </h1>
                </div>
                <h2 className={`text-5xl font-black mb-4 ${theme === 'dark' ? 'text-white' : 'text-gray-900'}`}>
                  Store Made Simple
                </h2>
                <p className={`text-lg font-light ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
                  Manage your entire store in one beautiful dashboard
                </p>
              </div>

              {/* Features Grid */}
              <div className="space-y-4">
                {[
                  { emoji: '⚡', title: 'Lightning Fast', desc: 'Offline-first with cloud sync' },
                  { emoji: '[LOCK]', title: 'Secure & Private', desc: 'Enterprise-grade encryption' },
                  { emoji: '[CHART]', title: 'Smart Analytics', desc: 'Real-time insights' },
                ].map((feature, i) => (
                  <motion.div key={i} initial={{ opacity: 0, x: -10 }} animate={{ opacity: 1, x: 0 }} transition={{ delay: 0.2 + i * 0.1 }} className={`flex gap-4 p-4 rounded-xl ${theme === 'dark' ? 'bg-gray-800/50' : 'bg-gray-50/50'} backdrop-blur-sm border ${theme === 'dark' ? 'border-gray-700' : 'border-gray-200'}`}>
                    <span className="text-2xl">{feature.emoji}</span>
                    <div>
                      <p className={`font-semibold ${theme === 'dark' ? 'text-white' : 'text-gray-900'}`}>{feature.title}</p>
                      <p className={`text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>{feature.desc}</p>
                    </div>
                  </motion.div>
                ))}
              </div>

              {/* Stats */}
              <div className="grid grid-cols-3 gap-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                {[
                  { value: '10K+', label: 'Users' },
                  { value: '99.9%', label: 'Uptime' },
                  { value: '24/7', label: 'Support' },
                ].map((stat, i) => (
                  <div key={i}>
                    <p className="text-2xl font-black bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">{stat.value}</p>
                    <p className={`text-xs font-medium ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>{stat.label}</p>
                  </div>
                ))}
              </div>
            </div>
          </motion.div>

          {/* Right - Sign In Card */}
          <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.6 }}>
            <div className={`rounded-3xl backdrop-blur-xl p-8 lg:p-10 border ${theme === 'dark' ? 'bg-gray-800/50 border-gray-700/50' : 'bg-white/80 border-gray-200/50'} shadow-2xl`}>
              {/* Mobile Logo */}
              <div className="text-center mb-8 lg:hidden">
                <div className="flex items-center justify-center gap-2 mb-4">
                  <div className="p-2 bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl">
                    <Sparkles className="text-white" size={24} />
                  </div>
                  <h1 className="text-3xl font-black bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                    Nerra
                  </h1>
                </div>
                <p className={`text-sm font-light ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
                  Store Made Simple
                </p>
              </div>

              {/* Heading - Desktop */}
              <div className="mb-8 hidden lg:block">
                <h2 className={`text-3xl font-black mb-2 ${theme === 'dark' ? 'text-white' : 'text-gray-900'}`}>
                  Welcome Back
                </h2>
                <p className={`text-sm font-light ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
                  Sign in to your store
                </p>
              </div>

              {/* Google Button */}
              <motion.button
                whileHover={{ scale: 1.02 }}
                whileTap={{ scale: 0.98 }}
                onClick={handleGoogleSignIn}
                disabled={loading}
                className="w-full py-4 px-4 rounded-2xl font-bold transition flex items-center justify-center gap-3 disabled:opacity-50 bg-gradient-to-r from-blue-600 to-purple-600 text-white hover:shadow-xl hover:shadow-blue-500/30"
              >
                {loading ? (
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

              {/* Terms */}
              <p className={`text-center text-xs font-light mt-6 ${theme === 'dark' ? 'text-gray-500' : 'text-gray-500'}`}>
                By signing in, you agree to our{' '}
                <a href="#" className="font-semibold text-blue-600 hover:text-blue-700 transition">
                  Terms of Service
                </a>
              </p>

              {/* Sign Up Link */}
              <p className={`text-center mt-6 text-sm font-light ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
                Don't have an account?{' '}
                <a href="/access/signup" className="font-semibold text-blue-600 hover:text-blue-700 transition">
                  Create one
                </a>
              </p>
            </div>
          </motion.div>
        </div>
      </div>
    </div>
  )
}
