<?php
/**
 * Server-side form validation.
 *
 * Mirrors the rules in js/validation.js so the browser and the server
 * agree. The server check is the one that counts: the browser check
 * can be bypassed.
 *
 * @package Polymatheia
 */
final class Validator
{
    /** Username: 3–30 chars, Latin letters, digits, dot, underscore. */
    public const USERNAME_PATTERN = '/^[A-Za-z0-9._]{3,30}$/';

    /** Minimum password length. */
    public const PASSWORD_MIN = 8;

    /** @var array<string,string> field name => error message */
    private array $errors = [];

    /**
     * Validates the registration form.
     *
     * @param array<string,mixed> $data Raw $_POST data.
     * @return bool True when every field is valid.
     */
    public function validateRegistration(array $data): bool
    {
        $this->errors = [];

        $username = trim((string)($data['username'] ?? ''));
        $email    = trim((string)($data['email'] ?? ''));
        $password = (string)($data['password'] ?? '');
        $confirm  = (string)($data['password_confirm'] ?? '');
        $roleId   = (int)($data['role_id'] ?? 0);
        $code     = trim((string)($data['reg_code'] ?? ''));

        if (!preg_match(self::USERNAME_PATTERN, $username)) {
            $this->errors['username'] = 'Το username πρέπει να έχει 3–30 λατινικούς χαρακτήρες, ψηφία, «.» ή «_».';
        }
        $this->checkEmail($email);
        $this->checkPassword($password);
        if ($password !== $confirm) {
            $this->errors['password_confirm'] = 'Οι κωδικοί δεν ταιριάζουν.';
        }
        if (!array_key_exists($roleId, REGISTRATION_CODES)) {
            $this->errors['role_id'] = 'Επιλέξτε ρόλο.';
        } elseif (!hash_equals(REGISTRATION_CODES[$roleId], $code)) {
            // Constant-time comparison so the code can't be guessed by timing.
            $this->errors['reg_code'] = 'Λάθος κωδικός εγγραφής για τον ρόλο που επιλέξατε.';
        }

        return $this->errors === [];
    }

    /**
     * Validates the login form (format only; credentials are checked by Auth).
     *
     * @param array<string,mixed> $data Raw $_POST data.
     * @return bool
     */
    public function validateLogin(array $data): bool
    {
        $this->errors = [];
        $this->checkEmail(trim((string)($data['email'] ?? '')));
        if ((string)($data['password'] ?? '') === '') {
            $this->errors['password'] = 'Συμπληρώστε τον κωδικό.';
        }
        return $this->errors === [];
    }

    /**
     * Adds an error by hand (e.g. "email already taken" found by the DB).
     *
     * @param string $field
     * @param string $message
     */
    public function addError(string $field, string $message): void
    {
        $this->errors[$field] = $message;
    }

    /** @return array<string,string> All errors of the last validation. */
    public function errors(): array
    {
        return $this->errors;
    }

    /** @param string $email */
    private function checkEmail(string $email): void
    {
        if ($email === '' || strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors['email'] = 'Δώστε ένα έγκυρο email.';
        }
    }

    /**
     * Password policy: min length, at least one letter and one digit.
     *
     * @param string $password
     */
    private function checkPassword(string $password): void
    {
        if (strlen($password) < self::PASSWORD_MIN
            || !preg_match('/[A-Za-z]/', $password)
            || !preg_match('/\d/', $password)) {
            $this->errors['password'] = 'Ο κωδικός θέλει τουλάχιστον 8 χαρακτήρες με γράμμα και αριθμό.';
        }
    }
}
