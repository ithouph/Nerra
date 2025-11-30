# MS Shop - Onboarding Flow Guide

## User Journey

### Step 1: Sign Up
Users create an account with:
- Full Name
- Email Address
- Password

**After signup → Redirects to Onboarding**

---

### Step 2: Store Type Selection
Users select their type of store:

- **🛍️ Retail Store** - General retail business
- **🍔 Food & Beverage** - Restaurants, cafes, food shops
- **💊 Pharmacy** - Pharmaceutical store
- **📱 Electronics** - Electronics and gadgets
- **👔 Clothing Shop** - Apparel and clothing store

---

### Step 3: Invoice System Preference
Users choose between two workflows:

#### ✅ **WITH Invoice System**
- Professional invoices for every transaction
- Client MUST provide:
  - ✓ First Name
  - ✓ Last Name
  - ✓ Phone Number
- Features:
  - Track invoice status (Draft, Sent, Paid)
  - Generate customer receipts
  - Professional documentation
  - Better for B2B sales

#### ✅ **WITHOUT Invoice System**
- Fast direct sales (counter sales)
- No invoices required
- Can still track clients (optional)
- Features:
  - Quick transactions
  - Simpler workflow
  - Suitable for retail/small businesses
  - Direct payment at counter

---

## Database Impact

### Client Table Structure

**WITH Invoice System:**
```sql
- id (UUID)
- first_name (TEXT) -- REQUIRED
- last_name (TEXT) -- REQUIRED
- phone (TEXT) -- REQUIRED
- email (TEXT)
- address (TEXT)
```

**WITHOUT Invoice System:**
```sql
- All same fields but OPTIONAL
- Phone can be left blank
- Simpler data entry
```

### Sales Flow

**WITH Invoice System:**
1. Create client (first_name, last_name, phone required)
2. Create invoice
3. Add items to invoice
4. Record as sale (linked to invoice)
5. Track payment status

**WITHOUT Invoice System:**
1. Optional: Add quick client info
2. Add items directly to sale
3. Process payment immediately
4. Done - simple and fast

---

## Implementation Details

### Preferences Storage

Stored in **localStorage**:
```json
{
  "storeType": "retail",
  "invoiceEnabled": true,
  "setupDate": "2024-01-01T00:00:00Z"
}
```

Also saved to **Supabase** `profiles` table:
```sql
- store_type (TEXT)
- invoice_enabled (BOOLEAN)
```

### UI Adjustments Based on Preference

**Pages that change:**

| Page | Without Invoice | With Invoice |
|------|-----------------|--------------|
| Sales | Direct item entry | Requires invoice + client |
| Invoices | Hidden/Disabled | Full feature set |
| Clients | Optional | Required for invoices |
| Settings | Simple | Shows invoice options |

### State Management

Using Zustand store (`@/store/app.ts`):
```typescript
invoiceEnabled: boolean
storeType: StoreType
preferences: UserPreferences
```

---

## API Integration (When Using Supabase)

### Update Profile on Onboarding Complete:
```sql
UPDATE profiles 
SET store_type = 'retail', 
    invoice_enabled = true
WHERE id = auth.uid()
```

### Enforce in RLS Policies:
Clients table requires phone for invoice-enabled accounts:
```sql
CREATE POLICY enforce_client_phone
  ON clients FOR INSERT
  WITH CHECK (
    CASE 
      WHEN (SELECT invoice_enabled FROM profiles 
            WHERE id = auth.uid()) THEN phone IS NOT NULL
      ELSE true
    END
  )
```

---

## Testing Checklist

- [ ] Sign up new user
- [ ] See store type selection page
- [ ] Select a store type
- [ ] See invoice preference page
- [ ] Test both invoice options (enabled/disabled)
- [ ] Verify preferences saved to localStorage
- [ ] Verify preferences saved to Supabase
- [ ] Login again and verify preferences persist
- [ ] Check sales page respects invoice setting
- [ ] Check clients page respects invoice setting
- [ ] Dark mode works on onboarding pages

---

## Customization

### Add More Store Types

Edit `src/types/index.ts`:
```typescript
export const STORE_TYPES = [
  'retail',
  'food',
  'pharmacy',
  'electronics',
  'clothing',
  'your_new_type',  // Add here
] as const
```

Edit `src/pages/auth/onboarding.tsx`:
```typescript
const STORE_LABELS: Record<StoreType, ...> = {
  your_new_type: { name: 'Your Store', emoji: '🏪' },
}
```

### Customize Labels

Edit `STORE_LABELS` in `src/pages/auth/onboarding.tsx`:
```typescript
retail: { name: 'Your Custom Name', emoji: '🎯' }
```

---

## Future Enhancements

- [ ] Store type specific features/templates
- [ ] Custom invoice numbering format
- [ ] Receipt templates per store type
- [ ] Email invoice delivery
- [ ] Multi-currency support per store type
- [ ] Inventory management templates
- [ ] Recommended product categories by store type
