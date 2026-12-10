<?php

// ============================================================
// TODO IMPORTANT [Partie 3.3] — START HERE: IMPLEMENT ROUTING
// This is your first coding task. Build the central entry point
// and router here yourself. No routing code is supplied.
// ============================================================
declare(strict_types=1); 
 
session_start(); 
 
require_once __DIR__ . '/controllers/AuthController.php'; 
 
$authController = new AuthController(); 
 
$action = $_GET['action'] ?? 'home'; 
switch ($action) { 
  default: 
        http_response_code(404); 
        echo '404 - Page not found'; 
        break; 
};

// TODO [Partie 3.3]: Implement the central entry point.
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
