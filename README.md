# 🛒 Comprehensive Laravel E-Commerce Platform

A feature-rich, high-performance e-commerce solution built with **Laravel 12**, **Tailwind CSS**, and **Stripe**. This platform offers a seamless shopping experience for customers and a powerful management suite for administrators.

## ✨ Key Features

### 👤 Customer Experience
- **Modern Responsive UI**: Built with Tailwind CSS for a premium, mobile-first design.
- **Advanced Product Discovery**: Category-based filtering and quick-search functionality.
- **Dynamic Shopping Cart**: Manage items easily with real-time updates.
- **Secure Checkout**: Integrated with **Stripe** for safe and reliable payments.
- **Personalized Accounts**: Order history tracking, profile management, and persistent wishlists.
- **Product Reviews**: Submit reviews and ratings (moderated by admins).
- **Automated Invoices**: Downloadable PDF invoices for every order.

### 🛡️ Admin Management
- **Intuitive Dashboard**: At-a-glance sales statistics and platform health.
- **Product & Inventory CRUD**: Complete control over products, images (powered by Intervention Image), and categories.
- **Order Processing**: Manage order statuses, view customer details, and generate reports.
- **Coupon System**: Create and manage discount codes to boost sales.
- **Customer Insights**: View customer profiles and toggle account statuses.
- **Sales Reports**: Generate and export detailed sales reports to PDF.
- **Site Settings**: Centralized management for site-wide configurations.

## 🛠️ Tech Stack
- **Backend**: [Laravel 12.x](https://laravel.com/), PHP 8.2+
- **Frontend**: [Tailwind CSS](https://tailwindcss.com/), [Vite](https://vitejs.dev/), Blade Templates
- **Auth**: [Laravel Breeze](https://laravel.com/docs/11.x/starter-kits#laravel-breeze)
- **Database**: MySQL / PostgreSQL
- **Payments**: [Stripe API](https://stripe.com/)
- **Image Processing**: [Intervention Image](https://image.intervention.io/)
- **PDF Generation**: [Laravel DomPDF](https://github.com/barryvdh/laravel-dompdf)

## 🚀 Installation & Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/kjaydeep842/E-Commerce.git
   cd E-Commerce
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure Environment**
   - Copy `.env.example` to `.env`
   - Set your database credentials and Stripe keys.
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Setup**
   ```bash
   php artisan migrate --seed
   ```

5. **Run the Application**
   ```bash
   npm run dev
   php artisan serve
   ```
