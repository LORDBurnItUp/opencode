import React from 'react'
import { motion } from 'framer-motion'
import { Users, Plus, Search } from 'lucide-react'

const Groups: React.FC = () => {
  return (
    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <motion.div
        initial={{ opacity: 0, y: 20 }}
        animate={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.6 }}
      >
        <div className="flex items-center justify-between mb-8">
          <h1 className="text-3xl font-bold text-white">Groups</h1>
          <button className="btn-primary flex items-center">
            <Plus className="w-5 h-5 mr-2" />
            Create Group
          </button>
        </div>
        <div className="p-6 card text-center">
          <Users className="w-16 h-16 text-primary-400 mx-auto mb-4" />
          <p className="text-gray-300">This page will display groups, allow users to join/leave groups, and create new groups.</p>
        </div>
      </motion.div>
    </div>
  )
}

export default Groups