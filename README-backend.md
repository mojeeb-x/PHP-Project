# Backend README

This branch (backend-mysql) adds a minimal PHP + MySQL backend scaffold for the e-commerce project.

Files added:
- migrations/schema.sql      MySQL schema for the 7 required tables
- scripts/seed.php          CLI seed script (php scripts/seed.php)
- config.php                Config loader (reads from .env if present)
- .env.example              Example environment variables
- src/db.php                PDO helper (getPDO())
- api/                     Product, auth, cart endpoints (JSON APIs)
- contact_process.php       Contact form handler

Quick start (local MySQL + PHP installed)
1. Copy config.php from the template or set environment variables (DB_HOST, DB_USER, DB_PASS)
2. Run the seed script to create DB, tables and seed data:
   php scripts/seed.php
   This will create an admin user: admin@example.com / Admin@123 (please change it)
3. Serve the site (from project root):
   php -S localhost:8000
4. Browse the API endpoints:
   - /api/products.php
   - /api/product.php?id=1
   - /api/cart.php?action=view (requires login via /api/login.php)

Docker (recommended): I can add docker-compose.yml on request to run MySQL + PHP easily.

Next steps I plan to implement (on request):
- Server-side rendering for product pages or client-side fetch + simple JS to wire pages
- Admin CRUD UI and protected routes
- Checkout endpoint that creates orders and order_items and decrements stock
- CSRF token helpers and improved form handling
