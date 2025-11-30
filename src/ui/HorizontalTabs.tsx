'use client'

import { motion } from 'framer-motion'

interface Tab {
  id: string
  label: string
  count?: number
}

interface HorizontalTabsProps {
  tabs: Tab[]
  activeTab: string
  onTabChange: (tabId: string) => void
  theme: string
}

export function HorizontalTabs({ tabs, activeTab, onTabChange, theme }: HorizontalTabsProps) {
  return (
    <motion.div
      initial={{ opacity: 0, y: -10 }}
      animate={{ opacity: 1, y: 0 }}
      className="flex gap-2 overflow-x-auto pb-2 mb-6 border-b border-gray-300 dark:border-gray-700"
    >
      {tabs.map((tab) => (
        <motion.button
          key={tab.id}
          whileHover={{ scale: 1.05 }}
          whileTap={{ scale: 0.95 }}
          onClick={() => onTabChange(tab.id)}
          className={`flex items-center gap-2 px-6 py-3 rounded-xl font-semibold transition whitespace-nowrap ${
            activeTab === tab.id
              ? 'bg-blue-600 text-white shadow-lg'
              : theme === 'dark'
                ? 'bg-gray-700 text-gray-300 hover:bg-gray-600'
                : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
          }`}
        >
          <span>{tab.label}</span>
          {tab.count !== undefined && (
            <span className={`px-2 py-1 rounded-full text-xs font-bold ${
              activeTab === tab.id
                ? 'bg-blue-400'
                : theme === 'dark'
                  ? 'bg-gray-600'
                  : 'bg-gray-300'
            }`}>
              {tab.count}
            </span>
          )}
        </motion.button>
      ))}
    </motion.div>
  )
}
