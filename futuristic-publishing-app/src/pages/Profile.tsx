import React from 'react'
import { useParams } from 'react-router-dom'
import { motion } from 'framer-motion'
import { User, Calendar, MapPin, Link as LinkIcon, Heart, Eye, MessageSquare } from 'lucide-react'

const Profile: React.FC = () => {
  const { id } = useParams()
  
  return (
    <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <motion.div
        initial={{ opacity: 0, y: 20 }}
        animate={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.6 }}
        className="text-center"
      >
        <h1 className="text-3xl font-bold text-white mb-8">Profile Page</h1>
        <p className="text-gray-400">Profile page for user ID: {id}</p>
        <div className="mt-8 p-6 card">
          <User className="w-16 h-16 text-primary-400 mx-auto mb-4" />
          <p className="text-gray-300">This page will display user profile information, articles, followers, and activity.</p>
        </div>
      </motion.div>
    </div>
  )
}

export default Profile