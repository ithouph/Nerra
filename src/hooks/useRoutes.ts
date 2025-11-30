import { useRouter } from 'next/router'
import { routes } from '@/config/routes'

export function useRoutes() {
  const router = useRouter()

  return {
    // Navigate functions
    goHome: () => router.push(routes.home),
    goAuth: () => router.push(routes.auth),
    goDashboard: () => router.push(routes.dashboard),
    goProducts: () => router.push(routes.inventory.products),
    goClients: () => router.push(routes.inventory.clients),
    goSales: () => router.push(routes.sales.index),
    goInvoices: () => router.push(routes.sales.invoices),
    goDebts: () => router.push(routes.finance.debts),
    goStatistics: () => router.push(routes.finance.statistics),
    goSettings: () => router.push(routes.admin.settings),
    
    // Routes object
    routes,
  }
}
