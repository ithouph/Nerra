'use client'

import { useAppStore } from '@/hooks/useAppStore'

interface InputProps extends React.InputHTMLAttributes<HTMLInputElement> {
  label?: string
  error?: string
  icon?: React.ComponentType<any>
}

export function Input({ label, error, icon: Icon, className = '', ...props }: InputProps) {
  const { theme } = useAppStore()

  return (
    <div className="w-full">
      {label && (
        <label className={`block text-sm font-medium mb-2 ${theme === 'dark' ? 'text-gray-300' : 'text-gray-700'}`}>
          {label}
        </label>
      )}
      <div className="relative">
        <input
          className={`w-full px-4 py-2 rounded-lg border-2 focus:outline-none focus:border-blue-600 transition ${
            theme === 'dark'
              ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
              : 'bg-gray-50 border-gray-300 text-gray-900 placeholder-gray-500'
          } ${error ? 'border-red-500' : ''} ${Icon ? 'pl-10' : ''} ${className}`}
          {...props}
        />
        {Icon && (
          <div className="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
            <Icon size={20} />
          </div>
        )}
      </div>
      {error && <p className="text-red-500 text-sm mt-1">{error}</p>}
    </div>
  )
}
