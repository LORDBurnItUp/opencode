import React from 'react'
import { useParams } from 'react-router-dom'
import { motion } from 'framer-motion'
import { Users, MessageSquare } from 'lucide-react'

const GroupDetail: React.FC = () => {
  const { id } = useParams()
  
  return (
    <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <motion.div
        initial={{ opacity: 0, y: 20 }}
        animate={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.6 }}
        className="text-center"
      >
        <h1 className="text-3xl font-bold text-white mb-8">Group Detail</h1>
        <p className="text-gray-400">Group page for ID: {id}</p>
        <div className="mt-8 p-6 card">
          <Users className="w-16 h-16 text-primary-400 mx-auto mb-4" />
          <p className="text-gray-300">This page will display group information, members, posts, and allow users to interact with the group.</p>
        </div>
      </motion.div>
    </div>
  )
}

export default GroupDetail