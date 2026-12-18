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

    // ============================================================== 
    // SESSION STATE 
    // ============================================================== 

    public static function isAuthenticated(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    // ============================================================== 
    // DATA ACCESS (prepared statements - SQL injection protection) 
    // ============================================================== 

    private function existsByEmailOrUsername(string $email, string $username): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM users WHERE email = :email OR username = 
:username LIMIT 1');
        $stmt->execute(['email' => $email, 'username' => $username]);
        return (bool) $stmt->fetch();
    }

    private function insertUser(UserModel $user): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password, role) VALUES (:username, :email,
             :password, :role)'
        );

        return $stmt->execute([
            'username' => $user->getUsername(),
            'email'    => $user->getEmail(),
            'password' => $user->getPassword(),
            'role'     => $user->getRole(),
        ]);
    }

    // ============================================================== 
    // REGISTER 
    // ==============================================================  
    public function register(array $post): array
    {
        $errors = [];

        $username        = trim($post['username'] ?? '');
        $email           = trim($post['email'] ?? '');
        $password        = $post['password'] ?? '';
        $passwordConfirm = $post['password_confirm'] ?? '';

        if ($username === '' || $email === '' || $password === '') {
            $errors[] = "All fields are required.";
        }
        if (!preg_match('/^[a-zA-Z0-9_\-]{3,50}$/', $username)) {
            $errors[] = "Username must be 3 to 50 characters (letters, digits, _ or -).";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email address.";
        }

        if (strlen($password) < 8) {
            $errors[] = "Password must be at least 8 characters long.";
        }

        if ($password !== $passwordConfirm) {
            $errors[] = "Passwords do not match.";
        }

        if (!empty($errors)) {
            return $errors;
        }

        if ($this->existsByEmailOrUsername($email, $username)) {
            $errors[] = "This email or username is already taken.";
            return $errors;
        }
        // Secure password hashing (bcrypt via password_hash) 
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Build the entity (role forced to 'user' - no self-promotion to admin) 
        $user = new UserModel();
        $user->setUsername($username);
        $user->setEmail($email);
        $user->setPassword($hashedPassword);
        $user->setRole('user');

        if (!$this->insertUser($user)) {
            $errors[] = "An error occurred while creating your account.";
        }

        return $errors; // empty array = success 
    }



    // TODO [7.2]: Write the database queries and protect them against SQL injection.


    // ============================================================== 
    // LOGIN 
    // ============================================================== 
    private function findByEmail(string $email): ?UserModel
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        return $row ? UserModel::fromArray($row) : null;
    }
    public function login(array $post): array
    {
        $errors = [];

        $email    = trim($post['email'] ?? '');
        $password = $post['password'] ?? '';

        if ($email === '' || $password === '') {
            $errors[] = "Please enter your email and password.";
            return $errors;
        }

        $user = $this->findByEmail($email);

        // Deliberately generic message (never reveal whether the email exists) 
        if (!$user || !password_verify($password, $user->getPassword())) {
            $errors[] = "Incorrect email or password.";
            return $errors;
        }

        // Regenerate the session ID: protects against session fixation 
        session_regenerate_id(true);

        $_SESSION['user_id']       = $user->getId();
        $_SESSION['username']      = $user->getUsername();
        $_SESSION['role']          = $user->getRole();
        $_SESSION['last_activity'] = time();

        return []; // success 
    }

    // ============================================================== 
    // LOGOUT 
    // ============================================================== 
    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    }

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
