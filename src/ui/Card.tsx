'use client'

import { useAppStore } from '@/hooks/useAppStore'

interface CardProps {
  children: React.ReactNode
  className?: string
  onClick?: () => void
  hover?: boolean
}

export function Card({ children, className = '', onClick, hover = false }: CardProps) {
  const { theme } = useAppStore()

  return (
    <div
      onClick={onClick}
      className={`rounded-xl shadow-md p-6 ${
        theme === 'dark' ? 'bg-gray-800' : 'bg-white'
      } ${hover ? 'hover:shadow-lg transition cursor-pointer' : ''} ${className}`}
    >
      {children}
    </div>
  )
}

export function StatCard({
  icon: Icon,
  title,
  value,
  color,
}: {
  icon: React.ComponentType<any>
  title: string
  value: string | number
  color: 'blue' | 'purple' | 'green' | 'red' | 'orange'
}) {
  const { theme } = useAppStore()

  const colorMap: Record<string, string> = {
    blue: theme === 'dark' ? 'bg-blue-900' : 'bg-blue-50',
    purple: theme === 'dark' ? 'bg-purple-900' : 'bg-purple-50',
    green: theme === 'dark' ? 'bg-green-900' : 'bg-green-50',
    red: theme === 'dark' ? 'bg-red-900' : 'bg-red-50',
    orange: theme === 'dark' ? 'bg-orange-900' : 'bg-orange-50',
  }

  const textColorMap: Record<string, string> = {
    blue: 'text-blue-600 dark:text-blue-300',
    purple: 'text-purple-600 dark:text-purple-300',
    green: 'text-green-600 dark:text-green-300',
    red: 'text-red-600 dark:text-red-300',
    orange: 'text-orange-600 dark:text-orange-300',
  }

  return (
    <Card>
      <div className={`w-12 h-12 rounded-lg flex items-center justify-center mb-4 ${colorMap[color]}`}>
        <Icon size={24} className={textColorMap[color]} />
      </div>
      <p className={`text-sm font-medium mb-1 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
        {title}
      </p>
      <p className="text-3xl font-bold">{value}</p>
    </Card>
  )
}
