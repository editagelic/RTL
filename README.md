# RTL Test – WordPress Custom Theme

WordPress Docker setup s custom RTL temom za testiranje article layouta.

---

## Quick Start
```bash
# Kloniraj repo
git clone https://github.com/editagelic/RTL
cd rtl-test

# Pokreni Docker
docker compose up -d

# Otvori u browseru
http://localhost:8080
Login credentials:

Username: RTL
Password: 321


Tehnički Stack

WordPress 6.x (Docker)
PHP 8.x
MySQL 8.0
Custom Theme: rtl-test-theme


Funkcionalnosti Teme
Page Template: Article

✅ Custom nadnaslov (ACF)
✅ Naslov (H1)
✅ Vrijeme objave
✅ Featured image
✅ Content area
✅ Sidebar s story box

Styling

Mobile-first pristup
Responsive breakpoints (≥992px desktop)
Tipografija: Hanken Grotesk + Roboto (Google Fonts)
Layout: Full-width header/footer, max-width 1440px content

JavaScript

Hamburger menu toggle (assets/js/header.js)


Struktura Projekta
rtl-test/
├── docker-compose.yml
├── database/
│   └── wp.sql
└── wp-content/
    └── themes/
        └── rtl-test-theme/
            ├── style.css
            ├── functions.php
            ├── index.php
            ├── header.php
            ├── footer.php
            ├── sidebar.php
            ├── template-article.php
            ├── template-parts/
            │   └── sidebar/
            │       └── story-box.php
            └── assets/
                └── js/
                    └── header.js

Setup Upute
1. Docker Konfiguracija
Database credentials (iz docker-compose.yml):
DB_HOST: db
DB_NAME: wp_test
DB_USER: wpuser
DB_PASSWORD: wppass
2. Aktivacija Teme

Login: http://localhost:8080/wp-admin
Appearance → Themes
Aktiviraj RTL Test Theme


Napomena: Baza (database/wp.sql) već sadrži sve potrebne postavke - meniji, stranice i konfiguracija su spremni za korištenje.
