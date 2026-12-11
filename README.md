# 🧬 CyberDNA
### Smart Tourism, Travel Management & Digital Security Platform

<p align="center">
  <strong>An integrated digital platform designed to enhance travel experiences through smart tourism services, intelligent assistance, booking management, and secure user workflows.</strong>
</p>

---

## 🌍 Overview

**CyberDNA** is a Laravel-based web application that brings multiple digital services together in one platform.

The project combines tourism discovery, travel planning, accommodation and booking management, digital services, and user security features within a unified environment.

It is designed to provide users with convenient access to travel-related services while offering administrators tools to manage platform operations, users, bookings, and security activities.

## ✨ Key Features

### 🗺️ Tourism & Destination Management
- Destination discovery and browsing.
- Tourist attractions management.
- Attraction information and destination details.
- Nearby places discovery.
- Tourism-focused user experiences.

### ✈️ Travel & Booking Management
- Booking management workflows.
- Hotel listings and hotel booking management.
- Ticket management.
- Trip planning and itinerary-related functionality.
- User booking history and management.

### 🤖 AI & Smart Assistance
- AI Chat interface.
- Smart assistance workflows.
- Dedicated trip-planning functionality.

*AI provider configuration and implementation details depend on the project's actual integration settings.*

### 🔐 CyberDNA Security Layer
- OTP verification workflows.
- Dedicated identity verification pages.
- Custom CyberDNA middleware.
- Security monitoring and security logs.
- User authentication and authorization workflows.

### 💳 Digital Wallet & Transactions
- Wallet management.
- Transaction records.
- Payment-related data models.
- User financial activity management.

### 🛒 Products & Orders
- Product management.
- Shopping cart functionality.
- Order management.
- Administrative product operations.

### 🛠️ Administration Dashboard
- Dashboard and management controllers.
- User management.
- Destination and attraction management.
- Hotel and booking management.
- Product management.
- Ticket administration.
- Security monitoring.

---

## 🧰 Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Backend development |
| Laravel | Application framework |
| MySQL / SQLite | Database options, depending on configuration |
| Blade | Server-side UI rendering |
| JavaScript | Frontend interactions |
| CSS | Interface styling |
| Tailwind CSS | Utility-based styling |
| Vite | Frontend asset bundling |
| Composer | PHP dependency management |
| NPM | JavaScript dependency management |

---

## 🏗️ System Architecture

```mermaid
flowchart TD
    A[User / Administrator] --> B[Laravel Web Application]

    B --> C[Authentication & OTP]
    B --> D[Tourism Services]
    B --> E[Booking & Hotels]
    B --> F[Products & Orders]
    B --> G[Wallet & Transactions]
    B --> H[AI Chat & Trip Planning]
    B --> I[CyberDNA Security Layer]

    C --> J[(Database)]
    D --> J
    E --> J
    F --> J
    G --> J
    H --> J
    I --> J

    B --> K[Admin Dashboard]
```

---

## 🗂️ Project Structure

```text
CyberDNA/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   ├── Auth/
│   │   │   ├── AIChatController.php
│   │   │   ├── CyberDNAController.php
│   │   │   ├── BookingController.php
│   │   │   ├── HotelController.php
│   │   │   ├── WalletController.php
│   │   │   └── TripPlannerController.php
│   │   │
│   │   └── Middleware/
│   │
│   ├── Models/
│   └── Providers/
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
│
├── public/
│   ├── images/
│   └── videos/
│
├── resources/
│   ├── css/
│   ├── js/
│   ├── lang/
│   └── views/
│
├── routes/
│   ├── web.php
│   ├── auth.php
│   └── console.php
│
├── storage/
├── tests/
│
├── artisan
├── composer.json
├── package.json
├── vite.config.js
└── README.md
```

---

## ⚙️ Installation & Setup

Follow these steps to run CyberDNA locally.

### 1. Prerequisites

Install the following tools:

- PHP version compatible with `composer.json`.
- Composer.
- MySQL or SQLite.
- Node.js and NPM.
- Git.
- Laragon (recommended for Windows development).

### 2. Clone the Repository

```bash
git clone https://github.com/osaad8256-sketch/CyberDNA.git
```

Navigate to the project directory:

```bash
cd CyberDNA
```

### 3. Install Backend Dependencies

```bash
composer install
```

### 4. Install Frontend Dependencies

```bash
npm install
```

### 5. Configure Environment Variables

Create your local environment file:

```bash
cp .env.example .env
```

On Windows, you can also copy `.env.example` manually and rename the copy to `.env`.

Generate the Laravel application key:

```bash
php artisan key:generate
```

### 6. Configure the Database

Open `.env` and configure your database connection.

Example for MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cyberdna
DB_USERNAME=root
DB_PASSWORD=
```

Create a database named `cyberdna` using phpMyAdmin or your preferred database manager.

Make sure the database credentials match your local environment.

### 7. Run Database Migrations

```bash
php artisan migrate
```

If the project has prepared seed data, and you have verified that its seeder is safe to run:

```bash
php artisan db:seed
```

### 8. Build Frontend Assets

For development:

```bash
npm run dev
```

For production assets:

```bash
npm run build
```

### 9. Start the Laravel Server

Open another terminal inside the project directory:

```bash
php artisan serve
```

The application will normally be available at:

**http://127.0.0.1:8000**

---

## 🧪 Testing

Run the Laravel test suite:

```bash
php artisan test
```

Or use PHPUnit directly:

```bash
vendor/bin/phpunit
```

---

## 🔒 Security Considerations

CyberDNA follows a security-conscious development approach.

- Environment credentials must remain outside version control.
- Never publish `.env` files.
- Keep API keys and external service credentials private.
- Validate user input on the server side.
- Use authentication and authorization middleware for protected operations.
- Keep production dependencies updated.
- Avoid publishing real user records, session files, or private uploads.

---

## 🚀 Development Workflow

Recommended workflow for contributing:

```bash
git pull origin main

composer install
npm install

php artisan migrate

npm run dev
php artisan serve
```

Before committing changes:

```bash
git status
```

Then:

```bash
git add .
git commit -m "Describe your changes"
git push origin main
```

---

## 📌 Future Improvements

Potential areas for continued development:

- Expanded AI-powered travel assistance.
- More advanced trip recommendations.
- Enhanced security monitoring.
- Improved booking and payment workflows.
- Additional analytics and reporting.
- Further performance and accessibility improvements.

---

## 👨‍💻 Repository

**GitHub:**  
https://github.com/osaad8256-sketch/CyberDNA

**Repository Name:** CyberDNA

---

## 📄 License

A license has not yet been specified. All rights and permissions should be defined by the repository owner before reuse or distribution.

---

<p align="center">
  <strong>CyberDNA — Connecting Smart Tourism, Digital Experiences & Security.</strong>
</p>
