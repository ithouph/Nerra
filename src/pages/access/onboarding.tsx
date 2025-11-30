import { useState } from 'react'
import { useRouter } from 'next/router'
import { useAppStore } from '@/hooks/useAppStore'
import { AuthContainer } from '@/ui/AuthContainer'
import { STORE_TYPES, StoreType } from '@/types/models'
import { ChevronRight, Loader2 } from 'lucide-react'
import { motion } from 'framer-motion'

const STORE_LABELS: Record<StoreType, { name: string; emoji: string }> = {
  retail: { name: 'Retail Store', emoji: '🛍️' },
  food: { name: 'Food & Beverage', emoji: '🍔' },
  pharmacy: { name: 'Pharmacy', emoji: '💊' },
  electronics: { name: 'Electronics', emoji: '📱' },
  clothing: { name: 'Clothing Shop', emoji: '👔' },
}

export default function OnboardingPage() {
  const router = useRouter()
  const { theme, setStoreType, setInvoiceEnabled, setPreferences } = useAppStore()
  const [step, setStep] = useState(1)
  const [selectedStore, setSelectedStore] = useState<StoreType | null>(null)
  const [invoicePreference, setInvoicePreference] = useState<boolean | null>(null)
  const [loading, setLoading] = useState(false)

  const handleStoreSelect = (store: StoreType) => {
    setSelectedStore(store)
  }

  const handleNext = () => {
    if (step === 1 && selectedStore) {
      setStep(2)
    }
  }

  const handleInvoiceSelect = (enabled: boolean) => {
    setInvoicePreference(enabled)
  }

  const handleComplete = async () => {
    if (selectedStore && invoicePreference !== null) {
      setLoading(true)

      // Save preferences
      setStoreType(selectedStore)
      setInvoiceEnabled(invoicePreference)
      setPreferences({
        storeType: selectedStore,
        invoiceEnabled: invoicePreference,
        storeSetup: true,
      })

      // Save to localStorage
      localStorage.setItem(
        'store-preferences',
        JSON.stringify({
          storeType: selectedStore,
          invoiceEnabled: invoicePreference,
          setupDate: new Date().toISOString(),
        })
      )

      // Redirect to dashboard
      setTimeout(() => {
        router.push('/dashboard')
      }, 500)
    }
  }

  return (
    <AuthContainer>
      <div className="w-full max-w-2xl">
        {/* Header */}
        <div className="text-center mb-8">
          <h1 className="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-2">
            Welcome to Nerra
          </h1>
          <p className={`${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
            {step === 1 ? 'Select your store type' : 'Choose your invoice preference'}
          </p>
        </div>

        {/* Step Indicator */}
        <div className="flex gap-4 mb-8">
          <div className={`flex-1 h-2 rounded-full transition ${step >= 1 ? 'bg-blue-600' : 'bg-gray-300'}`} />
          <div className={`flex-1 h-2 rounded-full transition ${step >= 2 ? 'bg-blue-600' : 'bg-gray-300'}`} />
        </div>

        {/* Step 1: Store Type Selection */}
        {step === 1 && (
          <motion.div
            initial={{ opacity: 0, x: 20 }}
            animate={{ opacity: 1, x: 0 }}
            exit={{ opacity: 0, x: -20 }}
            className={`rounded-2xl shadow-2xl p-8 ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'}`}
          >
            <h2 className="text-2xl font-bold mb-6">What type of store do you operate?</h2>
            <div className="grid grid-cols-2 gap-4 mb-6">
              {Array.from(STORE_TYPES).map((type) => (
                <button
                  key={type}
                  onClick={() => handleStoreSelect(type)}
                  className={`p-6 rounded-xl transition transform hover:scale-105 ${
                    selectedStore === type
                      ? 'ring-2 ring-blue-600 bg-blue-50 dark:bg-blue-900'
                      : `${theme === 'dark' ? 'bg-gray-700 hover:bg-gray-600' : 'bg-gray-100 hover:bg-gray-200'}`
                  }`}
                >
                  <div className="text-4xl mb-3">{STORE_LABELS[type].emoji}</div>
                  <p className="font-semibold">{STORE_LABELS[type].name}</p>
                </button>
              ))}
            </div>

            <button
              onClick={handleNext}
              disabled={!selectedStore}
              className="w-full py-3 px-4 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition flex items-center justify-center gap-2 disabled:opacity-50"
            >
              Continue
              <ChevronRight size={20} />
            </button>
          </motion.div>
        )}

        {/* Step 2: Invoice Preference */}
        {step === 2 && (
          <motion.div
            initial={{ opacity: 0, x: 20 }}
            animate={{ opacity: 1, x: 0 }}
            exit={{ opacity: 0, x: -20 }}
            className={`rounded-2xl shadow-2xl p-8 ${theme === 'dark' ? 'bg-gray-800' : 'bg-white'}`}
          >
            <h2 className="text-2xl font-bold mb-2">Do you want to use the invoice system?</h2>
            <p className={`mb-8 text-sm ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
              This determines how you'll process sales
            </p>

            <div className="space-y-4 mb-8">
              {/* With Invoice */}
              <button
                onClick={() => handleInvoiceSelect(true)}
                className={`w-full p-6 rounded-xl text-left transition border-2 ${
                  invoicePreference === true
                    ? 'border-blue-600 ring-2 ring-blue-600'
                    : `border-gray-300 dark:border-gray-700 ${
                        theme === 'dark' ? 'hover:bg-gray-700' : 'hover:bg-gray-50'
                      }`
                }`}
              >
                <div className="flex items-start gap-4">
                  <div className="text-3xl">[NOTEBOOK]</div>
                  <div>
                    <h3 className="font-bold text-lg mb-2">With Invoice System</h3>
                    <ul className={`text-sm space-y-1 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
                      <li>✓ Create professional invoices</li>
                      <li>✓ Client requires: First name, Last name, Phone</li>
                      <li>✓ Track invoice status (Draft, Sent, Paid)</li>
                      <li>✓ Generate receipts for customers</li>
                    </ul>
                  </div>
                </div>
              </button>

              {/* Without Invoice */}
              <button
                onClick={() => handleInvoiceSelect(false)}
                className={`w-full p-6 rounded-xl text-left transition border-2 ${
                  invoicePreference === false
                    ? 'border-purple-600 ring-2 ring-purple-600'
                    : `border-gray-300 dark:border-gray-700 ${
                        theme === 'dark' ? 'hover:bg-gray-700' : 'hover:bg-gray-50'
                      }`
                }`}
              >
                <div className="flex items-start gap-4">
                  <div className="text-3xl">⚡</div>
                  <div>
                    <h3 className="font-bold text-lg mb-2">Without Invoice System</h3>
                    <ul className={`text-sm space-y-1 ${theme === 'dark' ? 'text-gray-400' : 'text-gray-600'}`}>
                      <li>✓ Fast direct sales (no invoices needed)</li>
                      <li>✓ Simpler workflow for quick transactions</li>
                      <li>✓ Can still track clients if needed</li>
                      <li>✓ Perfect for counter sales or small businesses</li>
                    </ul>
                  </div>
                </div>
              </button>
            </div>

            <div className="flex gap-4">
              <button
                onClick={() => setStep(1)}
                className={`flex-1 py-3 px-4 rounded-lg font-semibold transition ${
                  theme === 'dark'
                    ? 'bg-gray-700 hover:bg-gray-600 text-white'
                    : 'bg-gray-200 hover:bg-gray-300 text-gray-900'
                }`}
              >
                Back
              </button>
              <button
                onClick={handleComplete}
                disabled={invoicePreference === null || loading}
                className="flex-1 py-3 px-4 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition flex items-center justify-center gap-2 disabled:opacity-50"
              >
                {loading ? (
                  <>
                    <Loader2 size={20} className="animate-spin" />
                    Setting up...
                  </>
                ) : (
                  <>
                    Complete Setup
                    <ChevronRight size={20} />
                  </>
                )}
              </button>
            </div>
          </motion.div>
        )}
      </div>
    </AuthContainer>
  )
}
