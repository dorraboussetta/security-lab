<?php

// [Partie 3.3]: Implement the central entry point.

declare(strict_types=1);

session_start();

require_once __DIR__ . '/Controllers/AuthController.php';

$authController = new AuthController();

$action = $_GET['action'] ?? 'home';
switch ($action) {

  case 'register':
    if (AuthController::isAuthenticated()) {
      header('Location: index.php?action=dashboard');
      exit;
    }
    $errors = [];
    $old = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $errors = $authController->register($_POST);
      $old = ['username' => $_POST['username'] ?? '', 'email' => $_POST['email'] ?? ''];

      if (empty($errors)) {
        header('Location: index.php?action=login&registered=1');
        exit;
      }
    }
    require __DIR__ . '/Views/front-office/register.php';   // case 'register'  (same idea in case 'login') 
    break;

  // ---------------- LOGIN ---------------- 
  case 'login':
    if (AuthController::isAuthenticated()) {
      header('Location: index.php?action=dashboard');
      exit;
    }

    $errors = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $errors = $authController->login($_POST);

      if (empty($errors)) {
        $redirect = ($_SESSION['role'] ?? '') === 'admin' ? 'admin' : 'dashboard';
        header('Location: index.php?action=' . $redirect);
        exit;
      }
    }

    require __DIR__ . '/views/login.php';
    break;

  // ---------------- LOGOUT ---------------- 
  case 'logout':
    $authController->logout();
    header('Location: index.php?action=login');
    exit;

  default:
    http_response_code(404);
    echo '404 - Page not found';
    break;
};

// TODO [Partie 3.3 / 5.5]: Integrate session.php here before output and routing.
// The session initialization and configuration exercises are in session.php.
// TODO [Partie 7.5]: Add HTTP security headers.

// TODO IMPORTANT [Partie 3.3]: Write the routing logic here.
// Load and instantiate AuthController, read the requested action,
// dispatch requests and handle unknown actions (404).

// TODO [Partie 4.3]: Implement registration routing, request handling,
// error handling, old input and redirection after successful registration.

// TODO [Partie 4.4 / 5.2]: Implement login routing, request handling and
// authentication / role-based redirection.

// TODO [Partie 5.2]: Implement logout routing and redirection.

// TODO [Partie 5.3]: Implement dashboard routing and authentication checks.
// Handle a missing/deleted account before rendering the protected view.

// TODO [Partie 6.3]: Implement admin routing, role checks and dashboard data.
// TODO [Partie 6.3]: Implement home routing based on authentication and role.

// TODO [Partie 7.4]: Pass CSRF tokens to the appropriate views.

// TODO [Extension — Edit Profile]: Add the edit-profile route, request handling,
// authorization, ownership checks, token verification and result handling.

// No executable routing or session code is provided on purpose.
