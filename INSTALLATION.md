# MS Shop - Complete Installation & Setup Guide

## 🚀 Quick Start (5 minutes)

### 1. Install Dependencies
```bash
npm install --legacy-peer-deps
```

### 2. Create Environment File
Create `.env.local` in your project root:
```env
NEXT_PUBLIC_SUPABASE_URL=https://your-project.supabase.co
NEXT_PUBLIC_SUPABASE_ANON_KEY=your-anon-key-here
```

### 3. Set Up Supabase
1. Follow **SUPABASE_SETUP.md** (in project root)
2. Run the database schema: `database/schema.sql`
3. Copy your API keys from Supabase dashboard

### 4. Start Development Server
```bash
npm run dev
```

Visit: http://localhost:5000

Login with any email/password (demo mode)

---

## 📁 Project Structure

```
ms-shop-desktop/
├── src/
│   ├── components/           # Reusable UI components
│   │   ├── layouts/         # Page layouts (Auth, Dashboard)
│   │   ├── PageTransition.tsx  # Page loading animations
│   │   ├── LoadingSpinner.tsx  # Loading indicators
│   │   ├── Sidebar.tsx       # Navigation sidebar
│   │   ├── TopBar.tsx        # Header with theme toggle
│   │   └── ThemeToggle.tsx   # Dark/Light mode switcher
│   ├── lib/
│   │   ├── auth.ts          # Authentication functions
│   │   ├── supabase.ts      # Supabase client & sync
│   │   └── storage.ts       # Local storage manager
│   ├── pages/
│   │   ├── auth/
│   │   │   ├── login.tsx     # Login page
│   │   │   ├── signup.tsx    # Sign up page
│   │   │   └── callback.tsx  # OAuth callback
│   │   ├── dashboard.tsx     # Main dashboard
│   │   ├── products.tsx      # Products management
│   │   ├── clients.tsx       # Clients management
│   │   ├── sales.tsx         # Sales tracking
│   │   ├── invoices.tsx      # Invoice management
│   │   ├── debts.tsx         # Debt tracking
│   │   ├── statistics.tsx    # Business analytics
│   │   ├── settings.tsx      # App settings
│   │   ├── _app.tsx          # App initialization
│   │   └── index.tsx         # Home page
│   ├── store/
│   │   └── app.ts            # Zustand state management
│   ├── styles/
│   │   └── globals.css       # Global styles
│   └── types/
│       └── index.ts          # TypeScript types
├── electron/
│   ├── main.js               # Electron main process
│   └── preload.js            # Electron preload script
├── database/
│   └── schema.sql            # Supabase database schema
├── public/                   # Static assets
├── .env.local               # ⚠️ (NOT in git) Your API keys
├── .env.example             # Template for .env.local
├── package.json             # Dependencies
├── tsconfig.json            # TypeScript config
├── tailwind.config.js       # Tailwind CSS config
├── next.config.js           # Next.js config
├── middleware.ts            # Authentication middleware
├── SUPABASE_SETUP.md        # Supabase setup guide
└── INSTALLATION.md          # This file
```

---

## 🔑 Database Schema

Your Supabase database includes:

| Table | Purpose |
|-------|---------|
| **profiles** | User accounts (extends Supabase auth) |
| **products** | Product inventory & details |
| **clients** | Customer information |
| **categories** | Product categories |
| **sales** | Sales transactions |
| **sale_items** | Individual items in sales |
| **invoices** | Invoice records |
| **invoice_items** | Items in invoices |
| **debts** | Customer debt tracking |
| **stock_movements** | Inventory history |

All tables include:
- UUID primary keys
- User filtering (RLS enabled)
- Automatic timestamps
- Proper foreign key relationships

---

## 🔐 Authentication Flow

### Login Page
1. Email/Password (demo mode) ✓
2. Google OAuth (requires setup)
3. Redirects to dashboard on success

### Protected Routes
Middleware prevents access to:
- `/dashboard`
- `/products`
- `/clients`
- `/sales`
- `/invoices`
- `/debts`
- `/statistics`
- `/settings`

Without auth token → redirects to `/auth/login`

### Logout
Click "Sign Out" button in sidebar to clear session

---

## 🌓 Dark Mode

### Features
- **Toggle Button**: Top-right corner
- **Persistent**: Saves preference to localStorage
- **Full Support**: All pages and components
- **Smooth Transitions**: CSS transitions for theme changes

### Customization
Edit `tailwind.config.js`:
```js
theme: {
  extend: {
    colors: {
      primary: '#3B82F6',    // Change primary color
      secondary: '#8B5CF6',  // Change secondary color
    },
  },
}
```

---

## 🔄 Data Sync (Offline-First)

### How It Works
1. **Create/Update/Delete**: Stored in browser localStorage immediately
2. **Auto Queue**: Changes added to sync queue
3. **Online Detection**: Checks Supabase availability every 5 seconds
4. **Auto Sync**: When online, syncs every 30 seconds
5. **Manual Sync**: Triggered on page focus

### Local Storage Keys
- `ms_shop_products`
- `ms_shop_clients`
- `ms_shop_sales`
- `ms_shop_debts`
- `ms_shop_invoices`
- `ms_shop_sync_queue`

### Conflict Resolution
Supabase handles conflicts with "last write wins"

---

## ⚙️ Configuration

### Environment Variables
Create `.env.local`:
```env
# Supabase API Keys
NEXT_PUBLIC_SUPABASE_URL=https://xxxxx.supabase.co
NEXT_PUBLIC_SUPABASE_ANON_KEY=eyJxxx...

# Optional: For production
# NEXT_PUBLIC_API_URL=https://your-domain.com
```

### Next.js Configuration
`next.config.js`:
- React Strict Mode: ✓
- SWC Minification: ✓
- Tailwind CSS: ✓

### TypeScript
`tsconfig.json`:
- Strict Mode: ✓
- Path Aliases: `@/*` → `src/*`
- Module Resolution: bundler

### Tailwind CSS
`tailwind.config.js`:
- Dark Mode: class-based
- Extended Colors: blue, purple
- Responsive: Mobile-first

---

## 🎨 Component Usage

### Using the Sidebar Layout
```typescript
import { DashboardLayout } from '@/components/layouts/DashboardLayout'

export default function MyPage() {
  return (
    <DashboardLayout>
      {/* Your content here */}
    </DashboardLayout>
  )
}
```

### Using Auth Layout
```typescript
import { AuthLayout } from '@/components/layouts/AuthLayout'

export default function LoginPage() {
  return (
    <AuthLayout>
      {/* Login form here */}
    </AuthLayout>
  )
}
```

### Loading Spinner
```typescript
import { LoadingSpinner } from '@/components/LoadingSpinner'

export default function Page() {
  return <LoadingSpinner />
}
```

---

## 📦 Available Scripts

```bash
# Development with Next.js on port 5000
npm run dev

# Build for production
npm run build

# Export static HTML
npm run export

# Start production server
npm start

# Type checking
npm run type-check
```

---

## 🚀 Deployment

### To Replit
1. Push to GitHub
2. Connect GitHub repo to Replit
3. Add environment variables in Replit Secrets
4. Click "Deploy"

### To Other Platforms

**Vercel:**
```bash
vercel --prod
```

**Netlify:**
```bash
netlify deploy --prod
```

**Docker:**
```dockerfile
FROM node:18
WORKDIR /app
COPY . .
RUN npm install
RUN npm run build
CMD npm start
```

---

## 🐛 Troubleshooting

### "Cannot find module" errors
```bash
rm -rf node_modules
npm install --legacy-peer-deps
```

### Supabase connection fails
- Check `.env.local` has correct URL and key
- Verify Supabase project is active
- Check browser console for exact error

### Auth not working
- Clear browser cookies
- Check localStorage in DevTools
- Verify email/password are entered

### Dark mode not applying
- Clear browser cache (Ctrl+Shift+Delete)
- Hard refresh (Ctrl+F5)
- Check theme toggle button state

### Data not syncing
- Check RLS policies in Supabase
- Verify user_id matches auth user
- Check browser console for errors
- Manually refresh page

---

## 📚 Useful Links

- [Next.js Documentation](https://nextjs.org/docs)
- [Supabase Documentation](https://supabase.io/docs)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- [Zustand State Management](https://github.com/pmndrs/zustand)
- [Lucide React Icons](https://lucide.dev)
- [Framer Motion](https://www.framer.com/motion)

---

## 🤝 Support & Issues

For problems or questions:
1. Check Troubleshooting section above
2. Check SUPABASE_SETUP.md for connection issues
3. Review browser console for error messages
4. Check Supabase dashboard for database status

---

## 📝 License

MIT - Free to use and modify

Happy managing! 🎉
