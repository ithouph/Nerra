import { useEffect } from 'react'
import { useAppStore } from '@/hooks/useAppStore'
import { DashboardContainer } from '@/ui/DashboardContainer'
import { Settings, Moon, Sun, Smartphone } from 'lucide-react'
import { motion } from 'framer-motion'

export default function SettingsPage() {
  const { theme, themeMode, setThemeMode, setTheme } = useAppStore()

  // Initialize theme mode from localStorage on mount
  useEffect(() => {
    const savedMode = localStorage.getItem('theme-mode') as 'auto' | 'light' | 'dark' | null
    if (savedMode) {
      setThemeMode(savedMode)
    } else {
      // Default to auto
      setThemeMode('auto')
    }

    // Listen for system theme changes
    const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)')
    const handleChange = (e: MediaQueryListEvent) => {
      if (themeMode === 'auto') {
        setTheme(e.matches ? 'dark' : 'light')
      }
    }
    mediaQuery.addEventListener('change', handleChange)

    return () => mediaQuery.removeEventListener('change', handleChange)
  }, [themeMode, setThemeMode, setTheme])

  const handleModeChange = (mode: 'auto' | 'light' | 'dark') => {
    setThemeMode(mode)
    localStorage.setItem('theme-mode', mode)
  }

  const themeOptions = [
    { id: 'auto', label: 'Auto', icon: Smartphone, description: 'Follow system preference' },
    { id: 'light', label: 'Light', icon: Sun, description: 'Always light mode' },
    { id: 'dark', label: 'Dark', icon: Moon, description: 'Always dark mode' },
  ] as const

  return (
    <DashboardContainer>
      <div>
        <h1 className="text-4xl font-bold mb-8">⚙️ Settings</h1>

        {/* Theme Settings */}
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-8 mb-8`}
        >
          <h2 className="text-2xl font-bold mb-2 flex items-center gap-2">
            <Settings size={24} className="text-blue-600" /> Display Settings
          </h2>
          <p className={`text-sm mb-6 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
            Choose how Nerra appears on your screen
          </p>

          <div className="space-y-6">
            {/* Current System Theme Info */}
            <div className={`p-4 rounded-lg ${theme === 'dark' ? 'bg-gray-700' : 'bg-blue-50'} border-2 ${theme === 'dark' ? 'border-gray-600' : 'border-blue-200'}`}>
              <p className={`text-sm ${theme === 'dark' ? 'text-blue-300' : 'text-blue-800'}`}>
                💡 <span className="font-semibold">System Preference:</span> Your device is currently set to <span className="font-bold">{window.matchMedia('(prefers-color-scheme: dark)').matches ? 'Dark' : 'Light'} mode</span>
              </p>
            </div>

            {/* Theme Mode Selection */}
            <div>
              <label className={`block text-sm font-semibold mb-4 ${theme === 'dark' ? 'text-gray-300' : 'text-gray-700'}`}>
                Theme Mode
              </label>
              <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                {themeOptions.map((option, idx) => {
                  const isSelected = themeMode === option.id
                  const IconComponent = option.icon

                  return (
                    <motion.button
                      key={option.id}
                      initial={{ opacity: 0, y: 10 }}
                      animate={{ opacity: 1, y: 0 }}
                      transition={{ delay: idx * 0.1 }}
                      whileHover={{ scale: 1.02 }}
                      whileTap={{ scale: 0.98 }}
                      onClick={() => handleModeChange(option.id)}
                      className={`p-4 rounded-xl border-2 transition flex flex-col items-center gap-3 cursor-pointer ${
                        isSelected
                          ? theme === 'dark'
                            ? 'border-blue-500 bg-blue-500/20'
                            : 'border-blue-600 bg-blue-50'
                          : theme === 'dark'
                            ? 'border-gray-600 bg-gray-700 hover:border-gray-500'
                            : 'border-gray-300 bg-gray-100 hover:border-gray-400'
                      }`}
                    >
                      <IconComponent
                        size={32}
                        className={`transition ${
                          isSelected
                            ? 'text-blue-600'
                            : theme === 'dark'
                              ? 'text-gray-400'
                              : 'text-gray-600'
                        }`}
                      />
                      <div className="text-center">
                        <p className={`font-semibold ${isSelected ? 'text-blue-600' : theme === 'dark' ? 'text-white' : 'text-gray-900'}`}>
                          {option.label}
                        </p>
                        <p className={`text-xs ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
                          {option.description}
                        </p>
                      </div>
                      {isSelected && (
                        <motion.div
                          initial={{ scale: 0 }}
                          animate={{ scale: 1 }}
                          className="absolute top-2 right-2 w-3 h-3 rounded-full bg-blue-600"
                        />
                      )}
                    </motion.button>
                  )
                })}
              </div>
            </div>

            {/* Current Theme Preview */}
            <div className={`p-4 rounded-lg ${theme === 'dark' ? 'bg-gray-700' : 'bg-gray-100'} border-2 ${theme === 'dark' ? 'border-gray-600' : 'border-gray-300'}`}>
              <p className={`text-sm font-medium ${theme === 'dark' ? 'text-gray-300' : 'text-gray-700'}`}>
                ✨ Active Theme: <span className="font-bold text-blue-600">{theme === 'dark' ? '🌙 Dark' : '☀️ Light'}</span>
                {themeMode === 'auto' && (
                  <span className={`ml-2 text-xs ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>(Auto Mode)</span>
                )}
              </p>
            </div>
          </div>
        </motion.div>

        {/* About */}
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ delay: 0.1 }}
          className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6 mb-8`}
        >
          <h2 className="text-2xl font-bold mb-4">ℹ️ About Nerra</h2>
          <div className={`space-y-2 ${theme === 'dark' ? 'text-gray-300' : 'text-gray-700'}`}>
            <p>
              <strong>Version:</strong> 1.0.0
            </p>
            <p>
              <strong>Built with:</strong> Next.js, React, TypeScript, Tailwind CSS
            </p>
            <p>
              <strong>Backend:</strong> Supabase (PostgreSQL)
            </p>
            <p>
              <strong>Desktop:</strong> Electron
            </p>
            <p className={`pt-4 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              A modern store management system with offline-first local storage and cloud sync
            </p>
          </div>
        </motion.div>

        {/* Help */}
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ delay: 0.2 }}
          className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}
        >
          <h2 className="text-2xl font-bold mb-4">📚 Need Help?</h2>
          <ul className={`space-y-2 ${theme === 'dark' ? 'text-gray-300' : 'text-gray-700'}`}>
            <li>
              📖 Check the <strong>INSTALLATION.md</strong> for setup guide
            </li>
            <li>
              🔗 Read <strong>SUPABASE_SETUP.md</strong> for database configuration
            </li>
            <li>
              💡 See <strong>README.md</strong> for project overview
            </li>
          </ul>
        </motion.div>
      </div>
    </DashboardContainer>
  )
}
