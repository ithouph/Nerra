import { supabase } from './db-service'

export interface User {
  id: string
  email: string
  name: string
  avatar?: string
}

export async function signInWithGoogle() {
  if (!supabase) return null
  
  const { data, error } = await supabase.auth.signInWithOAuth({
    provider: 'google',
    options: {
      redirectTo: typeof window !== 'undefined' ? `${window.location.origin}/auth/callback` : undefined,
    },
  })

  return { data, error }
}

export async function signOut() {
  if (!supabase) return null
  return await supabase.auth.signOut()
}

export async function getCurrentUser() {
  if (!supabase) return null
  
  const { data: { user } } = await supabase.auth.getUser()
  return user
}

export async function onAuthStateChange(callback: (user: any) => void) {
  if (!supabase) return () => {}
  
  return supabase.auth.onAuthStateChange((_event, session) => {
    callback(session?.user || null)
  }).data?.subscription
}
