import React from 'react'
import { motion } from 'framer-motion'
import { Search, Filter, TrendingUp, Clock, Eye, Heart } from 'lucide-react'

const Explore: React.FC = () => {
  const featuredArticles = [
    {
      id: '1',
      title: 'The Future of Web Development: AI-Powered Coding',
      excerpt: 'Exploring how artificial intelligence is revolutionizing the way we write code and build applications.',
      author: { name: 'Sarah Chen', avatar: '', followers: 1200 },
      publishedAt: '2 hours ago',
      readTime: 8,
      views: 2400,
      likes: 156,
      tags: ['AI', 'Web Development', 'Future Tech'],
      coverImage: 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&h=400&fit=crop'
    },
    {
      id: '2',
      title: 'Building Scalable React Applications with Modern Patterns',
      excerpt: 'Learn the latest patterns and best practices for building maintainable React applications at scale.',
      author: { name: 'Mike Johnson', avatar: '', followers: 850 },
      publishedAt: '4 hours ago',
      readTime: 12,
      views: 1800,
      likes: 89,
      tags: ['React', 'JavaScript', 'Architecture'],
      coverImage: 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?w=800&h=400&fit=crop'
    },
    {
      id: '3',
      title: 'The Complete Guide to TypeScript 5.0 Features',
      excerpt: 'Discover the new features and improvements in TypeScript 5.0 that will enhance your development workflow.',
      author: { name: 'Alex Rodriguez', avatar: '', followers: 2100 },
      publishedAt: '6 hours ago',
      readTime: 15,
      views: 3200,
      likes: 234,
      tags: ['TypeScript', 'JavaScript', 'Tutorial'],
      coverImage: 'https://images.unsplash.com/photo-1516116216624-53e697fedbea?w=800&h=400&fit=crop'
    }
  ]

  return (
    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <motion.div
        initial={{ opacity: 0, y: 20 }}
        animate={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.6 }}
      >
        {/* Header */}
        <div className="mb-8">
          <h1 className="text-3xl font-bold text-white mb-4">Explore Content</h1>
          <div className="flex flex-col md:flex-row gap-4">
            <div className="flex-1 relative">
              <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" />
              <input
                type="text"
                placeholder="Search articles, authors, topics..."
                className="input-field w-full pl-10"
              />
            </div>
            <button className="btn-secondary flex items-center">
              <Filter className="w-5 h-5 mr-2" />
              Filters
            </button>
          </div>
        </div>

        {/* Trending Topics */}
        <div className="mb-8">
          <h2 className="text-xl font-semibold text-white mb-4 flex items-center">
            <TrendingUp className="w-5 h-5 mr-2 text-primary-400" />
            Trending Topics
          </h2>
          <div className="flex flex-wrap gap-2">
            {['AI & Machine Learning', 'Web Development', 'React', 'TypeScript', 'Node.js', 'Python', 'DevOps', 'Mobile Development'].map((topic) => (
              <span
                key={topic}
                className="px-4 py-2 bg-white/10 rounded-full text-sm text-gray-300 hover:bg-primary-500/20 hover:text-primary-400 transition-colors cursor-pointer"
              >
                {topic}
              </span>
            ))}
          </div>
        </div>

        {/* Featured Articles */}
        <div className="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
          {featuredArticles.map((article, index) => (
            <motion.article
              key={article.id}
              initial={{ opacity: 0, y: 20 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ delay: index * 0.1, duration: 0.6 }}
              className="card group hover:scale-105 transition-transform duration-300"
            >
              {/* Cover Image */}
              <div className="relative h-48 mb-4 rounded-lg overflow-hidden">
                <img
                  src={article.coverImage}
                  alt={article.title}
                  className="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                />
                <div className="absolute top-4 right-4 px-2 py-1 bg-black/50 rounded-full text-xs text-white">
                  {article.readTime} min read
                </div>
              </div>

              {/* Content */}
              <div className="space-y-4">
                <div>
                  <h3 className="text-lg font-semibold text-white mb-2 line-clamp-2 group-hover:text-primary-400 transition-colors">
                    {article.title}
                  </h3>
                  <p className="text-gray-400 text-sm line-clamp-3">
                    {article.excerpt}
                  </p>
                </div>

                {/* Author */}
                <div className="flex items-center space-x-3">
                  <img
                    src={article.author.avatar || `https://ui-avatars.com/api/?name=${article.author.name}&background=0ea5e9&color=fff`}
                    alt={article.author.name}
                    className="w-8 h-8 rounded-full"
                  />
                  <div>
                    <p className="text-sm font-medium text-white">{article.author.name}</p>
                    <p className="text-xs text-gray-400">{article.author.followers} followers</p>
                  </div>
                </div>

                {/* Tags */}
                <div className="flex flex-wrap gap-1">
                  {article.tags.slice(0, 3).map((tag) => (
                    <span
                      key={tag}
                      className="px-2 py-1 bg-primary-500/20 text-primary-400 text-xs rounded"
                    >
                      {tag}
                    </span>
                  ))}
                </div>

                {/* Stats */}
                <div className="flex items-center justify-between text-sm text-gray-400">
                  <div className="flex items-center space-x-4">
                    <span className="flex items-center">
                      <Eye className="w-4 h-4 mr-1" />
                      {article.views}
                    </span>
                    <span className="flex items-center">
                      <Heart className="w-4 h-4 mr-1" />
                      {article.likes}
                    </span>
                  </div>
                  <span className="flex items-center">
                    <Clock className="w-4 h-4 mr-1" />
                    {article.publishedAt}
                  </span>
                </div>
              </div>
            </motion.article>
          ))}
        </div>
      </motion.div>
    </div>
  )
}

export default Explore