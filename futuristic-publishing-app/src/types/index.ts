export interface Article {
  id: string
  title: string
  content: string
  excerpt: string
  author: User
  publishedAt: string
  updatedAt: string
  readTime: number
  tags: string[]
  category: string
  coverImage?: string
  likesCount: number
  commentsCount: number
  viewsCount: number
  isPublished: boolean
  isLiked?: boolean
}

export interface Comment {
  id: string
  content: string
  author: User
  articleId: string
  createdAt: string
  updatedAt: string
  likesCount: number
  replies: Comment[]
  parentId?: string
  isLiked?: boolean
}

export interface Group {
  id: string
  name: string
  description: string
  avatar?: string
  coverImage?: string
  membersCount: number
  postsCount: number
  createdAt: string
  isPrivate: boolean
  isJoined?: boolean
  admin: User
  moderators: User[]
}

export interface Post {
  id: string
  content: string
  author: User
  groupId?: string
  createdAt: string
  updatedAt: string
  likesCount: number
  commentsCount: number
  attachments?: Attachment[]
  isLiked?: boolean
}

export interface Attachment {
  id: string
  type: 'image' | 'video' | 'document'
  url: string
  filename: string
  size: number
}

export interface Notification {
  id: string
  type: 'like' | 'comment' | 'follow' | 'mention' | 'group_invite'
  title: string
  message: string
  isRead: boolean
  createdAt: string
  actor: User
  targetId?: string
}

// Re-export User from auth types
export type { User } from './auth'