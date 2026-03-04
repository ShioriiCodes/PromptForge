================================================================================
  PROMPTFORGE — AI-Powered Content Generation for Your Business
================================================================================

PromptForge is a Laravel SaaS application that lets users generate AI content
(blog posts, product descriptions, social captions, emails) using OpenAI.

--------------------------------------------------------------------------------
FEATURES
--------------------------------------------------------------------------------
• Laravel 11 + Breeze (Blade) authentication
• Dashboard with sidebar, analytics, and generation history
• AI generation via OpenAI (blog, Instagram, product, email tools)
• Credit system: 1 credit per generation, 20 credits on signup
• Templates system for reusable content structures
• Billing/credits page and low-credits warning

--------------------------------------------------------------------------------
TECH STACK
--------------------------------------------------------------------------------
• PHP / Laravel
• Blade, Tailwind CSS, Alpine.js
• OpenAI API
• MySQL/SQLite (via Laravel)

--------------------------------------------------------------------------------
SETUP
--------------------------------------------------------------------------------
1. Clone the repo and enter the project:
   git clone https://github.com/ShioriiCodes/PromptForge.git
   cd PromptForge

2. Install PHP dependencies:
   composer install

3. Install frontend dependencies and build assets:
   npm install
   npm run build

4. Copy environment file and configure:
   copy .env.example .env   (Windows)
   php artisan key:generate

5. Set your OpenAI API key in .env:
   OPENAI_API_KEY=your_key_here

6. Run migrations:
   php artisan migrate

7. Start the dev server:
   php artisan serve

Visit http://localhost:8000

--------------------------------------------------------------------------------
DEVELOPER
--------------------------------------------------------------------------------
Kent Daniel E. Dulman

Facebook:  https://www.facebook.com/Lustrousity
Instagram: https://www.instagram.com/ctrlaltdeefeat/
GitHub:    https://github.com/ShioriiCodes
Email:     kenzunknowntv@gmail.com

--------------------------------------------------------------------------------
LICENSE
--------------------------------------------------------------------------------
All rights reserved.

================================================================================
