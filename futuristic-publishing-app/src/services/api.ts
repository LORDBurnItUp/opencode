import axios from 'axios'
import { User } from '../types/auth'
import { Article, Comment, Group, Post, Notification } from '../types'

// WordPress/BuddyBoss API configuration
const API_BASE_URL = process.env.VITE_API_BASE_URL || 'https://your-wordpress-site.com/wp-json/wp/v2'
const BUDDYBOSS_API_URL = process.env.VITE_BUDDYBOSS_API_URL || 'https://your-wordpress-site.com/wp-json/buddyboss/v1'

// Create axios instances
const wpApi = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Content-Type': 'application/json',
  },
})

const buddyBossApi = axios.create({
  baseURL: BUDDYBOSS_API_URL,
  headers: {
    'Content-Type': 'application/json',
  },
})

// Request interceptor to add auth token
const addAuthToken = (config: any) => {
  const token = localStorage.getItem('auth_token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
}

wpApi.interceptors.request.use(addAuthToken)
buddyBossApi.interceptors.request.use(addAuthToken)

// Response interceptor for error handling
const handleResponseError = (error: any) => {
  if (error.response?.status === 401) {
    localStorage.removeItem('auth_token')
    window.location.href = '/login'
  }
  return Promise.reject(error)
}

wpApi.interceptors.response.use(
  (response) => response,
  handleResponseError
)

buddyBossApi.interceptors.response.use(
  (response) => response,
  handleResponseError
)

// Authentication API
export const authApi = {
  async login(email: string, password: string) {
    const response = await wpApi.post('/auth/login', { email, password })
    return response.data
  },

  async register(userData: {
    email: string
    password: string
    firstName: string
    lastName: string
    username: string
  }) {
    const response = await wpApi.post('/auth/register', userData)
    return response.data
  },

  async getCurrentUser(): Promise<User> {
    const response = await wpApi.get('/auth/me')
    return response.data
  },

  async updateProfile(userId: string, userData: Partial<User>) {
    const response = await wpApi.put(`/users/${userId}`, userData)
    return response.data
  },

  async refreshToken() {
    const response = await wpApi.post('/auth/refresh')
    return response.data
  },
}

// Articles API
export const articlesApi = {
  async getArticles(params?: {
    page?: number
    limit?: number
    category?: string
    tag?: string
    author?: string
    search?: string
  }) {
    const response = await wpApi.get('/posts', { params })
    return response.data
  },

  async getArticle(id: string): Promise<Article> {
    const response = await wpApi.get(`/posts/${id}`)
    return response.data
  },

  async createArticle(articleData: {
    title: string
    content: string
    excerpt?: string
    category: string
    tags: string[]
    coverImage?: string
  }) {
    const response = await wpApi.post('/posts', articleData)
    return response.data
  },

  async updateArticle(id: string, articleData: Partial<Article>) {
    const response = await wpApi.put(`/posts/${id}`, articleData)
    return response.data
  },

  async deleteArticle(id: string) {
    const response = await wpApi.delete(`/posts/${id}`)
    return response.data
  },

  async likeArticle(id: string) {
    const response = await wpApi.post(`/posts/${id}/like`)
    return response.data
  },

  async unlikeArticle(id: string) {
    const response = await wpApi.delete(`/posts/${id}/like`)
    return response.data
  },
}

// Comments API
export const commentsApi = {
  async getComments(articleId: string) {
    const response = await wpApi.get(`/posts/${articleId}/comments`)
    return response.data
  },

  async createComment(articleId: string, content: string, parentId?: string) {
    const response = await wpApi.post(`/posts/${articleId}/comments`, {
      content,
      parent_id: parentId,
    })
    return response.data
  },

  async updateComment(id: string, content: string) {
    const response = await wpApi.put(`/comments/${id}`, { content })
    return response.data
  },

  async deleteComment(id: string) {
    const response = await wpApi.delete(`/comments/${id}`)
    return response.data
  },

  async likeComment(id: string) {
    const response = await wpApi.post(`/comments/${id}/like`)
    return response.data
  },
}

// BuddyBoss Groups API
export const groupsApi = {
  async getGroups(params?: {
    page?: number
    limit?: number
    search?: string
    type?: 'public' | 'private'
  }) {
    const response = await buddyBossApi.get('/groups', { params })
    return response.data
  },

  async getGroup(id: string): Promise<Group> {
    const response = await buddyBossApi.get(`/groups/${id}`)
    return response.data
  },

  async createGroup(groupData: {
    name: string
    description: string
    isPrivate: boolean
    coverImage?: string
  }) {
    const response = await buddyBossApi.post('/groups', groupData)
    return response.data
  },

  async joinGroup(id: string) {
    const response = await buddyBossApi.post(`/groups/${id}/join`)
    return response.data
  },

  async leaveGroup(id: string) {
    const response = await buddyBossApi.delete(`/groups/${id}/leave`)
    return response.data
  },

  async getGroupPosts(groupId: string, params?: {
    page?: number
    limit?: number
  }) {
    const response = await buddyBossApi.get(`/groups/${groupId}/posts`, { params })
    return response.data
  },

  async createGroupPost(groupId: string, postData: {
    content: string
    attachments?: File[]
  }) {
    const formData = new FormData()
    formData.append('content', postData.content)
    
    if (postData.attachments) {
      postData.attachments.forEach((file, index) => {
        formData.append(`attachment_${index}`, file)
      })
    }

    const response = await buddyBossApi.post(`/groups/${groupId}/posts`, formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    })
    return response.data
  },
}

// Social features API
export const socialApi = {
  async followUser(userId: string) {
    const response = await buddyBossApi.post(`/users/${userId}/follow`)
    return response.data
  },

  async unfollowUser(userId: string) {
    const response = await buddyBossApi.delete(`/users/${userId}/follow`)
    return response.data
  },

  async getFollowers(userId: string, params?: { page?: number; limit?: number }) {
    const response = await buddyBossApi.get(`/users/${userId}/followers`, { params })
    return response.data
  },

  async getFollowing(userId: string, params?: { page?: number; limit?: number }) {
    const response = await buddyBossApi.get(`/users/${userId}/following`, { params })
    return response.data
  },

  async getNotifications(params?: { page?: number; limit?: number }): Promise<Notification[]> {
    const response = await buddyBossApi.get('/notifications', { params })
    return response.data
  },

  async markNotificationAsRead(id: string) {
    const response = await buddyBossApi.put(`/notifications/${id}/read`)
    return response.data
  },
}

// Users API
export const usersApi = {
  async getUser(id: string): Promise<User> {
    const response = await buddyBossApi.get(`/users/${id}`)
    return response.data
  },

  async searchUsers(query: string, params?: { page?: number; limit?: number }) {
    const response = await buddyBossApi.get('/users/search', {
      params: { q: query, ...params }
    })
    return response.data
  },

  async getUsersArticles(userId: string, params?: {
    page?: number
    limit?: number
  }) {
    const response = await wpApi.get(`/users/${userId}/posts`, { params })
    return response.data
  },
}

export { wpApi, buddyBossApi }