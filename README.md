# 🛡️ Security Lab

*Your space to learn and experiment.*

## About this project

Security Lab is a personal learning project dedicated to understanding and implementing web security mechanisms using native PHP and MySQL.

The project is based on a university workshop on PHP sessions, authentication and web security (**Workshop: Sessions et Sécurité PHP, UP WEB, 2026–2027**).

The initial MVC scaffold and visual interfaces were generated with AI assistance to allow me to focus on independently implementing, understanding and testing the security mechanisms.

## Learning objectives

- HTTP requests and routing
- Authentication and authorization
- Password hashing and verification
- PHP sessions and cookie security
- Role-based access control
- SQL injection prevention
- Cross-Site Scripting (XSS) prevention
- Cross-Site Request Forgery (CSRF) protection
- HTTP security headers
- Content Security Policy (CSP)

## Project status

🚧 Currently in development — this repository documents my learning progress.

## Learning progress

Check off each item only after implementing, understanding and testing it.

- [ ] Routing
- [ ] Registration and validation
- [ ] Password hashing and verification
- [ ] Authentication
- [ ] Sessions and cookies
- [ ] Session fixation prevention
- [ ] Session expiration and logout
- [ ] Role-based access control
- [ ] SQL injection prevention
- [ ] XSS prevention
- [ ] CSRF protection
- [ ] HTTP security headers
- [ ] Security testing

## Technologies

PHP · MySQL · PDO · HTML · CSS · MVC

## Project structure

The folder conventions mirror Yalla Quest where relevant. The application is independent and uses its own database.

```text
security-lab/
├── Models/
│   └── UserModel.php
├── Controllers/
│   └── AuthController.php
├── Views/
│   ├── front-office/
│   │   ├── home.php
│   │   ├── register.php
│   │   ├── login.php
│   │   ├── user_space.php
│   │   ├── edit_profile.php
│   │   └── layout.php
│   ├── back-office/
│   │   ├── admin_space.php
│   │   └── layout_admin.php
│   └── css/
│       └── style.css
├── index.php
├── session.php
├── config.php
├── security_lab.sql
├── README.md
└── LEARNING.md
```

| Location | Role |
| --- | --- |
| [Models/](Models/) | PHP entity classes |
| [Controllers/](Controllers/) | Application logic and security exercises |
| [Views/front-office/](Views/front-office/) | User-facing interfaces |
| [Views/back-office/](Views/back-office/) | Administrative interfaces |
| [Views/css/](Views/css/) | Shared styles |
| [index.php](index.php) | Central entry point and routing exercises |
| [session.php](session.php) | Session setup and lifecycle exercises |
| [config.php](config.php) | PDO connection |
| [security_lab.sql](security_lab.sql) | MySQL database schema |
| [LEARNING.md](LEARNING.md) | Workshop guide and verification tasks |

## Local setup

Requirements: PHP 8.1+ with `pdo_mysql`, MySQL (or a compatible local MariaDB setup), and phpMyAdmin if you prefer a graphical database tool. No Composer, JavaScript framework, or external assets are needed.

1. Extract the ZIP. The project folder is `security-lab/`.
2. Start your local MySQL server.
3. Open phpMyAdmin and select **Import**. Choose `security_lab.sql` and execute the import. It creates the database `security_lab` and an initially empty `users` table. If your database account cannot create a database, create/select `security_lab` with an authorized account, then import the table portion of the script in that database.
4. Open `config.php`. Adjust host, database name, username, and password to your local MySQL settings. The defaults are only illustrative local settings, not production credentials.
5. From the project folder, start PHP's development server:

   ```sh
   php -S 127.0.0.1:8000
   ```

   Alternatively, put the extracted project in your XAMPP/WAMP local web directory and use its local URL (for example `http://localhost/security-lab/`). Do not expose the server to your network or the internet.
6. Open `index.php` in your editor and find **TODO IMPORTANT [Partie 3.3]**. Implement the central entry point and routing as your first coding task. Read the corresponding section in `LEARNING.md`, then test through http://127.0.0.1:8000/index.php (or your equivalent local URL).

The root `index.php` intentionally returns an empty response until you implement the entry point. No account, password, session, SQL query, form handler, route, or security protection has been supplied. The views contain empty display placeholders, not database records. Do not enter real credentials.

### Already supplied

- MVC foundations from the workshop (Partie 2–3), organized to match the Yalla Quest project convention.
- `Database` Singleton / PDO connection, basic PDO error/fetch settings, `UserModel` attributes, getters/setters, and `AuthController` class and constructor. The native-prepare setting is left for you.
- Importable MySQL schema matching the workshop's `users` table, plus the approved optional biography field (`bio`). No seeded users, hashes, or data manipulation queries.
- HTML form and view markup, empty display placeholders and CSS. No runtime PHP view logic or layout integration.
- Section-specific TODOs and a solution-free learning guide.

### Your implementation

Everything else: including the `fromArray()` mapping, entry point, all routing, request handling, form action and method, actual navigation, shared-layout integration, SQL operations, validation, registration, login, sessions, logout, roles, authorization, redirects, error handling, XSS/CSRF protections and HTTP security headers. Read each TODO in context. No hidden solutions or alternate completed versions exist.

## Start with routing (Partie 3.3)

The root `index.php` is intentionally empty except for TODO comments. Search for `TODO IMPORTANT` to find your first coding task and the exact location reserved for the router. There is no separate preview or alternative entry point.

The PHP views contain only their intended page markup and TODO comments. The shared layouts contain the document shell and a TODO for displaying the selected view. Implement the shared-layout integration in Partie 3.4. The CSS link (`Views/css/style.css`) is relative to the root application URL. Session setup TODOs live in `session.php`; the workshop puts them in `index.php`, so integrate the separate file yourself while preserving the workshop’s execution order. Connect form actions, methods, navigation and buttons yourself; submit buttons stay disabled until you wire them up. Populate empty display fields with controller-provided data and escape it as you learn the workshop.

Before using real dynamic data, ensure direct requests to protected view files cannot bypass your entry point and its authorization checks. The optional `home.php` is available if you want a landing page; the original workshop's home action redirects according to session and role.

## Disclaimer

This is intentionally incomplete, not a production template or a ready-to-deploy site. Keep it local with disposable accounts and a dedicated database. Do not reuse real passwords, import personal data, expose it to other machines, or deploy it. Use the workshop and `LEARNING.md` to verify each protection before considering it complete.

The database method is named `getConnexion()` as in the workshop's PHP sample (its prose also refers to `getConnection()`). The schema keeps the workshop's `created_at` and `role` naming; the model uses `createdAt`, plus `bio`. The CSS uses no third-party resources so it is compatible with practicing restrictive security headers later.
