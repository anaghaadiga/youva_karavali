# Razorpay Integration Setup

## Environment Variables

Add these variables to your `.env` file:

```env
# Razorpay Configuration
RAZORPAY_KEY=your_razorpay_key_here
RAZORPAY_SECRET=your_razorpay_secret_here
RAZORPAY_WEBHOOK_SECRET=your_webhook_secret_here
```

## Installation

1. Install Razorpay PHP SDK:
```bash
composer require razorpay/razorpay
```

2. Get your Razorpay credentials:
   - Sign up at [Razorpay Dashboard](https://dashboard.razorpay.com/)
   - Go to Settings > API Keys
   - Copy your Key ID and Key Secret

3. Update your `.env` file with the credentials

## Testing

For testing, you can use Razorpay's test mode:
- Use test API keys from the Razorpay dashboard
- Test card numbers are available in Razorpay documentation

## Production

For production:
- Switch to live mode in Razorpay dashboard
- Update with live API keys
- Configure webhook in Razorpay Dashboard:
  - URL: https://your-domain.tld/api/webhooks/razorpay
  - Events: payment.failed (at minimum), payment.authorized/payment.captured if needed
  - Secret: use the same value as RAZORPAY_WEBHOOK_SECRET
