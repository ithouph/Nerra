import { NextRequest, NextResponse } from 'next/server'

export function middleware(request: NextRequest) {
  const token = request.cookies.get('auth-token')?.value
  const { pathname } = request.nextUrl

  // Public pages that don't require authentication
  const publicPages = ['/', '/access/auth', '/access/callback', '/access/signup']
  
  // Protected pages that require authentication
  const protectedPages = ['/dashboard', '/products', '/clients', '/sales', '/invoices', '/debts', '/stock', '/statistics', '/settings']

  const isPublic = publicPages.includes(pathname)
  const isProtected = protectedPages.some(page => pathname.startsWith(page))

  // If trying to access protected page without token, redirect to auth
  if (isProtected && !token) {
    return NextResponse.redirect(new URL('/access/auth', request.url))
  }

  // If logged in and trying to access auth pages, redirect to dashboard
  if ((pathname === '/access/auth' || pathname === '/access/signup') && token) {
    return NextResponse.redirect(new URL('/dashboard', request.url))
  }

  return NextResponse.next()
}

export const config = {
  matcher: ['/((?!api|_next/static|_next/image|favicon.ico).*)'],
}
