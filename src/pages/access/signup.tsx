import { useState } from 'react'
import { Chrome, Loader2 } from 'lucide-react'
import { useAppStore } from '@/hooks/useAppStore'
import { signInWithGoogle } from '@/services/auth-service'

export default function SignupPage() {
  const { theme } = useAppStore()
  const [loading, setLoading] = useState(false)

  const handleGoogleSignUp = async () => {
    setLoading(true)
    const result = await signInWithGoogle()
    if (result?.error) {
      alert('Sign up failed: ' + result.error.message)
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

            {/* Google Sign Up */}
            <button
              onClick={handleGoogleSignUp}
              disabled={loading}
              className="w-full py-4 px-4 rounded-xl font-semibold transition flex items-center justify-center gap-2 disabled:opacity-50 bg-gradient-to-r from-blue-600 to-purple-600 text-white hover:opacity-90 shadow-lg"
            >
              {loading ? (
                <>
                  <Loader2 size={20} className="animate-spin" />
                  Creating Account...
                </>
              ) : (
                <>
                  <Chrome size={20} />
                  Sign Up with Google
                </>
              )}
            </button>

            {/* Sign In Link */}
            <p className={`text-center text-sm mt-6 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              Already have an account?{' '}
              <a href="/auth/login" className="text-blue-600 hover:text-blue-700 font-semibold transition">
                Sign in here
              </a>
            </p>
          </div>
        </div>
      </div>
    </div>
  )
}
