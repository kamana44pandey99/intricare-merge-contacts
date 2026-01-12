# CRM Contact Manager
A professional, AJAX-powered Laravel CRM for managing contacts, dynamic custom fields, and merging records.

## Installation Guide

1.  **Clone & Install**
    git clone <your-repo-url>
    composer install

2.  **Environment Setup**
    cp .env.example .env
    php artisan key:generate
    Update your `.env` file with your database credentials.

3.  **Database Migration**
    php artisan migrate


4.  **Run Application**
    php artisan serve
    Access the app at `http://127.0.0.1:8000`
