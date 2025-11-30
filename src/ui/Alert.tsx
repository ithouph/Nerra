'use client'

import { useAppStore } from '@/hooks/useAppStore'
import { AlertCircle, CheckCircle, InfoIcon, AlertTriangle, X } from 'lucide-react'

interface AlertProps {
  type?: 'success' | 'error' | 'warning' | 'info'
  title: string
  message: string
  onClose?: () => void
}

export function Alert({ type = 'info', title, message, onClose }: AlertProps) {
  const { theme } = useAppStore()

  const iconMap = {
    success: CheckCircle,
    error: AlertCircle,
    warning: AlertTriangle,
    info: InfoIcon,
  }

  const colorMap = {
    success: {
      bg: theme === 'dark' ? 'bg-green-900' : 'bg-green-50',
      border: 'border-green-500',
      text: 'text-green-800 dark:text-green-200',
      icon: 'text-green-600 dark:text-green-400',
    },
    error: {
      bg: theme === 'dark' ? 'bg-red-900' : 'bg-red-50',
      border: 'border-red-500',
      text: 'text-red-800 dark:text-red-200',
      icon: 'text-red-600 dark:text-red-400',
    },
    warning: {
      bg: theme === 'dark' ? 'bg-yellow-900' : 'bg-yellow-50',
      border: 'border-yellow-500',
      text: 'text-yellow-800 dark:text-yellow-200',
      icon: 'text-yellow-600 dark:text-yellow-400',
    },
    info: {
      bg: theme === 'dark' ? 'bg-blue-900' : 'bg-blue-50',
      border: 'border-blue-500',
      text: 'text-blue-800 dark:text-blue-200',
      icon: 'text-blue-600 dark:text-blue-400',
    },
  }

  const Icon = iconMap[type]
  const colors = colorMap[type]

  return (
    <div className={`rounded-lg border-l-4 p-4 ${colors.bg} ${colors.border} flex items-start gap-4`}>
      <Icon size={24} className={colors.icon} />
      <div className="flex-1">
        <h3 className={`font-bold ${colors.text}`}>{title}</h3>
        <p className={`text-sm ${colors.text}`}>{message}</p>
      </div>
      {onClose && (
        <button onClick={onClose} className={`p-1 rounded hover:bg-black hover:bg-opacity-10 ${colors.text}`}>
          <X size={20} />
        </button>
      )}
    </div>
  )
}
