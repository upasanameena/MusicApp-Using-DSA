# Musicania - Setup & Execution Guide

## Prerequisites

1. **XAMPP/WAMP/LAMP** (or any PHP + MySQL server)
   - Download from: https://www.apachefriends.org/ (XAMPP)
   - Or use: WAMP (Windows), MAMP (Mac), or LAMP (Linux)

2. **Web Browser** (Chrome, Firefox, Edge, etc.)

3. **MySQL Database** (included with XAMPP/WAMP)

---

## Step-by-Step Setup Instructions

### Step 1: Install XAMPP/WAMP
- Download and install XAMPP from https://www.apachefriends.org/
- Make sure Apache and MySQL services are installed

### Step 2: Start Services
1. Open **XAMPP Control Panel** (or WAMP)
2. Start **Apache** server
3. Start **MySQL** server
4. Verify both are running (green indicators)

### Step 3: Configure MySQL Port (if needed)
- Your project uses port **4306** instead of default 3306
- **Option A**: Change MySQL port to 4306 in MySQL config
- **Option B**: Update port in `login.php` and `signup.php` to 3306 (default)

### Step 4: Create Database
1. Open browser and go to: `http://localhost/phpmyadmin`
2. Click on **SQL** tab
3. Copy and paste the contents of `database_setup.sql`
4. Click **Go** to execute
5. Verify database `musicania` and table `users` are created

**OR** use command line:
```bash
mysql -u root -p < database_setup.sql
```

### Step 5: Copy Project Files
1. Copy the entire `dsa` folder to:
   - **XAMPP**: `C:\xampp\htdocs\dsa`
   - **WAMP**: `C:\wamp64\www\dsa`
   - **Linux/Mac**: `/var/www/html/dsa` or `/Applications/XAMPP/htdocs/dsa`

### Step 6: Update Database Configuration (if needed)
If your MySQL port is **3306** (default), update these files:
- `dsa/login.php` - Change `$port = 4306;` to `$port = 3306;`
- `dsa/signup.php` - Change `$port = 4306;` to `$port = 3306;`

If MySQL has a password, update:
- `$username = "root";` to your MySQL username
- `$password = "";` to your MySQL password

---

## How to Run/Execute the Project

### Method 1: Using XAMPP/WAMP (Recommended)

1. **Start Services**:
   - Open XAMPP Control Panel
   - Start Apache
   - Start MySQL

2. **Open Browser**:
   - Go to: `http://localhost/dsa/homepage.html`
   - Or: `http://localhost/dsa/`

3. **Test the Application**:
   - Click on "Login/signup"
   - Create a new account
   - Login with your credentials
   - Browse and play music!

### Method 2: Using PHP Built-in Server

1. **Open Terminal/Command Prompt**:
   ```bash
   cd "C:\Users\DELL\Downloads\dsa 1\dsa"
   ```

2. **Start PHP Server**:
   ```bash
   php -S localhost:8000
   ```

3. **Open Browser**:
   - Go to: `http://localhost:8000/homepage.html`

**Note**: For this method, MySQL must be running separately.

---

## Testing Checklist

### ✅ Database Connection Test
1. Create a test user via signup page
2. Check if user appears in `phpmyadmin` → `musicania` → `users` table

### ✅ User Registration
- Go to: `http://localhost/dsa/signup.php`
- Fill all fields
- Password requirements:
  - More than 6 characters
  - At least one uppercase letter
  - At least one special character
- Submit and verify redirect to login page

### ✅ User Login
- Go to: `http://localhost/dsa/login.php`
- Enter registered credentials
- Should redirect to `playlist.html`

### ✅ Music Player Features
- Browse Bollywood/Hollywood songs
- Click on songs to add to playlist
- View playlist in `play.html`
- Test search functionality
- Test Spotify embed modal

---

## Troubleshooting

### Issue: "Connection failed" error
**Solution**: 
- Check MySQL is running
- Verify port number (4306 or 3306)
- Check username/password in PHP files

### Issue: "Database doesn't exist"
**Solution**: 
- Run `database_setup.sql` in phpMyAdmin
- Or create database manually:
  ```sql
  CREATE DATABASE musicania;
  ```

### Issue: Images/Backgrounds not loading
**Solution**: 
- Ensure all image files are in the `dsa` folder
- Check file paths in HTML/CSS

### Issue: Spotify embeds not working
**Solution**: 
- Check internet connection
- Spotify embeds require active internet

### Issue: Port 4306 not working
**Solution**: 
- Change port to 3306 in `login.php` and `signup.php`
- Or configure MySQL to use port 4306

---

## Project Structure
```
dsa/
├── homepage.html          # Landing page
├── signup.php            # User registration
├── login.php             # User login
├── playlist.html         # Main music player
├── bollywood.html        # Bollywood songs
├── hollywood.html        # Hollywood songs
├── play.html             # View playlists
├── about.html            # About page
├── logout.html           # Logout page
├── database_setup.sql    # Database creation script
└── [image files]         # Background images, etc.
```

---

## Quick Start Commands

**Windows (XAMPP)**:
```cmd
# Start XAMPP services
# Then open: http://localhost/dsa/homepage.html
```

**Linux/Mac**:
```bash
cd /path/to/dsa
php -S localhost:8000
# Then open: http://localhost:8000/homepage.html
```

---

## Default Access
- **Homepage**: `http://localhost/dsa/homepage.html`
- **Signup**: `http://localhost/dsa/signup.php`
- **Login**: `http://localhost/dsa/login.php`
- **Music Player**: `http://localhost/dsa/playlist.html`

---

**Happy Listening! 🎵**

