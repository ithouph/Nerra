import '@/styles/globals.css'
import type { AppProps } from 'next/app'
import { useAppStore } from '@/hooks/useAppStore'
import { useEffect, useState } from 'react'

function App({ Component, pageProps }: AppProps) {
  const theme = useAppStore((state) => state.theme)
  const [isMounted, setIsMounted] = useState(false)

  useEffect(() => {
    setIsMounted(true)
    const root = document.documentElement
    if (theme === 'dark') {
      root.classList.add('dark')
    } else {
      root.classList.remove('dark')
    }
  }, [theme])

  if (!isMounted) {
    return null
  }

  return <Component {...pageProps} />
}

export default App
