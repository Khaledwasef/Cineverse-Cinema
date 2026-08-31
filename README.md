# 🎬 Cineverse AI - Next-Gen Cinema Booking System

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Google Gemini](https://img.shields.io/badge/Google%20Gemini-8E75B2?style=for-the-badge&logo=google&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-00000F?style=for-the-badge&logo=mysql&logoColor=white)

Cineverse AI is a modern, enterprise-level Cinema Booking System built with Laravel. It features an integrated **Voice-Activated AI Concierge** powered by Google Gemini, allowing users to discover movies, ask questions, and book showtimes conversationally using their voice.

---

## ✨ Key Features

### 🤖 1. The AI Voice Concierge (Gemini Integration)
* **Conversational Booking:** Users don't need to click buttons. They can simply ask the AI to find movies and book tickets, and the AI acts as a concierge, remembering chat history until the booking is confirmed.
* **Intelligent JSON Envelopes:** The AI doesn't just return text; it returns executable JSON actions (`book_showtime`, `open_movie`, `toggle_watchlist`) that seamlessly trigger frontend UI transitions.
* **Auto-Fill Movie Creation (Admin):** Admins can speak to the AI to create a new movie. The AI parses the speech, structures the movie data, and automatically fills the complex creation form!
* **Cloud Neural TTS Proxy:** Implements a backend proxy to stream Google Cloud Neural Audio, bypassing browser CORS restrictions to deliver high-quality, non-robotic Arabic/English voice responses.
* **Voice-to-Text Recognition:** Native Web Speech API integration for hands-free microphone input with animated visualizers.

### 🎟️ 2. Cinema Core Engine
* **Interactive Seat Layout (Hall Mapping):** A visual and interactive seat selection interface that mirrors the actual hall layout. Users can visually pick their preferred seats (Standard vs VIP) in real-time.
* **Dynamic Showtimes & VIP Pricing:** Complex schema handling different showtimes, standard vs. VIP seats, and dynamic pricing calculations based on the selected layout.
* **Database Transactions:** Ensures financial and data integrity by wrapping the ticket generation loops inside strict `DB::transaction` blocks to prevent race conditions during high-concurrency bookings.
* **Watchlist Management:** Users can favorite movies (via UI or Voice). Unauthenticated users are gracefully prompted to login.

### 🔐 3. Security & Architecture
* **Role-Based Access Control (RBAC):** Strict separation of concerns using Middleware for `Admin`, `Staff`, and `Visitor` roles.
* **Grouped Routing Architecture:** Clean, enterprise-grade route structuring using Laravel's route groups and prefixes.

### 🎨 4. Modern UI/UX
* **Interactive Chat Widget:** Floating chat interface with auto-expanding textareas, typing dots animation, and chat history retention via `localStorage`.
* **Smooth Alerts:** Integrated `SweetAlert2` and custom Toasts for elegant, non-intrusive user notifications.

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

The application implements a real-time conversational agent capable of bridging natural language with actual system actions (Booking, Adding to Watchlist, etc.).

```mermaid
sequenceDiagram
    participant U as User (Frontend)
    participant L as Laravel (Backend)
    participant G as Google Gemini API
    participant TTS as Cloud Neural TTS
    
    U->>L: 🗣️ Voice Command (e.g. "Book Inception")
    Note over L: Injects DB Context & Chat History
    L->>G: 🧠 Send context + Prompt
    G-->>L: ✉️ Returns JSON Envelope (Text + Action)
    L-->>U: ⚡ Sends JSON Response
    par UI Action
        U->>U: 🚀 Executes Action (e.g. Redirect to Booking)
    and Audio Generation
        U->>L: 🎵 Request Audio for AI Text
        L->>TTS: Proxy request to bypass CORS
        TTS-->>L: Returns MP3 Audio Stream
        L-->>U: Plays High-Quality Audio Response
    end
```

The assistant operates using a structured JSON envelope. When a user speaks a command, the backend queries the Gemini API with the full application context (movies, showtimes). Gemini returns a precise JSON action (e.g., `book_showtime`, `open_movie`) which the frontend interprets to trigger UI actions seamlessly without breaking the conversational flow.

---

## 🛡️ License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
