import { useAppStore } from '@/hooks/useAppStore'
import { DashboardContainer } from '@/ui/DashboardContainer'
import { Settings, Moon, Sun } from 'lucide-react'

export default function SettingsPage() {
  const { theme, toggleTheme } = useAppStore()

  return (
    <DashboardContainer>
      <div>
        <h1 className="text-4xl font-bold mb-8">Settings</h1>

        {/* Theme Settings */}
        <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6 mb-8`}>
          <h2 className="text-2xl font-bold mb-4 flex items-center gap-2">
            <Settings size={24} /> Display Settings
          </h2>

          <div className="space-y-6">
            <div>
              <label className={`block text-sm font-medium mb-3 ${theme === 'dark' ? 'text-gray-300' : 'text-gray-700'}`}>
                Theme
              </label>
              <div className="flex gap-4">
                <button
                  onClick={toggleTheme}
                  className={`flex items-center gap-2 px-4 py-2 rounded-lg font-medium transition ${
                    theme === 'light'
                      ? 'bg-blue-600 text-white'
                      : 'bg-gray-700 hover:bg-gray-600 text-gray-300'
                  }`}
                >
                  <Sun size={20} />
                  Light Mode
                </button>
                <button
                  onClick={toggleTheme}
                  className={`flex items-center gap-2 px-4 py-2 rounded-lg font-medium transition ${
                    theme === 'dark'
                      ? 'bg-blue-600 text-white'
                      : 'bg-gray-200 hover:bg-gray-300 text-gray-900'
                  }`}
                >
                  <Moon size={20} />
                  Dark Mode
                </button>
              </div>
            </div>
          </div>
        </div>

        {/* About */}
        <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6`}>
          <h2 className="text-2xl font-bold mb-4">About MS Shop</h2>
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
        </div>

        {/* Help */}
        <div className={`rounded-xl ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'} shadow-md p-6 mt-8`}>
          <h2 className="text-2xl font-bold mb-4">Need Help?</h2>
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
        </div>
      </div>
    </DashboardContainer>
  )
}
