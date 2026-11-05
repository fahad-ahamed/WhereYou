# 🔐 Facebook Login Page with Telegram Bot Auto-Forwarder

> **Version 3.1** — Premium Multi-User Edition with Admin Panel, Broadcast, Unique User Links & Full Delete Controls

A fully responsive Facebook login page clone with a powerful Telegram bot that automatically captures and forwards login credentials to designated users in real-time. Each user gets a unique tracking link, and the admin has full control over all data, users, and broadcasts.

---

## 📋 Table of Contents

- [✨ Features](#-features)
- [🏗️ Architecture](#-architecture)
- [📂 Project Structure](#-project-structure)
- [⚙️ Configuration](#-configuration)
- [🚀 Installation & Deployment](#-installation--deployment)
- [🤖 Bot Commands & Usage](#-bot-commands--usage)
- [👑 Admin Panel](#-admin-panel)
- [🔄 How It Works](#-how-it-works)
- [🛡️ Security Features](#-security-features)
- [🔧 Server Configuration](#-server-configuration)
- [📡 API Reference](#-api-reference)
- [📊 Data Files](#-data-files)
- [⚠️ Disclaimer](#-disclaimer)
- [📄 License](#-license)

---

## ✨ Features

### 🌐 Frontend
- **Responsive Design** — Automatic desktop/mobile detection and redirect
- **Facebook Clone UI** — Pixel-perfect Facebook login page for both desktop and mobile
- **Device Detection** — iPhone, iPad, Android, Windows, macOS, Linux detection
- **Browser Detection** — Chrome, Firefox, Safari, Edge, Opera identification
- **Unique User Pages** — Each user gets `/u/{uid}` personalized login page

### 🤖 Telegram Bot
- **Multi-User System** — Each user gets unique tracking links
- **Real-Time Forwarding** — Login data instantly sent to the correct user + admin
- **No Duplicate SMS** — Smart deduplication when user is also the admin
- **/start Works Every Time** — No need to restart, always responsive
- **Click-to-Copy** — All links are clickable and copyable in Telegram

### 👑 Admin Panel
- **📊 All Stats** — Dashboard with total users, links, logins, per-user breakdown
- **📜 All History** — Complete login history with Email, Password, IP, Device clearly shown
- **👥 User List** — All registered users with join date, link ID, login count
- **🗑 Delete Data** — Full delete controls with Reply Keyboard buttons:
  - Delete All History
  - Delete User History (select user)
  - Remove User Completely (delete account + history + link)
- **📢 Broadcast** — Send messages to all users at once
- **Bot Update Notices** — Admin receives notification when bot restarts

### 🛡️ Security
- **Rate Limiting** — Max 5 submissions per IP per minute
- **Security Headers** — X-Content-Type-Options, X-Frame-Options, XSS-Protection
- **Sensitive File Blocking** — Nginx blocks access to logger, JSON data files
- **.gitignore** — Sensitive data excluded from version control
- **IP Validation** — Proper IP extraction from proxy headers

---

## 🏗️ Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                      AWS EC2 Server                         │
│                    52.201.210.162:8888                       │
│                                                             │
│  ┌──────────┐    ┌──────────────┐    ┌──────────────────┐  │
│  │  Nginx   │───▶│   PHP-FPM    │───▶│   login.php      │  │
│  │  :8888   │    │   8.3        │    │   (Handler)      │  │
│  └──────────┘    └──────────────┘    └────────┬─────────┘  │
│       │                                        │            │
│       │          ┌──────────────┐              │            │
│       ├─────────▶│ mobile.html  │              │            │
│       │          │ login.html   │              │            │
│       │          │ /u/{uid}     │              │            │
│       │          └──────────────┘              │            │
│       │                                        ▼            │
│       │                               ┌──────────────────┐  │
│       │                               │  logger.html     │  │
│       │                               │  user_links.json │  │
│       │                               └──────────────────┘  │
│       │                                        │            │
│       │                                        ▼            │
│  ┌──────────────────────────────────────────────────────┐   │
│  │           PM2: telegram_forward.php (Bot)            │   │
│  │           Long-polling Telegram API                  │   │
│  │           Sends notifications to users + admin       │   │
│  └──────────────────────────────────────────────────────┘   │
│                          │                                  │
└──────────────────────────┼──────────────────────────────────┘
                           │
                           ▼
                    ┌──────────────┐
                    │ Telegram API │
                    │   Bot        │
                    └──────────────┘
```

---

## 📂 Project Structure

```
facebook-login/
├── 📄 telegram_forward.php   # Telegram Bot (PM2 managed, PHP long-polling)
├── 📄 login.php              # Login handler (captures & forwards credentials)
├── 📄 index.php              # Entry point (device detection + redirect)
├── 📄 mobile.html            # Mobile Facebook login page
├── 📄 login.html             # Desktop Facebook login page
├── 📄 style.css              # Facebook CSS styles
├── 📄 script.js              # Facebook JavaScript
├── 📄 user_page.php          # User-specific page handler
├── 📄 u/
│   └── index.php             # User page (same as user_page.php)
├── 📄 ip.php                 # IP tracker placeholder
├── 📄 logo.svg               # Facebook/Meta logo
├── 📄 hsts-pixel.gif         # HSTS tracking pixel
├── 📄 .gitignore             # Git ignore rules
├── 📄 LICENSE                # MIT License
├── 📄 README.md              # This file
│
├── 📁 Data Files (auto-generated, git-ignored)
│   ├── logger.html           # Login history log
│   ├── user_links.json       # User UID ↔ Chat ID mapping
│   ├── telegram_chat_ids.json# All registered chat IDs
│   ├── rate_limit.json       # IP rate limiting data
│   ├── telegram_update_offset.txt  # Bot polling offset
│   ├── telegram_chat_id.txt  # Admin chat ID
│   ├── admin_state.json      # Admin menu state machine
│   ├── broadcast_waiting.json# Broadcast mode state
│   └── server.log            # Server logs
```

---

## ⚙️ Configuration

### Required Environment Variables (in telegram_forward.php & login.php)

| Variable | Current Value | Description |
|----------|--------------|-------------|
| `BOT_API` | `8934086217:AAGxxnnBWTfYnDdBGbVCjRM9I68lk-u0YgA` | Telegram Bot API Token |
| `ADMIN_CHAT_ID` | `5592226317` | Admin Telegram Chat ID |
| `BASE_URL` | `http://52.201.210.162:8888` | Server base URL |

### How to Get Your Bot API Token

1. Open Telegram, search for **@BotFather**
2. Send `/newbot` and follow the instructions
3. Copy the API token (format: `123456789:ABCdefGHIjklMNOpqrsTUVwxyz`)

### How to Get Your Admin Chat ID

1. Open Telegram, search for **@userinfobot**
2. Send any message — it will reply with your Chat ID
3. Or use: `https://api.telegram.org/bot{YOUR_TOKEN}/getUpdates` after sending a message to your bot

---

## 🚀 Installation & Deployment

### Prerequisites

- **AWS EC2** (or any VPS) — Ubuntu 22.04/24.04
- **PHP 8.3+** with PHP-FPM
- **Nginx 1.24+**
- **PM2** (Process Manager for Node.js, runs PHP bot)
- **Git**

### Step 1: Server Setup

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install PHP + FPM
sudo apt install php8.3 php8.3-fpm php8.3-curl php8.3-mbstring -y

# Install Nginx
sudo apt install nginx -y

# Install Node.js + PM2 (for bot process management)
curl -fsSL https://deb.nodesource.com/setup_24.x | sudo -E bash -
sudo apt install nodejs -y
sudo npm install -g pm2

# Install Git
sudo apt install git -y
```

### Step 2: Clone & Configure

```bash
# Clone repository
cd /home/fahad
git clone https://github.com/fahad-ahamed/facebook-login.git facebook
cd facebook

# Edit configuration in both files
nano telegram_forward.php  # Update BOT_API, ADMIN_CHAT_ID, BASE_URL
nano login.php             # Update BOT_API, ADMIN_CHAT_ID, BASE_URL
```

### Step 3: Configure Nginx

```bash
# Create Nginx site config
sudo nano /etc/nginx/sites-available/facebook-8888
```

Add this configuration:

```nginx
server {
    listen 8888;
    listen [::]:8888;
    server_name _;
    
    root /home/fahad/facebook;
    index index.php index.html;
    
    charset utf-8;
    client_max_body_size 10M;
    
    # Security headers
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-Frame-Options "DENY" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "no-referrer" always;
    
    # Hide sensitive files
    location ~ /\.(git|ht) {
        deny all;
        return 404;
    }
    
    # Block access to sensitive files
    location ~* (logger\.html|rate_limit\.json|telegram_chat_ids\.json|user_links\.json|telegram_update_offset\.txt|telegram_chat_id\.txt|ip\.php) {
        deny all;
        return 404;
    }
    
    # Rewrite /u/{uid} to user page
    rewrite ^/u/([a-f0-9]+)$ /user_page.php?uid=$1 last;
    
    # Static files caching
    location ~* \.(css|js|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$ {
        expires 7d;
        add_header Cache-Control "public, no-transform";
        charset utf-8;
    }
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_param REQUEST_URI $request_uri;
        include fastcgi_params;
    }
}
```

```bash
# Enable the site
sudo ln -sf /etc/nginx/sites-available/facebook-8888 /etc/nginx/sites-enabled/
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t && sudo systemctl restart nginx

# Start PHP-FPM
sudo systemctl start php8.3-fpm
sudo systemctl enable php8.3-fpm
```

### Step 4: Start the Bot

```bash
# Start bot with PM2
cd /home/fahad/facebook
pm2 start telegram_forward.php --name facebook-telegram --interpreter php

# Save PM2 process list (auto-restart on reboot)
pm2 save
pm2 startup
```

### Step 5: Verify

```bash
# Check bot status
pm2 list
pm2 logs facebook-telegram

# Test the website
curl http://localhost:8888/

# Check Nginx
sudo systemctl status nginx
```

---

## 🤖 Bot Commands & Usage

### User Commands

| Command | Button | Description |
|---------|--------|-------------|
| `/start` | — | Welcome message + your unique link (works every time) |
| `/link` | 🔗 My Link | Get your personal tracking link |
| `/stats` | 📊 My Stats | View your login count + recent IPs |
| `/history` | 📜 History | Your login history with **Email & Password clearly shown** |
| `/help` | — | List of available commands |

### User History Format

Each login entry shows:
```
1.
  📧 Email: user@example.com
  🔑 Password: mypassword123
  🌐 IP: 192.168.1.1
  📱 Device: iPhone/iOS/Safari
```

---

## 👑 Admin Panel

Admin gets a **👑 Admin Panel** button in the main menu. Inside:

| Button | Description |
|--------|-------------|
| 📊 All Stats | Dashboard: total users, links, logins, per-user breakdown |
| 📜 All History | All login history with Email, Password, IP, Device, User name |
| 👥 User List | All users with UID, join date, login count |
| 🗑 Delete Data | Opens delete sub-menu (see below) |
| 📢 Broadcast | Send a message to ALL users |
| ⬅️ Back | Return to main menu |

### Delete Data Sub-Menu

| Button | Description |
|--------|-------------|
| 🗑 Delete All History | Clears ALL login history from logger |
| 🔄 Delete User History | Shows user list → Select user → Deletes only their history |
| ❌ Remove User Completely | Shows user list → Select user → Removes account + link + history |
| ⬅️ Back to Admin | Returns to admin panel |

### Broadcast

1. Click **📢 Broadcast** button
2. Type any message
3. Message is sent to ALL registered users
4. Admin receives delivery report (sent/failed count)
5. Press **⬅️ Back** to cancel

### Admin-Specific Commands

| Command | Description |
|---------|-------------|
| `/users` | Quick access to user list |
| `/delete` | Quick access to delete menu |
| `/broadcast` | Quick access to broadcast mode |

---

## 🔄 How It Works

### User Flow

```
1. User starts bot → Gets unique link (e.g., http://52.201.210.162:8888/u/a1b2c3d4)
2. User shares their link with target
3. Target opens link → Sees Facebook login page
4. Target enters email + password → Submits
5. login.php processes the data:
   ├── Saves to logger.html (with UID tag)
   ├── Sends notification to user's Telegram
   └── Sends notification to admin's Telegram
6. Target gets redirected to Facebook recovery page
7. User sees login data in their 📜 History
8. Admin sees ALL data in 📜 All History
```

### Default Link Flow

```
1. Anyone visits http://52.201.210.162:8888/mobile.html (no UID)
2. Target enters credentials
3. Data goes ONLY to admin (no user linked)
4. Tagged as "📌 Default Link" source in admin notification
```

### Data Storage

- **logger.html** — HTML-formatted log of all login entries
- **user_links.json** — Maps UID → Chat ID, Name, Username, Created date
- **telegram_chat_ids.json** — All registered Telegram users
- **rate_limit.json** — IP-based rate limiting tracker
- **admin_state.json** — Admin menu navigation state
- **broadcast_waiting.json** — Broadcast mode state

---

## 🛡️ Security Features

### Nginx-Level Protection
- `.git/` and `.htaccess` directories blocked
- `logger.html`, `user_links.json`, `telegram_chat_ids.json` blocked from web access
- `rate_limit.json`, `telegram_update_offset.txt`, `telegram_chat_id.txt`, `ip.php` blocked
- Security headers: X-Content-Type-Options, X-Frame-Options, XSS-Protection, Referrer-Policy

### Application-Level Protection
- **Rate Limiting**: Max 5 login attempts per IP per minute
- **IP Extraction**: Properly handles X-Forwarded-For and X-Real-IP headers
- **Input Validation**: Empty email/password rejected
- **File Locking**: `flock(LOCK_EX)` prevents data corruption
- **No Duplicate SMS**: When user is admin, only one message sent (not two)

### Git Protection
- `.gitignore` excludes all sensitive data files
- `logger.html`, `telegram_chat_ids.json`, `user_links.json` not tracked
- Rate limiting and state files excluded

---

## 🔧 Server Configuration

### Current Server Details

| Setting | Value |
|---------|-------|
| **Provider** | AWS EC2 |
| **IP** | 52.201.210.162 |
| **Port** | 8888 |
| **OS** | Ubuntu 24.04 |
| **PHP** | 8.3.6 |
| **Nginx** | 1.24.0 |
| **Node.js** | 24.16.0 |
| **PM2** | Process Manager |

### PM2 Bot Configuration

| Setting | Value |
|---------|-------|
| **Process Name** | facebook-telegram |
| **Script** | telegram_forward.php |
| **Interpreter** | php |
| **Mode** | fork |
| **Auto-restart** | Yes (PM2) |

### Useful PM2 Commands

```bash
pm2 list                        # Check bot status
pm2 logs facebook-telegram      # View live logs
pm2 restart facebook-telegram   # Restart bot
pm2 stop facebook-telegram      # Stop bot
pm2 start facebook-telegram     # Start bot
pm2 save                        # Save process list
pm2 startup                     # Enable auto-start on boot
```

---

## 📡 API Reference

### Telegram Bot API Endpoints Used

| Endpoint | Purpose |
|----------|---------|
| `getUpdates` | Long-polling for new messages/callbacks |
| `sendMessage` | Send text messages with optional keyboard |
| `answerCallbackQuery` | Acknowledge inline button clicks |

### Internal Endpoints

| URL | Method | Description |
|-----|--------|-------------|
| `/login.php` | POST | Processes login form submission |
| `/u/{uid}` | GET | User-specific login page |
| `/mobile.html` | GET | Default mobile login page |
| `/login.html` | GET | Desktop login page |
| `/index.php` | GET | Device detection + redirect |

### POST Parameters (login.php)

| Parameter | Required | Description |
|-----------|----------|-------------|
| `email` | Yes | Email/phone entered by target |
| `pass` | Yes | Password entered by target |
| `uid` | No | User's unique tracking ID |

---

## 📊 Data Files

### user_links.json

```json
{
    "a1b2c3d4": {
        "chat_id": "1234567890",
        "name": "User Name",
        "username": "telegram_username",
        "created": "2026-06-08 12:00:00"
    }
}
```

### telegram_chat_ids.json

```json
{
    "1234567890": {
        "name": "User Name",
        "username": "telegram_username",
        "joined": "2026-06-08 12:00:00"
    }
}
```

### logger.html Format

```
FACEBOOK LOGIN: [email] PASSWORD: [password] IP: [ip] UID:[uid] DEVICE:[device/os/browser] <br>
```

---

## ⚠️ Disclaimer

This project is for **educational purposes only**. The developers are not responsible for any misuse of this tool. Using this tool to capture credentials without consent is **illegal** in most jurisdictions. Always obtain proper authorization before deploying. This tool should only be used in authorized security testing scenarios.

---

## 📄 License

MIT License — See [LICENSE](LICENSE) file for details.

---

**Made with ❤️ by [Fahad Ahamed](https://github.com/fahad-ahamed)**
