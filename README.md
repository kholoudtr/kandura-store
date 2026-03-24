Kandura Store - Enterprise Backend Ecosystem (Laravel 12) 🚀
Kandura Store is a high-end, specialized e-commerce engine built with Laravel 12. It is specifically designed to handle the complex workflow of traditional tailoring, featuring a sophisticated Tailoring Customization Engine, real-time mobile integration via Firebase, and secure OAuth2 via Laravel Passport.

 Advanced Tailoring & Customization (User-Controlled)
The core of this project is the unprecedented control it gives customers over their attire:

Granular Component Selection: Customers can customize every part (Collar, Cuff, Pocket, Placket, and Fabric) using the DesignOptionItems logic.

Precision Measurement Profiles: A dedicated system to store and link detailed body measurements (measurements table) to each order item for perfect tailoring.

Selection Persistence: Uses DesignOptionSelections to bridge the customer's specific choices with the production workflow.

 Real-time Suite & Event-Driven Logic
Firebase Cloud Messaging (FCM): Fully integrated via config/firebase.php for instant mobile push notifications regarding order updates and wallet activity.

Event-Driven Architecture: Utilizes Laravel Observers (e.g., OrderObserver) to trigger automated actions like status updates and notification dispatches.

Multi-Channel Alerts: Supports Database, Mail, and FCM notification channels for a seamless user experience.

 Security, Auth & Internationalization
Laravel Passport (OAuth2): Industrial-strength API security handling personal access tokens and secure client authentication.

Role-Based Access Control (RBAC): Granular permissions for Super-Admins, Admins, and Customers to ensure data integrity.

Localization (Multi-language): Fully configured for Arabic and English support using localization middleware and language files.

 Financial & Payment Ecosystem
Hybrid Payment Gateway:

Stripe Integration & Webhooks: Secure credit card processing with automated webhook handling for real-time transaction verification.

Internal Digital Wallet: Users can manage balances, deposit funds, and pay directly from their internal wallet.

Automated Accounting: System-generated PDF Invoices and a detailed transaction history (transactions table) for all financial movements.

 Technical Stack & Patterns
Framework: Laravel 12.x (PHP 8.2+)

Authentication: Laravel Passport (OAuth2).

Real-time: Firebase Cloud Messaging (FCM).

Architecture: Service-Oriented Architecture (SOA) - Business logic encapsulated in app/Services.

Design Patterns: Strategy Pattern (for Payments) and Observer Pattern (for Events).

 Installation & Setup Guide
1. Clone the Repository
Bash
git clone https://github.com/kholoudtr/kandura-store.git
cd kandura-store
2. Install Dependencies
Bash
composer install
npm install && npm run build
3. Environment Configuration
Create your .env file and update the database, Stripe, and Firebase credentials:

Bash
cp .env.example .env
php artisan key:generate
4. Database & Passport Setup
Run migrations, seed the database, and generate Passport encryption keys:

Bash
php artisan migrate --seed
php artisan passport:install
5. Storage & Linking
Bash
php artisan storage:link
6. Run the Server
Bash
php artisan serve
