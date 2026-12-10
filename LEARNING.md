# Security Lab — Learning guide

*Your space to learn and experiment.*

Companion to **Workshop: Sessions et Sécurité PHP (2026–2027)**. Follow the numbered sections of your PDF. This guide identifies work and expected results; it does not supply the PHP solutions, SQL statements for application operations, or attack payloads. The approved Edit Profile extension is explicitly marked separately.

Use disposable local accounts only. The initial database is empty. Display placeholders contain no actual account data. Start in `index.php` at `TODO IMPORTANT [Partie 3.3]`; routing is your first coding task.

## Partie 1 — Why sessions exist (pp. 1–2)

**Files:** `index.php`, `session.php`, `Controllers/AuthController.php`, views (once connected).

- Understand independent HTTP requests, GET vs POST, server-side session data and client-side session cookies.
- Distinguish authentication (identity) from authorization (permission). Explain the purpose of MVC, Front Office, Back Office, and hashed passwords.
- After implementing Partie 5, inspect two successive requests and the session cookie in DevTools (Network and Application/Storage). Inspect your local PHP session storage path and compare what the browser and server hold. Do not print or publish session identifiers.

**Check:** Why doesn't a successful login response automatically establish the user's identity on the next request? Why must permissions be checked again on a sensitive page?

## Partie 2 — Database and model (pp. 3–4)

**Files:** `security_lab.sql`, `config.php`.

- Import the provided SQL and inspect the `users` table, field types, unique constraints, primary key, default role and timestamp.
- Review the supplied Singleton, connection constructor, PDO exception mode and fetch mode. Adjust the local credentials and understand the difference between native and emulated prepares; the corresponding configuration is your task.
- The extra nullable `bio` field belongs to the Edit Profile extension. There are no accounts yet.

**Verify:** The schema is present; the database is reachable after your entry point initializes the controller. Invalid connection details should fail rather than pretending the connection succeeded. Do not expose raw connection errors or credentials on a public website.

**Check:** Does a PDO connection by itself guarantee that every query is safe from SQL injection?

## Partie 3 — MVC and central entry point (pp. 4–9)

**Files:** `Models/UserModel.php`, `Controllers/AuthController.php`, `index.php`, `session.php`, `Views/front-office/layout.php`, `Views/back-office/layout_admin.php`.

- The class attributes, getters, setters, connection class and controller constructor are provided. Implement the row-to-object `fromArray()` mapping (including the additional biography field).
- Build the central entry point yourself: initialize PHP as required, integrate `session.php` at the appropriate point, load the controller, read the requested action, dispatch requests, and handle an unknown route.
- Integrate the shared front/back-office layouts. The views contain page markup only; connect them to the shared layouts yourself. Understand output buffering, the page title and supplied content.
- Decide how to route and display all views progressively as the workshop introduces them. No real routes, dynamic navigation, includes or action mapping have been implemented.

**Verify:** After your initial router is in place, an unknown action (for example the workshop's `action=test`) returns HTTP 404. A later known action displays its intended page. SQL stays out of the views and HTML stays out of the controller.

**Check:** Trace a request from browser to entry point to controller to view. Where should the response status and redirect decisions happen?

## Partie 4 — Registration and password hashing (pp. 9–14)

**Files:** `Controllers/AuthController.php`, `index.php`, `Views/front-office/register.php`, `Views/front-office/login.php`.

- Implement `isAuthenticated()`, `existsByEmailOrUsername()`, `insertUser()` and `register()` as introduced by the workshop. Write the application queries yourself.
- Handle submitted username, email, password and confirmation. Learn server-side required-field checks, username format and length, email format, minimum password length, matching passwords, duplicate detection, and errors.
- Study hashing versus encryption, salts, and `password_hash()`. Implement secure password storage before creating accounts. Force new public registrations to the normal `user` role; never let the visitor choose admin privileges.
- Wire the register and provisional login routes and their forms; distinguish display requests from submission requests. Implement old values and success/error display; never restore passwords in the form. Escape dynamic values as required by the workshop.
- Add successful-registration redirection and a visible confirmation on the login page.

**Verify:** A valid registration creates exactly one account, redirects to login, and the stored password is a hash, not the submitted password. Empty fields, malformed inputs, short or mismatched passwords, and duplicate email/username are rejected. Test with a disposable account. Confirm in phpMyAdmin that the role is `user` and that invalid submissions create no rows. Verify that a failed submission preserves appropriate non-password values only.

**Check:** Why are general-purpose fast hashes unsuitable for password storage? Why can browser validation not replace server validation? What should happen if two registrations compete for the same unique email?

## Partie 5 — Login, logout and protected user space (pp. 14–21)

### 5.1–5.4 — Authentication and user dashboard

**Files:** `Controllers/AuthController.php`, `index.php`, `Views/front-office/login.php`, `Views/front-office/user_space.php`, `Views/front-office/layout.php`.

- Implement `findByEmail()`, `login()`, `logout()`, `findById()` and `requireAuth()`.
- Learn password verification, generic login failure messages, session fixation and session identifier regeneration. Implement authenticated session state and populate it from trusted account data.
- Implement login/logout/dashboard routes, successful-login redirects, protected-page access and account lookup. If the account no longer exists, end its authenticated state and redirect appropriately.
- Replace the empty profile fields with actual controller data. Keep SQL out of the view. Connect conditional navigation and logout.

**Verify:** Use your registered test account. Correct credentials log in; incorrect credentials and unknown emails get a generic error and do not establish authenticated state. Verify the user dashboard is unavailable when logged out, including direct URL requests. The session ID changes on successful authentication. After logout, reloading a previously protected page does not expose it. Delete a disposable account while it is logged in and verify stale authentication is handled. Back-button cache behavior is separate from server access: re-request the page, and consider cache controls for sensitive content.

**Check:** What is session fixation, and why is an already existing session ID not necessarily safe to keep after login? Is an anonymous session the same thing as an authenticated one?

### 5.5 — Session lifecycle and configuration

**Files:** `session.php`, `index.php`, `Controllers/AuthController.php`, layouts.

The workshop puts session initialization, configuration and inactivity checks directly in `index.php`. To match Yalla Quest, the corresponding TODOs live in `session.php`; integrate it into the root entry point yourself, preserving the workshop’s required execution order.

- Learn initialization, reading/writing session state, persistence, inactivity tracking, strict mode, HttpOnly, SameSite, and HTTPS-only Secure cookie settings. Configure options at the correct point relative to session initialization. Implement expiration, session destruction and removal of the corresponding cookie.
- Inspect session IDs and cookie attributes in DevTools; inspect local server-side session storage. Compare requests before login, after login, after inactivity and after logout. The workshop uses a 30-minute inactivity limit and suggests temporarily shortening it for testing.

**Verify:** The session persists across requests, idle authenticated sessions expire, logout clears authenticated state, and cookie attributes match your local environment. Test Secure only in an appropriate HTTPS setup. Confirm expired or logged-out sessions cannot retrieve protected data. Restore the intended inactivity limit after testing.

**Check:** Why must session settings be configured before initialization? What does HttpOnly protect against, and what doesn't it prevent? Why is a server-side timeout necessary even if a cookie still exists?

## Partie 6 — Front Office, Back Office and access control (pp. 21–25)

**Files:** `Controllers/AuthController.php`, `index.php`, `Views/back-office/admin_space.php`, `Views/back-office/layout_admin.php`, `Views/front-office/user_space.php`.

- Implement `hasRole()`, `requireRole()`, `getAllUsers()`, `countByRole()`, `countAllUsers()` and the admin/home routes. Learn the difference between identity and permissions. Use the user's actual role, not a form-provided role.
- Replace the admin table and counters with real data; display no password values. Add proper role-dependent redirects, navigation and permission checks on each sensitive request. Return HTTP 403 for authenticated users who lack permission; unauthenticated visitors should be handled by the authentication guard.
- The workshop's text describes distinct user/admin spaces; decide and test whether administrators may also access the front office, and enforce your chosen policy consistently. It explicitly guards the admin route; its displayed front-office example uses an authentication-only guard.

**Verify:** After registering disposable accounts, use phpMyAdmin to assign one test account the admin role, as in the workshop. Test the normal user, administrator and logged-out visitor independently. A normal user cannot open the admin route by typing its address. A hidden menu link is not access control. Check that the table and all counters reflect real database rows. Verify the selected policy for admin access to the front office. Prevent direct access to protected view files before relying on protected pages.

**Check:** Why is a role check at login alone insufficient? What happens if an account's permissions change while its existing session is active? How would your application detect that change?

## Partie 7 — Secure and finalize (pp. 25–28)

### 7.1 — Password storage review

**Files:** `Controllers/AuthController.php`, schema and database records.

Verify every account creation path uses appropriate password hashing and every authentication path uses password verification. Inspect disposable database records; no plaintext passwords or password hashes should be displayed in the UI. Understand salts and why matching passwords need not produce identical stored hashes.

### 7.2 — SQL injection

**Files:** `config.php`, `Controllers/AuthController.php`.

Study the distinction between SQL instructions and input data, prepared statements, bound parameters, native versus emulated prepares. Implement native-prepares configuration and protect every application query that accepts data. Review your reads, counts, inserts and updates. Use only the local workshop tests and disposable database.

**Verify:** Normal input behaves correctly; the workshop's SQL-injection test input in the login form is treated as data, does not authenticate a user, and causes no unintended query behavior. Confirm the actual parameterization by reviewing code, not only the failed login result. Use DevTools to inspect how browser input restrictions differ from server protection.

**Check:** Why doesn't checking the input's email format alone solve SQL injection? What distinguishes a parameter from a SQL fragment?

### 7.3 — XSS

**Files:** `Views/front-office/register.php`, `Views/front-office/login.php`, `Views/front-office/user_space.php`, `Views/back-office/admin_space.php`, `Views/front-office/edit_profile.php`, both layouts.

Learn input validation versus output escaping; study `htmlspecialchars()`, `ENT_QUOTES` and UTF-8. Apply context-appropriate escaping to all displayed dynamic text, form values, titles and attributes. Use the workshop's username validation and stored-content test in the isolated lab; for the profile extension use a harmless local test string containing markup in the biography. Do not copy real personal data or execute external scripts.

**Verify:** Invalid usernames are rejected; even data inserted outside ordinary validation is safely rendered as literal text rather than interpreted as markup. A biography containing markup displays as text in both relevant views. Confirm that input validation and output escaping are independent protections.

**Check:** If someone bypasses the registration form and writes directly into the database, where is the last protection before content reaches the browser? Does escaping for HTML necessarily make input safe for every other output context?

### 7.4 — CSRF

**Files:** `Controllers/AuthController.php`, `index.php`, `Views/front-office/register.php`, `Views/front-office/login.php`, `Views/front-office/edit_profile.php` (and logout if you choose a protected state-changing form).

- Learn why automatic session cookies can accompany an unwanted request. Study token generation, cryptographic randomness, representation of random bytes, session storage, passing data to views, hidden form fields and constant-time token comparison.
- Implement the workshop's `getCsrfToken()` and `verifyCsrfToken()` methods and verify tokens before processing protected submissions. Integrate token fields into register/login and the extra profile form; extend the pattern to logout if you implement it as a state-changing POST.

**Verify:** A legitimate submission with its valid token succeeds (assuming other validation succeeds). In your own local browser, test missing and changed token values and a token from a separate session. The server rejects them without writing data or authenticating a user. Inspect form fields and request bodies in DevTools. Test registration, login and profile separately; never share real token values.

**Check:** Why isn't a logged-in session sufficient to prove that a request was intended by the user? Why must the token be checked on the server? Is a hidden field secret from the person operating the browser?

### 7.5 — HTTP security headers

**Files:** `index.php`.

Learn and implement the workshop's `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Content-Security-Policy` and HTTPS-appropriate session cookie configuration (in `session.php`). Understand clickjacking, MIME sniffing, referrer leakage, and CSP as defense in depth. Place header configuration before response content. The static CSS needs no external resources.

**Verify:** Inspect response headers in Network tools on each actual routed page. In a disposable local test page, verify the framing policy rejects framing when configured to do so. Check CSP browser-console behavior and ensure ordinary CSS and forms still work. Confirm the headers apply on the application's real responses.

**Check:** Why do headers need to be sent before HTML? Why does CSP supplement rather than replace proper escaping?

### 7.6 — Final review

Re-run all previous checks with a logged-out visitor, regular user and admin. Inspect stored passwords, query parameterization, role enforcement, session behavior, CSRF failures, dynamic output escaping and HTTP headers. Verify that direct requests to protected view files cannot bypass access checks. Explain the full registration/login/logout flow, from the browser request to the database and back to the response.

The exercise is not complete merely because a page looks correct. Verify both positive and negative cases and explain why each protection works.

## Approved extension — Edit Profile (not a numbered workshop section)

**Files:** `Views/front-office/edit_profile.php`, `Views/front-office/user_space.php`, `Controllers/AuthController.php`, `index.php`, `Models/UserModel.php`.

Implement a minimal profile update for username, email and biography. Define and enforce which account is allowed to be changed. Add server-side validation, uniqueness checks, safe SQL, CSRF verification, appropriate handling of errors and escaped output. Use only the user's authorized identity; do not trust a user-supplied account ID or role. This gives you a state-changing authenticated operation on which to apply the same security mechanisms.

**Verify:** A normal user can modify their own test profile with valid data. Invalid or duplicate values are rejected. A logged-out visitor cannot perform the update, and another account's record cannot be changed without authorization. A missing/changed CSRF token is rejected without modifying data. The biography can include ordinary punctuation and markup-like text and remains safe when displayed. The updated profile is reflected in the database and UI.

**Check:** If a submitted account identifier is changed, which trusted data determines whether that change is allowed? What is the difference between CSRF protection and account ownership verification?

## How to use AI while learning

Start with your own implementation. If stuck, ask for one hint, then a concept explanation, guided debugging, or a minimal partial solution. Ask for the full solution only if needed. After each task, explain the code yourself and test a variation. This guide intentionally contains no completed exercise implementations.
