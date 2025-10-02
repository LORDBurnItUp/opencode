import React from 'react'
import { motion } from 'framer-motion'
import { Plus, Save, Eye, Upload } from 'lucide-react'

const CreateArticle: React.FC = () => {
  return (
    <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <motion.div
        initial={{ opacity: 0, y: 20 }}
        animate={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.6 }}
        className="text-center"
      >
        <h1 className="text-3xl font-bold text-white mb-8">Create Article</h1>
        <div className="mt-8 p-6 card">
          <Plus className="w-16 h-16 text-primary-400 mx-auto mb-4" />
          <p className="text-gray-300">This page will contain a rich text editor for creating and publishing articles.</p>
        </div>
      </motion.div>
    </div>
  )
}

export default CreateArticle