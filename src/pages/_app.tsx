import '@/styles/globals.css'
import type { AppProps } from 'next/app'
import { useAppStore } from '@/hooks/useAppStore'
import { useEffect } from 'react'

function App({ Component, pageProps }: AppProps) {
  const theme = useAppStore((state) => state.theme)

  useEffect(() => {
    const root = document.documentElement
    if (theme === 'dark') {
      root.classList.add('dark')
    } else {
      root.classList.remove('dark')
    }
  }, [theme])

  return <Component {...pageProps} />
}

export default App
