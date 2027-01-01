# Supabase Connection Debugging

## ✅ What We Know

### Network Status
- ✅ DNS Resolution: **Working** (resolves to 3.109.171.244, 3.111.225.200, 13.200.110.68)
- ✅ Port 5432: **Reachable** (TCP connection succeeds)
- ❌ Database Connection: **Timing out** (60+ seconds, then fails)

### Connection Details
```
Host: aws-1-ap-south-1.pooler.supabase.com
Port: 5432
Database: postgres
Username: postgres.pwwbocrcjkhlqzkxytks
SSL Mode: require
```

## 🔍 Check Supabase Dashboard

Go to: https://supabase.com/dashboard

### 1. Check if Database is Paused
- Navigate to your project
- Look for "Database" in the sidebar
- Check if it shows "Paused" status
- **If paused**: Click "Resume" or "Unpause"

### 2. Check Network Restrictions
- Go to **Settings** → **Database**
- Scroll to **Connection Pooling** section
- Check **"Allow connections from"** settings
- Options:
  - ✅ **Allow all connections** (for testing)
  - Or add your IP address: (Get it from https://whatismyipaddress.com/)

### 3. Verify Connection String
- Go to **Settings** → **Database**
- Look for **Connection string** section
- Compare with your `.env` settings
- Make sure you're using the **Connection pooling** (port 5432) string, not **Direct connection** (port 6543)

### 4. Check Database Usage
- Go to **Database** → **Usage**
- Check if you've hit any limits (Free tier restrictions)

## 🧪 Testing Methods

### Method 1: Using Laravel Tinker (Already tried - times out)
```bash
php artisan tinker --execute="DB::connection()->getPdo();"
```

### Method 2: Using PHP Script (Already tried - times out)
```bash
php test-supabase.php
```

### Method 3: Using Online Postgres Client
Try connecting from a web-based client:
- https://sqliteonline.com/ (supports PostgreSQL)
- Or use a desktop client like **DBeaver** or **pgAdmin**

## 🔧 Possible Solutions

### Solution 1: Unpause Database
If paused, unpause it in dashboard.

### Solution 2: Whitelist Your IP
Add your public IP to allowed connections.

### Solution 3: Use Direct Connection Instead
In `.env`, change:
```env
DB_HOST=aws-1-ap-south-1.pooler.supabase.com  # Pooler (port 5432)
DB_PORT=5432
```

To:
```env
DB_HOST=aws-0-ap-south-1.pooler.supabase.com  # Direct connection
DB_PORT=6543  # Different port for direct connection
```

### Solution 4: Increase Connection Timeout
Add to `config/database.php` in the `pgsql` connection:
```php
'options' => [
    PDO::ATTR_TIMEOUT => 10,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
],
```

### Solution 5: Switch to Transaction Mode
In Supabase dashboard, change pooler mode from **Session** to **Transaction** mode (faster, but some features limited).

## 📊 Current Workaround

**Using SQLite** (local database) until Supabase issue is resolved.

Your app is running successfully with SQLite at:
- Backend: http://127.0.0.1:8000
- Frontend: http://localhost:5174

## 🎯 Next Steps

1. **Check Supabase Dashboard** for pause status
2. **Whitelist your IP** or allow all connections (for testing)
3. **Try connecting again** after making changes:
   ```bash
   cd ~/Documents/Project-System/softdev/nextgen
   php test-supabase.php
   ```
4. If successful, update `.env` to use PostgreSQL again
5. Run migrations: `php artisan migrate`
6. Restart servers

## 💡 Note

Since TCP connection works but database times out, this is likely:
- **Most likely**: Database is paused (Supabase auto-pauses free tier after inactivity)
- **Likely**: IP not whitelisted
- **Unlikely**: Wrong credentials (would fail faster)
- **Unlikely**: Network firewall (TCP test succeeded)

**Check if your database is paused first!**
