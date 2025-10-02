# FuturePublish - Futuristic Publishing Platform

A modern, high-tech web application for publishing articles and building communities with social features similar to Facebook. Built with React, TypeScript, and designed to integrate with WordPress and BuddyBoss.

## 🚀 Features

### Core Features
- **Modern Futuristic Design**: High-tech UI with glass morphism, gradients, and animations
- **Article Publishing**: Rich text editor for creating and publishing articles
- **Social Features**: Like, comment, follow, and share functionality
- **User Profiles**: Complete user profiles with bio, stats, and activity
- **Groups**: Create and join communities around topics
- **Real-time Notifications**: Stay updated with user activity
- **Responsive Design**: Works perfectly on desktop, tablet, and mobile

### Technical Features
- **React 18** with TypeScript for type safety
- **Framer Motion** for smooth animations
- **Tailwind CSS** for modern styling
- **React Query** for efficient data fetching
- **React Hook Form** with Zod validation
- **WordPress/BuddyBoss Integration** for backend functionality

## 🛠️ Tech Stack

- **Frontend**: React 18, TypeScript, Vite
- **Styling**: Tailwind CSS, Framer Motion
- **State Management**: Zustand, React Query
- **Forms**: React Hook Form, Zod
- **Icons**: Lucide React
- **Backend Integration**: WordPress REST API, BuddyBoss API

## 📦 Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd futuristic-publishing-app
   ```

2. **Install dependencies**
   ```bash
   npm install
   # or
   yarn install
   # or
   pnpm install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   ```
   
   Update the `.env` file with your WordPress/BuddyBoss API endpoints:
   ```env
   VITE_API_BASE_URL=https://your-wordpress-site.com/wp-json/wp/v2
   VITE_BUDDYBOSS_API_URL=https://your-wordpress-site.com/wp-json/buddyboss/v1
   ```

4. **Start Development Server**
   ```bash
   npm run dev
   # or
   yarn dev
   # or
   pnpm dev
   ```

5. **Open in Browser**
   Navigate to `http://localhost:3000`

## 🏗️ WordPress/BuddyBoss Integration

### Required WordPress Plugins
- **BuddyBoss Platform** - For social features (groups, profiles, activity)
- **REST API** - Built into WordPress core
- **Custom Post Types** - For articles/posts
- **JWT Authentication** - For secure API access

### API Endpoints Used
- `POST /wp-json/wp/v2/auth/login` - User authentication
- `GET /wp-json/wp/v2/posts` - Fetch articles
- `POST /wp-json/wp/v2/posts` - Create articles
- `GET /wp-json/buddyboss/v1/groups` - Fetch groups
- `GET /wp-json/buddyboss/v1/users` - User management

### Setup Instructions for WordPress
1. Install and activate BuddyBoss Platform
2. Configure BuddyBoss settings for groups and profiles
3. Install JWT Authentication plugin
4. Set up custom post types for articles
5. Configure CORS for API access

## 🎨 Design System

### Color Palette
- **Primary**: Blue gradient (#0ea5e9 to #0284c7)
- **Secondary**: Purple gradient (#a855f7 to #7c3aed)
- **Accent**: Green gradient (#22c55e to #16a34a)
- **Dark**: Dark slate (#0f172a to #334155)

### Typography
- **Primary Font**: Inter (sans-serif)
- **Monospace Font**: JetBrains Mono

### Components
- **Glass Morphism**: Semi-transparent backgrounds with blur effects
- **Gradient Text**: Multi-color text gradients
- **Animated Buttons**: Hover effects with transforms
- **Card Components**: Consistent spacing and shadows

## 📱 Responsive Design

The application is fully responsive with breakpoints:
- **Mobile**: < 640px
- **Tablet**: 640px - 1024px
- **Desktop**: > 1024px

## 🚀 Deployment

### Hostinger Pro Hosting

1. **Build the Application**
   ```bash
   npm run build
   ```

2. **Upload to Hostinger**
   - Upload the `dist` folder contents to your domain's public_html
   - Configure your domain to point to the React app

3. **Configure WordPress Backend**
   - Install WordPress on a subdomain (e.g., api.yourdomain.com)
   - Set up BuddyBoss and required plugins
   - Update API URLs in your environment variables

### Environment Variables for Production
```env
VITE_API_BASE_URL=https://api.yourdomain.com/wp-json/wp/v2
VITE_BUDDYBOSS_API_URL=https://api.yourdomain.com/wp-json/buddyboss/v1
```

## 🔧 Development Scripts

- `npm run dev` - Start development server
- `npm run build` - Build for production
- `npm run preview` - Preview production build
- `npm run lint` - Run ESLint
- `npm run type-check` - Run TypeScript type checking

## 📁 Project Structure

```
src/
├── components/          # Reusable UI components
│   ├── Layout.tsx      # Main layout wrapper
│   ├── Header.tsx      # Navigation header
│   ├── Sidebar.tsx     # Side navigation
│   └── ...
├── contexts/           # React contexts
│   ├── AuthContext.tsx # Authentication state
│   └── ThemeContext.tsx # Theme management
├── pages/              # Page components
│   ├── Home.tsx        # Landing page
│   ├── Login.tsx       # Login page
│   ├── Dashboard.tsx   # User dashboard
│   └── ...
├── services/           # API services
│   └── api.ts          # API client
├── types/              # TypeScript type definitions
│   ├── auth.ts         # Authentication types
│   └── index.ts        # General types
└── main.tsx            # Application entry point
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

For support and questions:
- Create an issue in the repository
- Contact the development team
- Check the documentation

## 🔮 Future Enhancements

- **Real-time Chat**: WebSocket integration for live messaging
- **Advanced Editor**: Rich text editor with markdown support
- **Analytics Dashboard**: User engagement and content analytics
- **Mobile App**: React Native companion app
- **AI Integration**: Content suggestions and moderation
- **Monetization**: Subscription plans and premium features

---

Built with ❤️ for the future of content publishing.