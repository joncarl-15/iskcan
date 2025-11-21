# Deploying to Render - Step by Step Guide

## ✅ Yes, your app WILL work on Render!

Your attendance tracker is compatible with Render because:
- ✅ Pure PHP application (no special server requirements)
- ✅ Uses MySQL (Render provides free MySQL)
- ✅ No persistent file storage needed (temp files work fine)
- ✅ HTTPS automatically provided (required for camera scanning)

## Step 1: Prepare Your Code

1. **Update `config.php`** - We'll use environment variables (see Step 3)

2. **Create a GitHub repository** (if you haven't):
   ```bash
   cd /opt/lampp/htdocs/Attendance
   git init
   git add .
   git commit -m "Initial commit"
   git branch -M main
   git remote add origin https://github.com/YOUR_USERNAME/attendance-tracker.git
   git push -u origin main
   ```

## Step 2: Create Database on Render

1. Go to [render.com](https://render.com) and sign up/login
2. Click **"New +"** → **"PostgreSQL"** (or MySQL if available)
3. Name it: `attendance-db`
4. Select **Free** plan
5. Click **"Create Database"**
6. **Copy the connection details** (you'll need them in Step 3)

## Step 3: Create Web Service

1. Click **"New +"** → **"Web Service"**
2. Connect your GitHub repository
3. Configure:
   - **Name**: `attendance-tracker`
   - **Environment**: `PHP`
   - **Build Command**: Leave empty (or `composer install` if you add composer.json)
   - **Start Command**: `php -S 0.0.0.0:$PORT`
   - **Plan**: Free

4. **Add Environment Variables**:
   ```
   DB_HOST=your-db-host.onrender.com
   DB_USERNAME=your-db-user
   DB_PASSWORD=your-db-password
   DB_NAME=your-db-name
   BASE_URL=https://your-app-name.onrender.com
   PHP_VERSION=8.2
   ```

5. Click **"Create Web Service"**

## Step 4: Import Database Schema

1. Once your database is running, go to your database dashboard
2. Click **"Connect"** → **"External Connection"**
3. Use a MySQL client (like MySQL Workbench, DBeaver, or phpMyAdmin) to connect
4. Import `database/schema.sql`

**OR** use Render's shell:
1. Go to your database → **"Shell"**
2. Run: `mysql -u your_user -p your_db_name < database/schema.sql`

## Step 5: Config is Already Updated! ✅

The `config.php` file now automatically:
- ✅ Reads environment variables on Render
- ✅ Falls back to local values for development
- ✅ Auto-detects HTTPS and base URL

**No code changes needed!** Just set the environment variables in Step 3.

## Step 6: Test Your Deployment

1. Wait for deployment to complete (2-5 minutes)
2. Visit your Render URL: `https://your-app-name.onrender.com`
3. **Test the scanner** - it should work because Render provides HTTPS!

## Important Notes

### Free Tier Limitations:
- ⚠️ **Spins down after 15 minutes of inactivity** - First request takes ~30 seconds to wake up
- ✅ **Unlimited requests** when active
- ✅ **Free SSL/HTTPS** (required for camera)

### If Scanner Doesn't Work:
1. Check browser console for errors
2. Ensure `BASE_URL` uses `https://` (not `http://`)
3. Verify camera permissions are granted
4. Test on mobile device (better camera support)

### Alternative: Use Railway (Better Free Tier)
- Railway gives $5/month credit (usually enough)
- Faster cold starts
- Better performance
- Similar setup process

## Troubleshooting

**Database connection fails?**
- Check environment variables are set correctly
- Verify database is running
- Check firewall rules (Render databases allow external connections)

**404 errors?**
- Check start command is: `php -S 0.0.0.0:$PORT`
- Verify all files are in the repository
- Check Render logs for errors

**Scanner not working?**
- Must use HTTPS (Render provides this automatically)
- Check browser console for camera permission errors
- Test on different browser/device

## Need Help?

- Render Docs: https://render.com/docs
- Render Community: https://community.render.com

