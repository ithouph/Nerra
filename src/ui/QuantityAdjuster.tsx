'use client'

import { Plus, Minus } from 'lucide-react'
import { motion } from 'framer-motion'

interface QuantityAdjusterProps {
  value: number
  onChange: (value: number) => void
  min?: number
  max?: number
  size?: 'sm' | 'md' | 'lg'
  variant?: 'compact' | 'expanded'
  label?: string
  color?: 'default' | 'blue' | 'green' | 'pink'
}

export function QuantityAdjuster({
  value,
  onChange,
  min = 0,
  max = 999,
  size = 'md',
  variant = 'compact',
  label,
  color = 'default',
}: QuantityAdjusterProps) {
  const handleDecrement = () => {
    if (value > min) onChange(value - 1)
  }

  const handleIncrement = () => {
    if (value < max) onChange(value + 1)
  }

  const buttonSize = size === 'sm' ? 'h-8 w-8' : size === 'lg' ? 'h-12 w-12' : 'h-10 w-10'
  const iconSize = size === 'sm' ? 16 : size === 'lg' ? 24 : 20
  const inputSize = size === 'sm' ? 'text-lg' : size === 'lg' ? 'text-3xl' : 'text-2xl'
  const fontSize = size === 'sm' ? 'text-xs' : size === 'lg' ? 'text-lg' : 'text-sm'

  const getColorStyles = (type: 'decrease' | 'number' | 'increase') => {
    const baseStyles = {
      decrease: 'bg-red-50 text-red-600 hover:bg-red-100',
      number: 'bg-white border-2 border-gray-300 text-gray-900',
      increase: 'bg-green-50 text-green-600 hover:bg-green-100',
    }

    if (color === 'blue') {
      return {
        decrease: 'bg-blue-50 text-blue-600 hover:bg-blue-100',
        number: 'bg-blue-50 border-2 border-blue-300 text-blue-900',
        increase: 'bg-blue-50 text-blue-600 hover:bg-blue-100',
      }[type]
    }

    if (color === 'green') {
      return {
        decrease: 'bg-green-50 text-green-600 hover:bg-green-100',
        number: 'bg-green-50 border-2 border-green-300 text-green-900',
        increase: 'bg-green-50 text-green-600 hover:bg-green-100',
      }[type]
    }

    if (color === 'pink') {
      return {
        decrease: 'bg-pink-50 text-pink-600 hover:bg-pink-100',
        number: 'bg-pink-50 border-2 border-pink-300 text-pink-900',
        increase: 'bg-pink-50 text-pink-600 hover:bg-pink-100',
      }[type]
    }

    return baseStyles[type]
  }

  if (variant === 'expanded') {
    return (
      <motion.div
        initial={{ opacity: 0, scale: 0.95 }}
        animate={{ opacity: 1, scale: 1 }}
        className="flex flex-col items-center gap-2"
      >
        {label && <p className={`font-semibold ${fontSize}`}>{label}</p>}
        <div className="flex items-center gap-2">
          <motion.button
            whileHover={{ scale: 1.05 }}
            whileTap={{ scale: 0.95 }}
            onClick={handleDecrement}
            disabled={value === min}
            className={`${buttonSize} rounded-lg font-bold transition ${getColorStyles('decrease')} disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center`}
          >
            <Minus size={iconSize} />
          </motion.button>

          <input
            type="text"
            value={String(value).padStart(2, '0')}
            onChange={(e) => {
              const num = parseInt(e.target.value) || 0
              if (num >= min && num <= max) onChange(num)
            }}
            className={`w-20 text-center rounded-lg border-2 border-gray-300 font-bold transition focus:outline-none focus:ring-2 focus:ring-blue-500 ${inputSize}`}
          />

          <motion.button
            whileHover={{ scale: 1.05 }}
            whileTap={{ scale: 0.95 }}
            onClick={handleIncrement}
            disabled={value === max}
            className={`${buttonSize} rounded-lg font-bold transition ${getColorStyles('increase')} disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center`}
          >
            <Plus size={iconSize} />
          </motion.button>
        </div>
      </motion.div>
    )
  }

  // Compact variant
  return (
    <motion.div
      initial={{ opacity: 0, scale: 0.95 }}
      animate={{ opacity: 1, scale: 1 }}
      className="flex items-center gap-1"
    >
      <motion.button
        whileHover={{ scale: 1.05 }}
        whileTap={{ scale: 0.95 }}
        onClick={handleDecrement}
        disabled={value === min}
        className={`${buttonSize} rounded-lg font-bold transition ${getColorStyles('decrease')} disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center text-xs md:text-sm`}
      >
        <Minus size={iconSize} />
      </motion.button>

      <div className={`${buttonSize} rounded-lg flex items-center justify-center font-bold ${getColorStyles('number')} text-center`}>
        <span className={inputSize}>{String(value).padStart(2, '0')}</span>
      </div>

      <motion.button
        whileHover={{ scale: 1.05 }}
        whileTap={{ scale: 0.95 }}
        onClick={handleIncrement}
        disabled={value === max}
        className={`${buttonSize} rounded-lg font-bold transition ${getColorStyles('increase')} disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center text-xs md:text-sm`}
      >
        <Plus size={iconSize} />
      </motion.button>
    </motion.div>
  )
}
