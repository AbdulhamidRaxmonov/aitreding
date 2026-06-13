# TradeBuddy AI — Full Stack Clone

> AI-powered chart analysis app clone. Laravel API + Admin Panel + Flutter Mobile UI.

---

## 📁 Project Structure

```
aitreding/
├── backend/          # Laravel 10 — REST API + Admin Panel
│   ├── app/
│   │   ├── Http/Controllers/API/     # REST API controllers
│   │   ├── Http/Controllers/Admin/   # Admin panel controllers
│   │   ├── Models/                   # Eloquent models
│   │   └── Services/                 # AI & Firebase services
│   ├── database/
│   │   ├── migrations/               # All DB migrations
│   │   └── seeders/                  # Plans, Admin, Settings, Signals
│   ├── resources/views/admin/        # Blade admin panel views
│   └── routes/
│       ├── api.php                   # REST API routes
│       └── web.php                   # Admin panel routes
│
└── flutter/          # Flutter — Mobile App
    ├── lib/
    │   ├── core/                     # Theme, constants, API client
    │   ├── models/                   # Data models
    │   ├── providers/                # State management (Provider)
    │   ├── screens/                  # All app screens
    │   │   ├── auth/                 # Splash, Onboarding, Login, Register
    │   │   ├── home/                 # Home + Bottom Navigation
    │   │   ├── analysis/             # Chart Upload + Analysis Detail
    │   │   ├── signals/              # Signals List + Detail
    │   │   ├── subscription/         # Premium Plans
    │   │   └── profile/              # Profile + Settings
    │   └── widgets/                  # Reusable components
    └── pubspec.yaml
```

---

## 🚀 Features

### 📱 Mobile App (Flutter)
| Feature | Free | Premium |
|---------|------|---------|
| Chart Analysis | 3/day | Unlimited |
| AI Signal (Buy/Sell/Neutral) | ✅ | ✅ |
| Confidence Score | ✅ | ✅ |
| Advanced Analysis (Entry/SL/TP) | ❌ | ✅ |
| Trading Signals | Preview | Full |
| Trading Journal | 5 entries | Unlimited |
| Ad-Free | ❌ | ✅ |
| Priority Support | ❌ | ✅ |

### 🖥️ Admin Panel (Laravel)
- 📊 **Dashboard** — Revenue charts, user stats, live analytics
- 👥 **Users** — View, ban/unban, delete users
- 💳 **Subscriptions** — All subscription records
- 📦 **Plans** — Manage Free/Weekly/Monthly/Annual pricing
- 📈 **Signals** — Create/close trading signals with push notification
- 🔬 **Analyses** — View all user chart analyses
- 🔔 **Push Notifications** — Broadcast to all/premium/free users
- ⚙️ **Settings** — App-wide configuration

### 🔌 REST API Endpoints
```
POST   /api/auth/register
POST   /api/auth/login
POST   /api/auth/logout
GET    /api/auth/me
PUT    /api/auth/profile
PUT    /api/auth/change-password

GET    /api/plans
GET    /api/subscriptions/current
POST   /api/subscriptions
POST   /api/subscriptions/verify-receipt
POST   /api/subscriptions/{id}/cancel

POST   /api/analyses          ← Upload chart image → AI analysis
GET    /api/analyses
GET    /api/analyses/{id}
DELETE /api/analyses/{id}

GET    /api/signals
GET    /api/signals/{id}

GET    /api/journal
POST   /api/journal
GET    /api/journal/stats
PUT    /api/journal/{id}
DELETE /api/journal/{id}

GET    /api/watchlist
POST   /api/watchlist
DELETE /api/watchlist/{id}

GET    /api/market/prices
GET    /api/notifications
PUT    /api/notifications/read-all
```

---

## ⚙️ Backend Setup

### Requirements
- PHP 8.1+
- MySQL 8.0+
- Composer
- OpenAI API key (GPT-4o)
- Firebase project (push notifications)

### Installation

```bash
cd backend

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate

# Configure .env — set DB, OpenAI, Firebase credentials

# Run migrations + seed
php artisan migrate --seed

# Create storage symlink
php artisan storage:link

# Start server
php artisan serve
```

### Environment Variables (`.env`)
```env
DB_DATABASE=tradebuddy_db
DB_USERNAME=root
DB_PASSWORD=your_password

OPENAI_API_KEY=sk-...
FIREBASE_SERVER_KEY=your_firebase_key

ADMIN_EMAIL=admin@tradebuddy.ai
ADMIN_PASSWORD=Admin@123456
```

### Admin Panel
Visit: `http://localhost:8000/admin`
- Email: `admin@tradebuddy.ai`
- Password: `Admin@123456`

---

## 📱 Flutter Setup

### Requirements
- Flutter SDK 3.x
- Dart 3.x
- Android Studio / Xcode

### Installation

```bash
cd flutter

# Install packages
flutter pub get

# Configure API URL
# Edit: lib/core/constants/app_constants.dart
# Set baseUrl to your Laravel API URL

# Run on device/emulator
flutter run
```

### Key Configuration
```dart
// lib/core/constants/app_constants.dart
static const baseUrl = 'https://your-api-domain.com/api';
```

---

## 🗄️ Database Schema

| Table | Description |
|-------|-------------|
| `users` | User accounts with roles |
| `plans` | Subscription plans (Free/Weekly/Monthly/Annual) |
| `subscriptions` | User subscription records |
| `chart_analyses` | AI chart analysis results |
| `signals` | Trading signals (BUY/SELL) |
| `trading_journal` | User trade log entries |
| `watchlist` | User symbol watchlist |
| `push_notifications` | Broadcast notification history |
| `app_settings` | Key-value app configuration |

---

## 🤖 AI Analysis Flow

```
User uploads chart image
       ↓
ChartAnalysisController validates + stores image
       ↓
AIAnalysisService encodes image to base64
       ↓
OpenAI GPT-4o Vision API (with system prompt)
       ↓
JSON response: signal, confidence, entry/sl/tp, patterns, indicators...
       ↓
Stored in chart_analyses table
       ↓
Returned to Flutter app for display
```

---

## 💰 Subscription Plans

| Plan | Price | Analyses/day | Signals | Journal |
|------|-------|-------------|---------|---------|
| Free | $0 | 3 | Preview | 5 entries |
| Weekly | $3.99/week | Unlimited | Full | Unlimited |
| Monthly | $14.99/month | Unlimited | Full | Unlimited |
| Annual | $49.99/year | Unlimited | Full | Unlimited |

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-----------|
| Mobile | Flutter 3.x + Provider |
| Backend | Laravel 10 + Sanctum |
| Database | MySQL 8 |
| AI | OpenAI GPT-4o Vision |
| Push Notifications | Firebase FCM |
| Admin UI | Bootstrap 5 + Blade |
| Charts | Chart.js (Admin) / fl_chart (Flutter) |
| HTTP | Dio (Flutter) |

---

## 📄 License
MIT License — Free to use for educational and commercial purposes.

## Features

### Backend (Laravel)
- REST API with Laravel Sanctum authentication
- 9 database migrations
- OpenAI GPT-4o powered chart analysis
- 4 subscription plans (Free, Basic, Pro, Premium)
- Trading signals with premium locking
- Trading journal with P&L tracking
- Firebase push notifications
- Bootstrap 5 admin panel

### Mobile App (Flutter)
- Dark-themed professional UI
- Splash, onboarding & authentication screens
- Home dashboard with market overview
- Chart upload & AI analysis
- Signals with premium access control
- Subscription plan management
- User profile screen

## Setup

See `backend/.env.example` for backend configuration and `flutter/pubspec.yaml` for Flutter dependencies.
