# 🎵 Musicania - Music Streaming Web Application

A full-stack music streaming web application built with HTML, CSS, JavaScript, PHP, and MySQL. Features user authentication, playlist management, and Spotify integration.

## ✨ Features

- 🔐 **User Authentication**: Secure signup and login with password hashing
- 🎶 **Music Streaming**: Browse Bollywood and Hollywood songs
- 📋 **Playlist Management**: Create and manage personal playlists
- 🔍 **Search Functionality**: Search songs by title or artist
- 🎧 **Spotify Integration**: Embedded Spotify player for music playback
- 📱 **Responsive Design**: Modern UI with animations and gradients
- 💾 **Local Storage**: Client-side playlist persistence

## 🛠️ Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript (ES6)
- **Backend**: PHP 7.4+
- **Database**: MySQL (Port 4306/3306)
- **External APIs**: Spotify Embed API
- **Icons**: Font Awesome

## 📋 Prerequisites

- XAMPP/WAMP/LAMP (Apache + MySQL)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Modern web browser

## 🚀 Quick Start

### 1. Clone the Repository
```bash
git clone https://github.com/upasanameena/music-app-using-dsa.git
cd music-app-using-dsa
```

### 2. Setup Database
1. Start Apache and MySQL in XAMPP/WAMP
2. Open phpMyAdmin: `http://localhost/phpmyadmin`
3. Import `database_setup.sql` or run the SQL commands
4. Database will be created: `musicania`

### 3. Configure Database Connection
Update port in `login.php` and `signup.php` if needed:
- Default MySQL port: 3306
- Current setting: 4306

### 4. Run the Application
- Open browser: `http://localhost/music-app-using-dsa/homepage.html`
- Or: `http://localhost/music-app-using-dsa/`

## 📁 Project Structure

```
music-app-using-dsa/
├── homepage.html          # Landing page
├── signup.php            # User registration
├── login.php             # User authentication
├── playlist.html         # Main music player
├── bollywood.html        # Bollywood songs
├── hollywood.html        # Hollywood songs
├── play.html             # View playlists
├── about.html            # About page
├── logout.html           # Logout page
├── database_setup.sql    # Database schema
├── test_connection.php   # Database connection tester
└── README.md             # This file
```

## 🔧 Configuration

### Database Settings
Edit `login.php` and `signup.php`:
```php
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "musicania";
$port = 4306; // Change to 3306 for default MySQL
```

## 🧪 Testing

1. **Database Connection**: `http://localhost/music-app-using-dsa/test_connection.php`
2. **User Registration**: Test signup with valid credentials
3. **User Login**: Verify authentication flow
4. **Playlist Features**: Add songs, view playlists, search

## 📝 Features in Detail

### User Authentication
- Password validation (uppercase, special characters, length)
- Email validation
- Username uniqueness check
- Secure password hashing (bcrypt)
- Session management

### Music Player
- Browse songs by category (Bollywood/Hollywood)
- Add songs to playlist
- Search functionality
- Play/Pause/Next/Prev controls
- Shuffle mode
- Spotify embed integration

### Playlist Management
- Create custom playlists
- Save playlists using localStorage
- View saved playlists
- Persistent storage across sessions

## 🐛 Troubleshooting

| Issue | Solution |
|-------|----------|
| Connection failed | Check MySQL is running, verify port |
| Database error | Run `database_setup.sql` |
| Images not loading | Verify image files are in project folder |
| Spotify not working | Check internet connection |

## 📚 Documentation

- See `README_SETUP.md` for detailed setup instructions
- Database schema: `database_setup.sql`

## 👤 Author

**Upasana Meena**
- GitHub: [@upasanameena](https://github.com/upasanameena)

## 📄 License

This project is open source and available for educational purposes.

## 🙏 Acknowledgments

- Spotify for embed API
- Font Awesome for icons
- All the artists whose music is featured

---

**Made with ❤️ for music lovers**

