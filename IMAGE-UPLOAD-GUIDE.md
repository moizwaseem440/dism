# 🎵 Song Image Upload Guide

## ✨ Features Enabled
- ✅ Song thumbnail upload in admin panel
- ✅ Images display in music library 
- ✅ Update images for existing songs
- ✅ Automatic fallback to 🎵 emoji if no image

## 📸 How to Add Song Images

### Method 1: Add New Song with Image
1. Login as **Admin** → Go to **Admin Panel** (⚙ icon)
2. Click **Music Manager** 
3. Click **+ Add Music** button
4. Fill in:
   - **Thumbnail Upload Zone** 🖼 — Click & select JPG/PNG (max 5MB)
   - Audio file (required)
   - Title, Artist ID, Genre ID, etc.
5. Click **💾 Save**
6. Image will display in music library ✓

### Method 2: Update Existing Song Image
1. Go to **Admin Panel** → **Music Manager**
2. Find the song in the table
3. Click **Edit** (✏ button)
4. Click **Cover Image** upload zone
5. Select image
6. Click **💾 Save**
7. Refresh music library to see updated image

## 📂 Image Requirements
- **Format**: JPG, PNG
- **Size**: Max 5 MB
- **Dimensions**: Recommended 300x300px or equal aspect ratio
- **Location**: Saved to `/public/uploads/images/`

## 🔍 Image Display
Images show:
- ✅ In Music Library list
- ✅ In Admin Dashboard thumbnails
- ✅ In trending lists (if enabled)

## 🎨 Test Images
To test with sample images:
1. Go to: `/public/uploads/images/`
2. Add PNG or JPG files with song names
3. Upload song records pointing to these images
4. Images will display automatically

## 🛠 Troubleshooting

**Image not showing?**
- Check if file exists: `/public/uploads/images/filename.png`
- Ensure file permissions allow web access
- Check browser console for 404 errors
- Clear browser cache

**Upload fails?**
- Check file size (max 5 MB)
- Verify file format (PNG, JPG only)
- Check `/public/uploads/images/` folder exists
- Ensure write permissions on folder

---

**Status**: ✅ Ready to use
**Last Updated**: 2024-04-13
