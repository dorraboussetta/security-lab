<?php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../Models/UserModel.php';

class AuthController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnexion();
    }

    // TODO [Partie 4.1]: Implement isAuthenticated().

    // TODO [Partie 4.1]: Implement existsByEmailOrUsername() and insertUser().
    // TODO [Partie 4.1 / 7.2]: Write the database queries and protect them against SQL injection.

    // TODO [Partie 4.1]: Implement register(): submitted data, validation,
    // duplicate accounts, password storage, default role and errors.

    // TODO [Partie 5.1]: Implement findByEmail() and login().
    // TODO [Partie 5.1]: Verify credentials, use generic errors, initialize
    // authenticated session state and protect against session fixation.

    // TODO [Partie 5.1 / 5.5]: Implement logout() and clear the session cookie.

    // TODO [Partie 5.3]: Implement findById() and requireAuth().

    // TODO [Partie 6.1]: Implement hasRole() and requireRole().
    // TODO [Partie 6.1]: Implement getAllUsers(), countAllUsers(), countByRole().

    // TODO [Partie 7.3]: Keep input validation and output escaping distinct.
    // Output escaping belongs in the views, not in database storage.

    // TODO [Partie 7.4]: Implement getCsrfToken() and verifyCsrfToken().
    // TODO [Partie 7.4]: Add CSRF verification to register(), login(),
    // and the state-changing actions in the additional profile exercise.

    // TODO [Extension — Edit Profile]: Implement profile update, ownership
    // verification, validation, uniqueness checks and database persistence.
}
