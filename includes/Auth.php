<?php
/**
 * Authentication and role checks (RBAC).
 *
 * All session handling lives here: registration, login, logout and the
 * guards every protected page calls at the top.
 *
 * @package Polymatheia
 */
final class Auth
{
    /**
     * Pages of each role's menu. Used by the dashboard menu and by the
     * guards, so a page and its menu entry can never disagree.
     *
     * @var array<int, array<string,string>> role_id => [file => label]
     */
    public const MENUS = [
        ROLE_MEMBER => [
            'member-catalog.php'      => 'Κατάλογος βιβλίων',
            'member-reservations.php' => 'Οι κρατήσεις μου',
            'member-loans.php'        => 'Οι δανεισμοί μου',
        ],
        ROLE_LIBRARIAN => [
            'librarian-books.php'        => 'Διαχείριση βιβλίων',
            'librarian-reservations.php' => 'Κρατήσεις',
            'librarian-loans.php'        => 'Δανεισμοί',
        ],
    ];

    /**
     * Creates a new user. Expects data already checked by Validator.
     *
     * @param string $username
     * @param string $email
     * @param string $password Plain password — hashed here, never stored.
     * @param int    $roleId
     * @return string|null Null on success, otherwise the field that clashed
     *                     ('username' or 'email').
     */
    public static function register(string $username, string $email, string $password, int $roleId): ?string
    {
        $db = Database::connection();

        $stmt = $db->prepare('SELECT username, email FROM users WHERE username = ? OR email = ? LIMIT 1');
        $stmt->execute([$username, $email]);
        if ($row = $stmt->fetch()) {
            return strcasecmp($row['email'], $email) === 0 ? 'email' : 'username';
        }

        $stmt = $db->prepare(
            'INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $roleId]);
        return null;
    }

    /**
     * Checks the credentials and opens the session.
     *
     * @param string $email
     * @param string $password
     * @return bool True when the email exists and the password matches.
     */
    public static function login(string $email, string $password): bool
    {
        $stmt = Database::connection()->prepare(
            'SELECT user_id, username, password_hash, role_id FROM users WHERE email = ? LIMIT 1'
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        // New session id after login prevents session fixation.
        session_regenerate_id(true);
        $_SESSION['user_id']  = (int)$user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id']  = (int)$user['role_id'];
        return true;
    }

    /**
     * Destroys the session completely (data, cookie and server file).
     */
    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    /** @return bool True when a user is logged in. */
    public static function check(): bool
    {
        return isset($_SESSION['user_id'], $_SESSION['role_id']);
    }

    /** @return int|null Role id of the logged-in user. */
    public static function roleId(): ?int
    {
        return self::check() ? (int)$_SESSION['role_id'] : null;
    }

    /** @return string Username of the logged-in user ('' when logged out). */
    public static function username(): string
    {
        return (string)($_SESSION['username'] ?? '');
    }

    /**
     * Guard: sends visitors without a session to the login page.
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            flash('Πρέπει να συνδεθείτε για να δείτε αυτή τη σελίδα.', 'warning');
            redirect('login.php');
        }
    }

    /**
     * Guard: lets only the given role through. A logged-in user of the
     * other role gets a 403 "Forbidden Action" page.
     *
     * @param int $roleId ROLE_MEMBER or ROLE_LIBRARIAN.
     */
    public static function requireRole(int $roleId): void
    {
        self::requireLogin();
        if (self::roleId() !== $roleId) {
            http_response_code(403);
            $pageTitle = 'Forbidden Action';
            require __DIR__ . '/forbidden.php';
            exit;
        }
    }

    /**
     * Label of a role, e.g. "Μέλος".
     *
     * @param int|null $roleId
     * @return string
     */
    public static function roleLabel(?int $roleId): string
    {
        return [ROLE_MEMBER => 'Μέλος', ROLE_LIBRARIAN => 'Βιβλιοθηκονόμος'][$roleId] ?? '';
    }
}
