# MS Shop - Modern Store Management System

A modern desktop and web application for managing stores built with **Next.js**, **Electron**, **Supabase**, and **Tailwind CSS**.

## Features

- **Authentication**: Login/Signup with Google OAuth and email
- **Protected Routes**: Authentication middleware prevents unauthorized access
- **Dark Mode**: Full dark/light theme support
- **Offline Support**: Local storage with automatic Supabase sync when online
- **Inventory Management**: Products, Categories, Stock tracking
- **Sales Tracking**: Record and manage sales
- **Client Management**: Store and manage customer information
- **Invoices**: Generate and manage invoices
- **Debt Tracking**: Monitor customer debts and payments
- **Statistics**: View business metrics and reports
- **Desktop App**: Runs as Electron app for desktop deployment

## Project Structure

```
ms-shop-desktop/
├── src/
│   ├── components/         # Reusable React components
│   ├── lib/
│   │   ├── auth.ts        # Authentication utilities
│   │   ├── supabase.ts    # Supabase client & sync logic
│   │   └── storage.ts     # Local storage management
│   ├── pages/
│   │   ├── auth/          # Login, signup, callback pages
│   │   ├── dashboard.tsx  # Main dashboard
│   │   ├── products.tsx   # Products management
│   │   ├── clients.tsx    # Clients management
│   │   ├── sales.tsx      # Sales tracking
│   │   ├── invoices.tsx   # Invoice management
│   │   ├── debts.tsx      # Debt tracking
│   │   ├── stock.tsx      # Stock management
│   │   ├── statistics.tsx # Business analytics
│   │   ├── settings.tsx   # App settings
│   │   └── _app.tsx       # App wrapper
│   ├── store/
│   │   └── app.ts         # Zustand app state
│   ├── styles/
│   │   └── globals.css    # Global styles
│   └── types/
│       └── index.ts       # TypeScript types
├── electron/
│   ├── main.js            # Electron main process
│   └── preload.js         # Electron preload script
├── public/                # Static assets
├── database/              # Database schema files
├── middleware.ts          # Next.js authentication middleware
├── tsconfig.json          # TypeScript config
├── tailwind.config.js     # Tailwind config
├── next.config.js         # Next.js config
└── package.json           # Dependencies

## Installation

1. Clone the repository:
```bash
git clone <repo-url>
cd ms-shop-desktop
```

2. Install dependencies:
```bash
npm install --legacy-peer-deps
```

3. Set up environment variables:
```bash
cp .env.example .env.local
```

4. Add your Supabase credentials to `.env.local`:
```
NEXT_PUBLIC_SUPABASE_URL=https://your-project.supabase.co
NEXT_PUBLIC_SUPABASE_ANON_KEY=your-anon-key
```

## Running the App

### Development (Web)
```bash
npm run dev
```
Open http://localhost:3000

### Development (Electron Desktop)
```bash
npm run dev
```
This runs both Next.js dev server and Electron

### Build for Production
```bash
npm run build
npm run export
npm run electron
```

## Authentication

- **Google OAuth**: Configured through Supabase
- **Email/Password**: Demo authentication (for development)
- **Protected Pages**: Middleware checks for auth token before allowing access

### Protected Routes
- `/dashboard`
- `/products`
- `/clients`
- `/sales`
- `/invoices`
- `/debts`
- `/stock`
- `/statistics`
- `/settings`

### Public Routes
- `/` (Home)
- `/auth/login`
- `/auth/signup`
- `/auth/callback`

## Data Sync

The app uses a local-first approach:

1. **Offline**: All data stored in browser's localStorage
2. **Online**: Automatically syncs with Supabase
3. **Conflict Resolution**: Supabase handles merge conflicts
4. **Auto-sync**: Syncs every 30 seconds when online

## Database Schema

Tables managed by Supabase:
- `products` - Product inventory
- `clients` - Customer information
- `sales` - Sales transactions
- `invoices` - Invoice records
- `debts` - Customer debt tracking
- `categories` - Product categories
- `users` - User profiles

## Theme Support

- **Light Mode**: Clean white interface
- **Dark Mode**: Dark gray interface with reduced eye strain
- **Auto Toggle**: Button in header to switch themes
- **Persistent**: Theme preference saved to localStorage

## Technologies Used

- **Frontend**: Next.js 14, React 18, TypeScript
- **Styling**: Tailwind CSS
- **State Management**: Zustand
- **Icons**: Lucide React
- **Database**: Supabase (PostgreSQL)
- **Authentication**: Supabase Auth
- **Desktop**: Electron
- **Animations**: Framer Motion

## Configuration

### Next.js
- React Strict Mode enabled
- SWC minification enabled
- Tailwind CSS configured
- Dark mode support

### TypeScript
- Strict mode enabled
- Path aliases configured (`@/*`)
- Module resolution: bundler

### Tailwind CSS
- Dark mode class strategy
- Extended color palette
- Custom primary and secondary colors

## API Endpoints (Future)

The app currently uses client-side Supabase integration. API endpoints can be added:
```
/api/products
/api/clients
/api/sales
/api/invoices
/api/debts
/api/stats
```

## Contributing

1. Create a feature branch
2. Make your changes
3. Test thoroughly
4. Submit a pull request

## License

MIT

## Support

For issues and feature requests, please create an issue in the repository.
