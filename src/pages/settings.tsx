import { useEffect, useState } from 'react'
import { useRouter } from 'next/router'
import { useAppStore } from '@/hooks/useAppStore'
import { DashboardContainer } from '@/ui/DashboardContainer'
import { Settings, Moon, Sun, Smartphone, LogOut, Zap, Lock, Bell } from 'lucide-react'
import { motion } from 'framer-motion'

export default function SettingsPage() {
  const router = useRouter()
  const { theme, themeMode, setThemeMode, setTheme } = useAppStore()
  const [activeTab, setActiveTab] = useState('display')

  useEffect(() => {
    const token = localStorage.getItem('auth-token')
    if (!token) {
      router.push('/access/login')
      return
    }

    const savedMode = localStorage.getItem('theme-mode') as 'auto' | 'light' | 'dark' | null
    if (savedMode) {
      setThemeMode(savedMode)
    } else {
      setThemeMode('auto')
    }

    const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)')
    const handleChange = (e: MediaQueryListEvent) => {
      if (themeMode === 'auto') {
        setTheme(e.matches ? 'dark' : 'light')
      }
    }
    mediaQuery.addEventListener('change', handleChange)

    return () => mediaQuery.removeEventListener('change', handleChange)
  }, [themeMode, setThemeMode, setTheme, router])

  const handleModeChange = (mode: 'auto' | 'light' | 'dark') => {
    setThemeMode(mode)
    localStorage.setItem('theme-mode', mode)
  }

  const handleLogout = () => {
    localStorage.clear()
    router.push('/access/login')
  }

  const themeOptions = [
    { id: 'auto', label: 'Auto', icon: Smartphone, description: 'Follow system' },
    { id: 'light', label: 'Light', icon: Sun, description: 'Light mode' },
    { id: 'dark', label: 'Dark', icon: Moon, description: 'Dark mode' },
  ] as const

  const tabs = [
    { id: 'display', label: '🎨 Display', icon: Sun },
    { id: 'security', label: '🔒 Security', icon: Lock },
    { id: 'notifications', label: '🔔 Notifications', icon: Bell },
  ]

  return (
    <DashboardContainer>
      <div className="max-w-5xl mx-auto">
        <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} className="mb-8">
          <h1 className="text-4xl font-black mb-2">⚙️ Settings</h1>
          <p className={`text-lg font-light ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Manage your preferences</p>
        </motion.div>

        {/* Tabs */}
        <div className={`rounded-2xl backdrop-blur-xl p-6 border mb-8 flex gap-2 flex-wrap ${theme === 'dark' ? 'bg-gray-800/50 border-gray-700/50' : 'bg-white/50 border-gray-200/50'}`}>
          {tabs.map((tab) => (
            <motion.button key={tab.id} whileHover={{ scale: 1.05 }} whileTap={{ scale: 0.95 }} onClick={() => setActiveTab(tab.id)} className={`px-6 py-3 rounded-xl font-semibold transition ${activeTab === tab.id ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : theme === 'dark' ? 'bg-gray-700/50 text-gray-300 hover:bg-gray-700' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'}`}>
              {tab.label}
            </motion.button>
          ))}
        </div>

        {/* Display Settings */}
        {activeTab === 'display' && (
          <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} className="space-y-6">
            <div className={`rounded-2xl backdrop-blur-xl p-8 border ${theme === 'dark' ? 'bg-gray-800/50 border-gray-700/50' : 'bg-white/50 border-gray-200/50'}`}>
              <h2 className="text-2xl font-bold mb-6">Theme Mode</h2>
              <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                {themeOptions.map((option, idx) => {
                  const isSelected = themeMode === option.id
                  const IconComponent = option.icon
                  return (
                    <motion.button key={option.id} initial={{ opacity: 0, y: 10 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: idx * 0.1 }} whileHover={{ scale: 1.02 }} whileTap={{ scale: 0.98 }} onClick={() => handleModeChange(option.id)} className={`p-6 rounded-2xl border-2 transition flex flex-col items-center gap-3 cursor-pointer ${isSelected ? 'border-blue-600 bg-gradient-to-br from-blue-600/20 to-purple-600/20' : theme === 'dark' ? 'border-gray-600 bg-gray-700/30 hover:border-gray-500' : 'border-gray-300 bg-gray-100/50 hover:border-gray-400'}`}>
                      <IconComponent size={32} className={isSelected ? 'text-blue-600' : theme === 'dark' ? 'text-gray-400' : 'text-gray-600'} />
                      <div className="text-center">
                        <p className={`font-bold ${isSelected ? 'text-blue-600' : theme === 'dark' ? 'text-white' : 'text-gray-900'}`}>{option.label}</p>
                        <p className={`text-xs ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>{option.description}</p>
                      </div>
                    </motion.button>
                  )
                })}
              </div>
            </div>
          </motion.div>
        )}

        {/* Security Settings */}
        {activeTab === 'security' && (
          <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} className="space-y-6">
            <div className={`rounded-2xl backdrop-blur-xl p-8 border ${theme === 'dark' ? 'bg-gray-800/50 border-gray-700/50' : 'bg-white/50 border-gray-200/50'}`}>
              <h2 className="text-2xl font-bold mb-6">Security & Privacy</h2>
              <div className="space-y-4">
                <div className="flex justify-between items-center p-4 rounded-xl border border-gray-200 dark:border-gray-700">
                  <div>
                    <p className="font-semibold">Two-Factor Authentication</p>
                    <p className={`text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Extra layer of security</p>
                  </div>
                  <input type="checkbox" defaultChecked className="w-5 h-5" />
                </div>
                <div className="flex justify-between items-center p-4 rounded-xl border border-gray-200 dark:border-gray-700">
                  <div>
                    <p className="font-semibold">Security Alerts</p>
                    <p className={`text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Get notified of suspicious activity</p>
                  </div>
                  <input type="checkbox" defaultChecked className="w-5 h-5" />
                </div>
                <button className="w-full mt-4 py-3 px-4 rounded-xl border-2 border-blue-600 text-blue-600 font-bold hover:bg-blue-50 dark:hover:bg-blue-900/20 transition">
                  Change Password
                </button>
              </div>
            </div>
          </motion.div>
        )}

        {/* Notifications Settings */}
        {activeTab === 'notifications' && (
          <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} className="space-y-6">
            <div className={`rounded-2xl backdrop-blur-xl p-8 border ${theme === 'dark' ? 'bg-gray-800/50 border-gray-700/50' : 'bg-white/50 border-gray-200/50'}`}>
              <h2 className="text-2xl font-bold mb-6">Notifications</h2>
              <div className="space-y-4">
                <div className="flex justify-between items-center p-4 rounded-xl border border-gray-200 dark:border-gray-700">
                  <div>
                    <p className="font-semibold">Sales Alerts</p>
                    <p className={`text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Notify on new sales</p>
                  </div>
                  <input type="checkbox" defaultChecked className="w-5 h-5" />
                </div>
                <div className="flex justify-between items-center p-4 rounded-xl border border-gray-200 dark:border-gray-700">
                  <div>
                    <p className="font-semibold">Invoice Reminders</p>
                    <p className={`text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>Remind about pending invoices</p>
                  </div>
                  <input type="checkbox" defaultChecked className="w-5 h-5" />
                </div>
              </div>
            </div>
          </motion.div>
        )}

        {/* Logout */}
        <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 0.2 }} className="mt-8">
          <button onClick={handleLogout} className={`w-full py-4 px-6 rounded-2xl font-bold transition border-2 ${theme === 'dark' ? 'bg-red-900/20 border-red-700/50 text-red-400 hover:bg-red-900/30' : 'bg-red-50 border-red-300 text-red-600 hover:bg-red-100'}`}>
            <LogOut className="inline mr-2" size={20} />
            Sign Out
          </button>
        </motion.div>
      </div>
    </DashboardContainer>
  )
}
