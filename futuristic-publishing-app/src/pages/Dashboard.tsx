import React from 'react'
import { motion } from 'framer-motion'
import { Plus, TrendingUp, Users, BookOpen, Eye } from 'lucide-react'
import { Link } from 'react-router-dom'
import { useAuth } from '../contexts/AuthContext'

const Dashboard: React.FC = () => {
  const { user } = useAuth()

  const stats = [
    { label: 'Articles Published', value: '12', icon: BookOpen, color: 'text-primary-400' },
    { label: 'Total Views', value: '2.4K', icon: Eye, color: 'text-secondary-400' },
    { label: 'Followers', value: '156', icon: Users, color: 'text-accent-400' },
    { label: 'Trending Score', value: '8.5', icon: TrendingUp, color: 'text-purple-400' },
  ]

  return (
    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <motion.div
        initial={{ opacity: 0, y: 20 }}
        animate={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.6 }}
      >
        <div className="flex items-center justify-between mb-8">
          <div>
            <h1 className="text-3xl font-bold text-white mb-2">
              Welcome back, {user?.firstName}!
            </h1>
            <p className="text-gray-400">
              Here's what's happening with your content today.
            </p>
          </div>
          <Link to="/create-article" className="btn-primary flex items-center">
            <Plus className="w-5 h-5 mr-2" />
            New Article
          </Link>
        </div>

        {/* Stats Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
          {stats.map((stat, index) => (
            <motion.div
              key={stat.label}
              initial={{ opacity: 0, y: 20 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ delay: index * 0.1, duration: 0.6 }}
              className="card"
            >
              <div className="flex items-center justify-between">
                <div>
                  <p className="text-sm text-gray-400 mb-1">{stat.label}</p>
                  <p className="text-2xl font-bold text-white">{stat.value}</p>
                </div>
                <stat.icon className={`w-8 h-8 ${stat.color}`} />
              </div>
            </motion.div>
          ))}
        </div>

        {/* Quick Actions */}
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <motion.div
            initial={{ opacity: 0, x: -20 }}
            animate={{ opacity: 1, x: 0 }}
            transition={{ delay: 0.4, duration: 0.6 }}
            className="card"
          >
            <h3 className="text-xl font-semibold text-white mb-4">Quick Actions</h3>
            <div className="space-y-3">
              <Link to="/create-article" className="flex items-center p-3 rounded-lg hover:bg-white/5 transition-colors">
                <BookOpen className="w-5 h-5 text-primary-400 mr-3" />
                <span className="text-white">Write New Article</span>
              </Link>
              <Link to="/groups" className="flex items-center p-3 rounded-lg hover:bg-white/5 transition-colors">
                <Users className="w-5 h-5 text-secondary-400 mr-3" />
                <span className="text-white">Join Groups</span>
              </Link>
              <Link to="/explore" className="flex items-center p-3 rounded-lg hover:bg-white/5 transition-colors">
                <TrendingUp className="w-5 h-5 text-accent-400 mr-3" />
                <span className="text-white">Explore Content</span>
              </Link>
            </div>
          </motion.div>

          <motion.div
            initial={{ opacity: 0, x: 20 }}
            animate={{ opacity: 1, x: 0 }}
            transition={{ delay: 0.5, duration: 0.6 }}
            className="card"
          >
            <h3 className="text-xl font-semibold text-white mb-4">Recent Activity</h3>
            <div className="space-y-3">
              <div className="flex items-center p-3 rounded-lg bg-white/5">
                <div className="w-2 h-2 bg-primary-400 rounded-full mr-3" />
                <span className="text-gray-300">Article "Future of Web Development" published</span>
              </div>
              <div className="flex items-center p-3 rounded-lg bg-white/5">
                <div className="w-2 h-2 bg-secondary-400 rounded-full mr-3" />
                <span className="text-gray-300">New follower: @techwriter</span>
              </div>
              <div className="flex items-center p-3 rounded-lg bg-white/5">
                <div className="w-2 h-2 bg-accent-400 rounded-full mr-3" />
                <span className="text-gray-300">Comment on "AI Trends 2024"</span>
              </div>
            </div>
          </motion.div>
        </div>
      </motion.div>
    </div>
  )
}

export default Dashboard