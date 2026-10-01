# WatchLine — Neighbourhood Crime Reporting & Safety Alerts

WatchLine is a PHP/MySQL community crime reporting and neighbourhood safety alert platform designed for a university project proposal. It allows residents to:

- register and log in securely
- report crimes and suspicious incidents
- view live safety alerts and incident data
- track case updates
- complete a safety usability survey
- recover access through a reset-code flow

## Tech stack

- PHP 8+
- MySQL
- HTML
- CSS
- JavaScript
- XAMPP local development setup

## Project structure

- `index.php` — landing page
- `login.php` — login screen
- `register.php` — registration screen
- `forgot.php` — password reset request
- `reset.php` — code verification and new password form
- `dashboard.php` — main user dashboard
- `report.php` — incident reporting form
- `map.php` — map view
- `cases.php` / `case.php` — case tracking pages
- `includes/db.php` — database setup and helper functions
- `assets/css/style.css` — styling and theme

## Local setup

1. Install XAMPP.
2. Place this project in `C:\xampp\htdocs\`.
3. Start Apache and MySQL in XAMPP.
4. Open: `http://localhost/community%20crime%20and%20report%20system/`
5. Create your database and use the app.

## Environment variables

Create a `.env` file using the example in `.env.example` and update your local database values.

## GitHub deployment note

This project is prepared for GitHub hosting and later deployment to a PHP-compatible host. Do not commit sensitive production credentials.

## License

This project is intended for academic and demonstration use.
