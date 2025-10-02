import React, { useState } from 'react'
import { Outlet, useLocation } from 'react-router-dom'
import { motion, AnimatePresence } from 'framer-motion'
import Header from './Header'
import Sidebar from './Sidebar'
import MobileMenu from './MobileMenu'
import BackgroundEffects from './BackgroundEffects'

interface LayoutProps {
  children: React.ReactNode
}

const Layout: React.FC<LayoutProps> = ({ children }) => {
  const [sidebarOpen, setSidebarOpen] = useState(false)
  const location = useLocation()

  return (
    <div className="min-h-screen bg-dark-950 relative overflow-hidden">
      <BackgroundEffects />
      
      {/* Grid overlay */}
      <div className="fixed inset-0 bg-cyber-grid bg-grid opacity-30 pointer-events-none" />
      
      {/* Main layout */}
      <div className="relative z-10 flex flex-col min-h-screen">
        <Header onMenuClick={() => setSidebarOpen(true)} />
        
        <div className="flex flex-1">
          <Sidebar isOpen={sidebarOpen} onClose={() => setSidebarOpen(false)} />
          
          <main className="flex-1 lg:ml-64">
            <AnimatePresence mode="wait">
              <motion.div
                key={location.pathname}
                initial={{ opacity: 0, y: 20 }}
                animate={{ opacity: 1, y: 0 }}
                exit={{ opacity: 0, y: -20 }}
                transition={{ duration: 0.3 }}
                className="min-h-full"
              >
                {children}
              </motion.div>
            </AnimatePresence>
          </main>
        </div>
      </div>
      
      {/* Mobile menu overlay */}
      <MobileMenu isOpen={sidebarOpen} onClose={() => setSidebarOpen(false)} />
    </div>
  )
}

export default Layout