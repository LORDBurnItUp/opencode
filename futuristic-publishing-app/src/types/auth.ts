export interface User {
  id: string
  email: string
  username: string
  firstName: string
  lastName: string
  avatar?: string
  bio?: string
  website?: string
  location?: string
  joinedAt: string
  followersCount: number
  followingCount: number
  articlesCount: number
  isVerified?: boolean
}

export interface AuthState {
  user: User | null
  loading: boolean
}

export type AuthAction = 
  | { type: 'SET_LOADING'; payload: boolean }
  | { type: 'SET_USER'; payload: User }
  | { type: 'CLEAR_USER' }
  | { type: 'UPDATE_USER'; payload: Partial<User> }