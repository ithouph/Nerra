import { useState, useEffect } from 'react'
import { useRouter } from 'next/router'
import { Sparkles, ArrowRight, CheckCircle, BarChart3, Lock, Cloud } from 'lucide-react'
import { ThemeSwitch } from '@/ui/ThemeSwitch'
import { useAppStore } from '@/hooks/useAppStore'
import Link from 'next/link'
import { motion } from 'framer-motion'

export default function Home() {
  const router = useRouter()
  const { theme } = useAppStore()
  const [currentSlide, setCurrentSlide] = useState(0)
  const [hasSeenIntro, setHasSeenIntro] = useState(true)

  useEffect(() => {
    const token = localStorage.getItem('auth-token')
    if (token) {
      router.push('/dashboard')
    } else {
      router.push('/access/login')
    }
  }, [router])

  const slides = [
    {
      icon: Sparkles,
      title: 'Welcome to Nerra',
      description: 'A modern, luxurious store management system designed for elegance and efficiency',
      color: 'blue',
    },
    {
      icon: BarChart3,
      title: 'Real-Time Insights',
      description: 'Monitor your business performance with beautiful, intuitive dashboards and analytics',
      color: 'blue',
    },
    {
      icon: Cloud,
      title: 'Cloud & Local Sync',
      description: 'Work offline with confidence. Your data syncs seamlessly when you\'re back online',
      color: 'blue',
    },
    {
      icon: Lock,
      title: 'Secure & Private',
      description: 'Enterprise-grade security with Google OAuth authentication and encrypted storage',
      color: 'blue',
    },
    {
      icon: CheckCircle,
      title: 'Ready to Start?',
      description: 'Get started now and manage your store like never before',
      color: 'blue',
    },
  ]

  const CurrentIcon = slides[currentSlide].icon

  return (
    <div className={`min-h-screen ${theme === 'dark' ? 'bg-gray-900' : 'bg-white'}`}>
      {/* Header */}
      <motion.header initial={{ opacity: 0 }} animate={{ opacity: 1 }} className={`border-b ${theme === 'dark' ? 'border-gray-800' : 'border-gray-200'}`}>
        <div className="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
          <div className="flex items-center gap-3">
            <div className="p-2 bg-blue-600 rounded-lg">
              <Sparkles className="text-white" size={24} />
            </div>
            <h1 className="text-2xl font-light text-gray-900 dark:text-white">Nerra</h1>
          </div>
          <ThemeSwitch />
        </div>
      </motion.header>

      {/* Intro Slides */}
      <main className="flex items-center justify-center min-h-[calc(100vh-80px)]">
        <div className="max-w-2xl w-full mx-auto px-6">
          {/* Slide Container */}
          <motion.div
            key={currentSlide}
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            exit={{ opacity: 0, y: -20 }}
            transition={{ duration: 0.5 }}
            className="text-center"
          >
            {/* Icon */}
            <motion.div
              initial={{ scale: 0 }}
              animate={{ scale: 1 }}
              transition={{ delay: 0.2, duration: 0.4 }}
              className="mb-8 flex justify-center"
            >
              <div className="p-6 bg-blue-50 dark:bg-blue-900/20 rounded-2xl">
                <CurrentIcon size={48} className="text-blue-600" />
              </div>
            </motion.div>

            {/* Title */}
            <motion.h2
              initial={{ opacity: 0, y: 10 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ delay: 0.3, duration: 0.4 }}
              className="text-4xl font-light mb-4 text-gray-900 dark:text-white"
            >
              {slides[currentSlide].title}
            </motion.h2>

            {/* Description */}
            <motion.p
              initial={{ opacity: 0, y: 10 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ delay: 0.4, duration: 0.4 }}
              className={`text-lg mb-12 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}
            >
              {slides[currentSlide].description}
            </motion.p>

            {/* Slide Indicators */}
            <motion.div
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              transition={{ delay: 0.5, duration: 0.4 }}
              className="flex justify-center gap-2 mb-12"
            >
              {slides.map((_, idx) => (
                <button
                  key={idx}
                  onClick={() => setCurrentSlide(idx)}
                  className={`h-2 rounded-full transition ${
                    idx === currentSlide
                      ? 'bg-blue-600 w-8'
                      : `${theme === 'dark' ? 'bg-gray-700' : 'bg-gray-300'} w-2`
                  }`}
                />
              ))}
            </motion.div>

            {/* Navigation Buttons */}
            <motion.div
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              transition={{ delay: 0.6, duration: 0.4 }}
              className="flex gap-4 justify-center"
            >
              {currentSlide > 0 && (
                <button
                  onClick={() => setCurrentSlide(currentSlide - 1)}
                  className={`px-8 py-3 rounded-lg font-medium transition ${
                    theme === 'dark'
                      ? 'bg-gray-800 hover:bg-gray-700 text-white'
                      : 'bg-gray-100 hover:bg-gray-200 text-gray-900'
                  }`}
                >
                  Back
                </button>
              )}

              {currentSlide === slides.length - 1 ? (
                <Link href="/access/login">
                  <button className="px-8 py-3 rounded-lg font-medium bg-blue-600 hover:bg-blue-700 text-white flex items-center gap-2 transition">
                    Get Started <ArrowRight size={18} />
                  </button>
                </Link>
              ) : (
                <button
                  onClick={() => setCurrentSlide(currentSlide + 1)}
                  className="px-8 py-3 rounded-lg font-medium bg-blue-600 hover:bg-blue-700 text-white flex items-center gap-2 transition"
                >
                  Next <ArrowRight size={18} />
                </button>
              )}
            </motion.div>

            {/* Skip Button */}
            {currentSlide < slides.length - 1 && (
              <motion.div
                initial={{ opacity: 0 }}
                animate={{ opacity: 1 }}
                transition={{ delay: 0.7, duration: 0.4 }}
                className="mt-6"
              >
                <Link href="/access/login">
                  <button className={`text-sm font-medium transition ${
                    theme === 'dark' ? 'text-gray-400 hover:text-gray-300' : 'text-gray-600 hover:text-gray-900'
                  }`}>
                    Skip Introduction
                  </button>
                </Link>
              </motion.div>
            )}
          </motion.div>
        </div>
      </main>
    </div>
  )
}
