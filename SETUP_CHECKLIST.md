# MS Shop - Complete Setup Checklist

## ✅ Quick Start (Do This First!)

### 1. Install Dependencies
```bash
npm install --legacy-peer-deps
```

### 2. Create Environment File
```bash
# Create .env.local in project root
NEXT_PUBLIC_SUPABASE_URL=https://xxxxx.supabase.co
NEXT_PUBLIC_SUPABASE_ANON_KEY=eyJxxx...
```

### 3. Start Development Server
```bash
npm run dev
```
Visit: **http://localhost:5000**

---

## 🎯 User Flow

### First Time User:
1. **Sign Up Page** → Enter name, email, password
2. **Store Selection** → Pick store type (5 options)
3. **Invoice Preference** → Choose with/without invoices
4. **Dashboard** → Ready to use!

### Returning User:
1. **Login Page** → Enter email & password
2. **Dashboard** → Resumes where they left off

---

## 🗄️ Database Setup (Supabase)

### Step 1: Create Supabase Account
- Visit https://supabase.com
- Create new project
- Wait for setup to complete (2-3 min)

### Step 2: Run SQL Schema
1. Go to **SQL Editor** in Supabase dashboard
2. Create **New Query**
3. Copy entire contents of `database/schema.sql`
4. Paste and click **Run**
5. Wait for success

### Step 3: Get API Keys
1. Go to **Settings → API**
2. Copy:
   - `Project URL` → `NEXT_PUBLIC_SUPABASE_URL`
   - `Anon Key` → `NEXT_PUBLIC_SUPABASE_ANON_KEY`
3. Paste into `.env.local`

### Step 4: Enable Authentication
1. Go to **Authentication → Providers**
2. Make sure **Email** is enabled (default)
3. (Optional) Set up Google OAuth

---

## 📁 Project Structure

```
src/
├── pages/
│   ├── auth/
│   │   ├── login.tsx          ← Login page
│   │   ├── signup.tsx         ← Sign up page
│   │   ├── onboarding.tsx     ← Store setup (NEW!)
│   │   └── callback.tsx       ← OAuth callback
│   ├── dashboard.tsx           ← Main dashboard
│   ├── products.tsx            ← Products management
│   ├── clients.tsx             ← Clients (first/last name + phone)
│   ├── sales.tsx               ← Sales (respects invoice setting)
│   ├── invoices.tsx            ← Invoices (if enabled)
│   ├── debts.tsx               ← Debt tracking
│   ├── statistics.tsx          ← Analytics
│   └── settings.tsx            ← App settings
├── components/
│   ├── layouts/
│   │   ├── AuthLayout.tsx      ← Auth page wrapper
│   │   └── DashboardLayout.tsx ← Dashboard wrapper with sidebar
│   ├── Sidebar.tsx             ← Navigation menu
│   ├── TopBar.tsx              ← Header with online status
│   ├── ThemeToggle.tsx         ← Dark/light mode
│   ├── PageTransition.tsx      ← Page animations
│   └── LoadingSpinner.tsx      ← Loading indicators
├── lib/
│   ├── auth.ts                 ← Auth functions
│   ├── supabase.ts             ← Supabase setup
│   └── storage.ts              ← Local storage
├── store/
│   └── app.ts                  ← Zustand state (includes store prefs)
└── types/
    └── index.ts                ← Types (STORE_TYPES, Client, etc.)

database/
└── schema.sql                  ← Supabase schema

.env.local                       ← Your secrets (NOT in git)
```

---

## 🎨 Key Features Implemented

### ✅ Authentication
- Email/Password login & signup
- Google OAuth support (Supabase)
- Protected routes (middleware)
- Logout button in sidebar

### ✅ Onboarding (NEW!)
- Store type selection (5 options)
- Invoice system preference
- Preferences saved to localStorage + Supabase
- Smooth animations and UI

### ✅ Dark/Light Mode
- Toggle button in top-right
- Saved preference
- Applies to all pages
- Smooth transitions

### ✅ Offline-First Architecture
- Local storage for all data
- Auto-sync when online
- Sync queue for failed requests
- Online/offline indicator

### ✅ Data Management
- Products with categories
- **Clients with first/last name + phone**
- Sales management
- Invoice system (if enabled)
- Debt tracking
- Stock movements
- Statistics & analytics

### ✅ UI/UX
- Responsive design
- Loading animations
- Page transitions
- Sidebar navigation
- Stats cards
- Professional styling
- Accessible forms

---

## 🔧 Configuration Files

### tsconfig.json
- TypeScript strict mode ✓
- Path aliases (@/*)
- DOM typing

### tailwind.config.js
- Dark mode support
- Extended colors
- Responsive utilities

### next.config.js
- React strict mode
- SWC minification
- Environment variables

---

## 💾 Data Flow

### User Signs Up:
```
Sign Up → Onboarding → Dashboard → Local Storage
                       ↓
                    Supabase (when online)
```

### User Logs In:
```
Login → Check Preferences → Dashboard
            ↓
        If no prefs → Onboarding
        If prefs exist → Dashboard
```

### User Adds Product:
```
Products Page → Add Form → localStorage
                           ↓
                      Sync Queue
                           ↓
                      (Online?) → Supabase
                           ↓
                      ✓ Synced
```

---

## 🧪 Testing

### Test Onboarding:
1. Sign up with test email
2. Select store type
3. Choose invoice preference
4. Verify redirect to dashboard
5. Refresh page - preferences should persist

### Test Dark Mode:
1. Click theme toggle in top-right
2. All pages should change theme
3. Refresh page - theme should persist

### Test Offline:
1. Open DevTools (F12)
2. Go to Network tab
3. Set to "Offline"
4. Add products - they save to localStorage
5. Go back online
6. Products should sync to Supabase

### Test Invoice System:
**With Invoices Enabled:**
- Sales require client selection
- Client requires: first_name, last_name, phone
- Invoices page is visible

**With Invoices Disabled:**
- Sales can be quick (no invoice)
- Client info optional
- Invoices page might be hidden

---

## 📝 Important Notes

### .env.local
- NEVER commit to git (in .gitignore)
- Keep API keys SECRET
- Anon key is safe (limited permissions)
- Service Role key is secret (don't expose)

### Database Schema
- RLS (Row Level Security) is ENABLED
- Users see only their own data
- Timestamps automatic
- Foreign key relationships enforced

### Client Table Changes
- `first_name` and `last_name` SEPARATE fields
- `phone` is REQUIRED for invoice system
- All other fields optional

---

## 🚀 Next Steps

1. Install dependencies: `npm install --legacy-peer-deps`
2. Create `.env.local` with your Supabase keys
3. Run `npm run dev`
4. Sign up and complete onboarding
5. Start adding products and clients!

---

## 📖 Documentation

- `INSTALLATION.md` - Detailed setup guide
- `SUPABASE_SETUP.md` - Supabase configuration
- `ONBOARDING_GUIDE.md` - Onboarding flow details
- `README.md` - Project overview
- `database/schema.sql` - Database schema

---

## ⚡ Quick Reference

```bash
# Start development
npm run dev

# Type checking
npm run type-check

# Build for production
npm run build

# Start production server
npm start
```

---

## 🎉 You're All Set!

Visit **http://localhost:5000** and start managing your store!

Questions? Check the documentation files in the project root.
