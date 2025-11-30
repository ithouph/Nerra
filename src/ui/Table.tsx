'use client'

import { useAppStore } from '@/hooks/useAppStore'

interface TableColumn {
  key: string
  label: string
  render?: (value: any) => React.ReactNode
}

interface TableProps {
  columns: TableColumn[]
  data: any[]
  emptyMessage?: string
}

export function Table({ columns, data, emptyMessage = 'No data available' }: TableProps) {
  const { theme } = useAppStore()

  return (
    <div className="overflow-x-auto">
      <table className="w-full">
        <thead>
          <tr className={`border-b ${theme === 'dark' ? 'border-gray-700' : 'border-gray-300'}`}>
            {columns.map((col) => (
              <th key={col.key} className="text-left py-3 px-4 font-semibold">
                {col.label}
              </th>
            ))}
          </tr>
        </thead>
        <tbody>
          {data.length === 0 ? (
            <tr>
              <td colSpan={columns.length} className="py-8 text-center text-gray-500">
                {emptyMessage}
              </td>
            </tr>
          ) : (
            data.map((row, idx) => (
              <tr
                key={idx}
                className={`border-t ${
                  theme === 'dark' ? 'border-gray-700 hover:bg-gray-700' : 'border-gray-300 hover:bg-gray-50'
                }`}
              >
                {columns.map((col) => (
                  <td key={col.key} className="py-3 px-4">
                    {col.render ? col.render(row[col.key]) : row[col.key]}
                  </td>
                ))}
              </tr>
            ))
          )}
        </tbody>
      </table>
    </div>
  )
}

interface BadgeProps {
  label: string
  color?: 'blue' | 'green' | 'red' | 'yellow' | 'purple'
}

export function Badge({ label, color = 'blue' }: BadgeProps) {
  const colorMap: Record<string, string> = {
    blue: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
    green: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
    red: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
    yellow: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
    purple: 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
  }

  return <span className={`px-3 py-1 rounded-full text-xs font-semibold ${colorMap[color]}`}>{label}</span>
}
