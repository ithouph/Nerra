import { NextRequest, NextResponse } from 'next/server'
import { publicRoutes, protectedRoutes } from './config/routes'

export function middleware(request: NextRequest) {
  const token = request.cookies.get('auth-token')?.value
  const { pathname } = request.nextUrl

  const isPublic = publicRoutes.some(route => {
    if (route === '/') return pathname === '/'
    return pathname === route || pathname.startsWith(route)
  })
  
  const isProtected = protectedRoutes.some(route => {
    if (route === '/app') return pathname === '/app' || pathname.startsWith('/app/')
    return pathname === route || pathname.startsWith(route)
  })

  // If trying to access protected page without token, redirect to auth
  if (isProtected && !token) {
    return NextResponse.redirect(new URL('/auth', request.url))
  }

  // If logged in and trying to access auth pages, redirect to dashboard
  if ((pathname === '/auth' || pathname.startsWith('/auth/')) && token) {
    return NextResponse.redirect(new URL('/app', request.url))
  }

  const response = NextResponse.next()
  
  // Debug: Log the token status
  if (token) {
    response.headers.set('x-token-status', 'authenticated')
  }
  
  return response
}

export const config = {
  matcher: ['/((?!api|_next/static|_next/image|favicon.ico).*)'],
}
