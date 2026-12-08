<?php
/**
 * Shared helper functions.
 *
 * @package Polymatheia
 */

/**
 * Escapes a value for safe HTML output (prevents XSS).
 *
 * @param mixed $value
 * @return string
 */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Sends a redirect and stops the script.
 *
 * @param string $path Relative path, e.g. 'dashboard.php'.
 * @return never
 */
function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

/**
 * Stores a one-time message shown on the next page.
 *
 * @param string $message
 * @param string $type success | error | warning | info
 */
function flash(string $message, string $type = 'info'): void
{
    $_SESSION['flash'][] = ['message' => $message, 'type' => $type];
}

/**
 * Returns and clears the pending flash messages.
 *
 * @return array<int, array{message:string,type:string}>
 */
function take_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

/**
 * Returns the CSRF token of this session, creating it on first use.
 *
 * @return string
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/**
 * Hidden input carrying the CSRF token, for use inside forms.
 *
 * @return string
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

/**
 * True when the posted CSRF token matches the session token.
 *
 * @return bool
 */
function csrf_valid(): bool
{
    return isset($_POST['csrf']) && hash_equals(csrf_token(), (string)$_POST['csrf']);
}

/**
 * Previously submitted value of a field, escaped, to refill a form.
 *
 * @param string $field
 * @return string
 */
function old(string $field): string
{
    return e($_POST[$field] ?? '');
}

/**
 * Renders the error message of a field (or nothing).
 *
 * @param array<string,string> $errors
 * @param string               $field
 * @return string
 */
function field_error(array $errors, string $field): string
{
    return '<small class="field-error" data-error-for="' . e($field) . '">'
        . e($errors[$field] ?? '') . '</small>';
}

/**
 * Renders a placeholder page of the dashboard (pages filled in Part B).
 *
 * @param string $title       Page heading.
 * @param string $description What the page will do in Part B.
 */
function render_placeholder(string $title, string $description): void
{
    $pageTitle = $title;
    require __DIR__ . '/header.php';
    require __DIR__ . '/dashboard-menu.php';
    echo '<section class="dash-content">';
    echo '<h1>' . e($title) . '</h1>';
    echo '<div class="placeholder"><span class="placeholder-icon" aria-hidden="true">🛠️</span>';
    echo '<p>' . e($description) . '</p>';
    echo '<p class="muted">Η λειτουργία θα υλοποιηθεί στο Β΄ Μέρος της εργασίας.</p></div>';
    echo '</section></div>';
    require __DIR__ . '/footer.php';
}
