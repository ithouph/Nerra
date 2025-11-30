# Supabase Setup Guide for MS Shop

## Step 1: Create a Supabase Project

1. Go to https://supabase.com
2. Sign up or log in
3. Click "New Project"
4. Fill in the details:
   - **Project Name**: ms-shop
   - **Database Password**: Create a strong password (save this!)
   - **Region**: Select closest to you
5. Click "Create new project" (wait 2-3 minutes for setup)

## Step 2: Run the Database Schema

1. In your Supabase dashboard, click **SQL Editor** (left sidebar)
2. Click **New Query**
3. Copy ALL the contents from `database/schema.sql`
4. Paste it into the SQL editor
5. Click **Run** (execute the entire schema)
6. You should see "Success" messages

## Step 3: Get Your API Keys

1. In Supabase dashboard, click **Settings** (left sidebar)
2. Click **API**
3. You'll see:
   - **Project URL** (starts with https://your-project.supabase.co)
   - **Anon Key** (public key for frontend)
   - **Service Role Key** (secret key for backend - keep private!)

## Step 4: Add Keys to Your Project

1. Create a file `.env.local` in your project root:

```env
NEXT_PUBLIC_SUPABASE_URL=https://your-project.supabase.co
NEXT_PUBLIC_SUPABASE_ANON_KEY=eyJ...your-anon-key...
```

2. Replace:
   - `your-project` with your actual project ID
   - `your-anon-key` with the Anon Key from Supabase

## Step 5: Configure Google OAuth (Optional)

To enable Google sign-in:

1. In Supabase, go **Authentication** (left sidebar)
2. Click **Providers**
3. Click **Google**
4. Add your Google OAuth credentials:
   - Get them from https://console.cloud.google.com
   - Create OAuth 2.0 credentials
   - Add callback URL: `https://your-project.supabase.co/auth/v1/callback?provider=google`

## Step 6: Enable Email/Password Auth

1. In **Authentication > Providers**
2. Make sure **Email** is enabled (default)
3. Disable "Confirm email" for development (optional)

## Step 7: Test the Connection

1. Run: `npm run dev`
2. Try signing up at http://localhost:5000/auth/signup
3. You should see your user in **Authentication > Users** in Supabase

## Database Tables

Your schema includes:

- **profiles**: User profiles (extends Supabase auth)
- **products**: Product inventory
- **clients**: Customer information
- **sales**: Sales transactions
- **sale_items**: Items in each sale
- **invoices**: Invoice records
- **invoice_items**: Items in invoices
- **debts**: Customer debt tracking
- **stock_movements**: Inventory movements
- **categories**: Product categories

## Security Notes

- **RLS (Row Level Security)** is enabled - users only see their own data
- **Anon Key** is safe to use in frontend (limited access)
- **Service Role Key** is secret - use only in backend/API routes
- Never commit `.env.local` to git (it's in .gitignore)

## Troubleshooting

### Connection refused?
- Check your URL in `.env.local`
- Make sure Supabase project is active
- Check your internet connection

### Auth not working?
- Make sure Email provider is enabled in Supabase
- Check callback URL matches your domain
- Clear browser cookies and try again

### Data not syncing?
- Check RLS policies allow your user ID
- Verify auth token is being sent
- Check browser console for errors

## Frontend API Usage

```typescript
import { supabase } from '@/lib/supabase'

// Get products
const { data } = await supabase
  .from('products')
  .select('*')
  .eq('user_id', userId)

// Insert product
await supabase
  .from('products')
  .insert([{ name, category, price, quantity, user_id: userId }])

// Update product
await supabase
  .from('products')
  .update({ name, price })
  .eq('id', productId)

// Delete product
await supabase
  .from('products')
  .delete()
  .eq('id', productId)
```

## Next Steps

1. Install dependencies: `npm install --legacy-peer-deps`
2. Set up `.env.local` with your keys
3. Run `npm run dev`
4. Sign up and start using the app!

Happy managing! 🚀
