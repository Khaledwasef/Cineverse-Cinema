# 🎬 Cineverse AI - Next-Gen Cinema Booking System

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Google Gemini](https://img.shields.io/badge/Google%20Gemini-8E75B2?style=for-the-badge&logo=google&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-00000F?style=for-the-badge&logo=mysql&logoColor=white)

Cineverse AI is a modern, enterprise-level Cinema Booking System built with Laravel. It features an integrated **Voice-Activated AI Concierge** powered by Google Gemini, allowing users to discover movies, ask questions, and book showtimes conversationally using their voice.

---

## ✨ Key Features

* 🤖 **AI Voice Concierge:** A conversational AI assistant that understands context, recommends movies, and books tickets.
* 🎙️ **Speech-to-Text & TTS:** Interact completely hands-free. Includes a backend proxy for high-quality Cloud Neural Text-to-Speech (bypassing browser CORS limitations).
* 🎟️ **Automated Booking Flow:** The AI automatically detects user intent and seamlessly triggers the booking interface via action JSON envelopes.
* 🔐 **Secure Role-based Auth:** Complete separation between `Admin` and `Visitor` routes and dashboards.
* 📊 **Admin Dashboard:** Manage movies, showtimes, VIP pricing, and view booking statistics.
* 🎥 **Watchlist Management:** Users can seamlessly add/remove movies from their personal watchlist through UI or AI commands.

---

## 🚀 Getting Started

Follow these steps to get your local environment set up.

### Prerequisites
* PHP >= 8.1
* Composer
* MySQL
* Node.js & NPM

### Installation

**1. Clone the repository**
```bash
git clone https://github.com/YourUsername/Cineverse-AI-Cinema.git
cd Cineverse-AI-Cinema
```

**2. Install PHP & Node Dependencies**
```bash
composer install
npm install
npm run build
```

**3. Setup Environment Variables**
Copy the example environment file and set up your configurations:
```bash
cp .env.example .env
```
Open `.env` and set your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cinema_db
DB_USERNAME=root
DB_PASSWORD=
```
Add your **Google Gemini API Key** (Get one from Google AI Studio):
```env
GEMINI_API_KEY="your_api_key_here"
GEMINI_MODEL="gemini-1.5-flash"
```

**4. Generate Application Key**
```bash
php artisan key:generate
```

**5. Migrate and Seed the Database**
This will create all tables and populate the database with realistic demo data, movies, and showtimes:
```bash
php artisan migrate:fresh --seed --seeder=DemoSeeder
```

**6. Run the Application**
```bash
php artisan serve
```
Visit `http://localhost:8000` in your browser. *(Note: For the best Neural AI Voice experience, viewing in Microsoft Edge is recommended).*

---

## 🧠 How the AI Works

The assistant operates using a structured JSON envelope. When a user speaks a command, the backend queries the Gemini API with the full application context (movies, showtimes). Gemini returns a precise JSON action (e.g., `book_showtime`, `open_movie`) which the frontend interprets to trigger SweetAlerts or background Javascript actions without breaking the conversational flow.

---

## 🛡️ License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
