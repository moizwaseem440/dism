# Music Download with Payment System - Setup Guide

## Overview
Added a complete download system where users can purchase and download music through an integrated payment portal.

## Features Implemented

### 1. **Frontend Components**
- ✅ Download button (⬇) on each music list item
- ✅ Payment modal with 4 payment methods:
  - Credit/Debit Card
  - Jazz Cash
  - EasyPaisa
  - PayPal
- ✅ Track info display in payment modal
- ✅ Pricing display (99 PKR)
- ✅ Security message

### 2. **JavaScript Functions**
Added to `public/js/app.js`:

```javascript
initiateDownload(trackId, title, artist)
  - Opens payment modal
  - Stores track info
  - Requires user login

closePaymentModal()
  - Closes the payment dialog
  - Clears pending download

processPayment()
  - Gets selected payment method
  - Calls backend to save download record
  - Triggers file download on success
  - Shows success/error toast

triggerDownload(trackId, title)
  - Creates temporary download link
  - Triggers browser download
  - Shows completion toast
```

### 3. **Backend API Endpoints**

#### POST /downloads
**Save download record after payment**

Request:
```json
{
  "music_id": 123,
  "payment_method": "card",
  "amount": 99,
  "status": "completed"
}
```

Response:
```json
{
  "status": "ok",
  "data": {
    "id": 1,
    "music_id": 123,
    "status": "completed",
    "message": "Download saved successfully"
  }
}
```

#### GET /downloads
**List user's downloads**

Response:
```json
{
  "status": "ok",
  "data": {
    "items": [
      {
        "id": 1,
        "user_id": 5,
        "music_id": 123,
        "payment_method": "card",
        "amount": "99.00",
        "status": "completed",
        "title": "Song Name",
        "artist": "Artist Name",
        "downloaded_at": "2024-04-13 10:30:00"
      }
    ]
  }
}
```

### 4. **Database Table**

New `downloads` table with:
- User & music relationships
- Payment method tracking
- Transaction status (pending, completed, failed, refunded)
- Download timestamps
- Foreign key constraints

### 5. **Music List Integration**

Updated button handlers:
```html
<button onclick="App.initiateDownload(id, title, artist)">⬇</button>
```

## Setup Instructions

### Step 1: Import Updated Database
Run the updated `database/sound_platform.sql` to create the `downloads` table:

```sql
-- Recreates database with new downloads table
mysql -u root sound_platform < database/sound_platform.sql
```

Or manually import in phpMyAdmin/Adminer

### Step 2: Get Payment Gateway Ready
Contact payment providers for:
- Stripe (card processing)
- JazzCash API credentials
- EasyPaisa API credentials
- PayPal integration

**For demo/testing**: System currently accepts all payment methods without real processing

### Step 3: Configure Download Path
Edit `public/js/app.js` line in `triggerDownload()`:
```javascript
link.href = `/public/uploads/music/track-${trackId}.mp3`;
```

Ensure music files exist at:
- `/public/uploads/music/track-123.mp3`
- `/public/uploads/music/track-124.mp3`
- etc.

### Step 4: Test the Flow

1. **Login to application**
   - User: `admin@soundplatform.com`
   - Pass: `Admin@1234`

2. **Navigate to Music Library**
   - Click the Music menu
   - View music list items

3. **Click Download Button** (⬇)
   - Payment modal opens
   - Shows track info and price

4. **Select Payment Method**
   - Choose from 4 options

5. **Click "Confirm Payment"**
   - Backend saves download record
   - File download triggers
   - Success toast shown

6. **Verify Database**
   - `downloads` table should have new record
   - User ID, music ID, payment method logged

## File Changes Summary

| File | Changes |
|------|---------|
| `index.html` | Added payment modal markup |
| `public/js/app.js` | Added 4 download functions |
| `backend/index.php` | Added route & 2 handler functions |
| `database/sound_platform.sql` | Added downloads table schema |

## API Response Examples

### Success Flow
```
1. User clicks download → initiateDownload()
2. Payment modal opens → showModal()
3. User selects method & pays → processPayment()
4. API saves record → /downloads POST returns id
5. Browser downloads file → triggerDownload()
6. Toast: "Payment successful! Downloading..."
7. DB record visible in /downloads GET
```

### Error Handling
- Login required: "Login to download music"
- Missing track: 404 from backend
- Payment failed: "Payment failed. Try again."
- Download error: "Download error: [message]"

## Security Considerations

- ✅ JWT authentication required for all download endpoints
- ✅ User can only see their own downloads
- ✅ Payment method validated on backend
- ✅ Database constraints prevent orphaned records
- ⚠️ Real payment processing needs SSL/TLS
- ⚠️ Implement PCI compliance for card storage

## Future Enhancements

- Real payment gateway integration
- Email receipt sending
- Download speed limiting
- DRM/watermarking
- Refund processing
- Revenue analytics
- Multi-format downloads (MP3, FLAC, WAV)

## Troubleshooting

**Q: Payment modal not opening?**
- A: Check browser console for errors
- Ensure user is logged in

**Q: Download not starting?**
- A: Verify file exists at path
- Check browser download folder
- Check browser console for CORS errors

**Q: Database errors?**
- A: Run updated SQL schema
- Check MySQL user permissions
- Verify foreign key relationships

## Contact & Support
For questions about implementation, check:
- `backend/index.php` - API implementation
- `public/js/app.js` - Frontend logic
- `database/sound_platform.sql` - DB schema
