<?php
/**
 * User login form and handling.
 *
 * POST → validates the format, checks the credentials with
 * password_verify (Auth::login), stores user_id, username and role_id
 * in the session and redirects to the shared dashboard.
 *
 * @package Polymatheia
 */
require __DIR__ . '/includes/bootstrap.php';

if (Auth::check()) {
    redirect('dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validator = new Validator();

    if (!csrf_valid()) {
        $validator->addError('form', 'Η φόρμα έληξε. Δοκιμάστε ξανά.');
    } elseif ($validator->validateLogin($_POST)) {
        if (Auth::login(trim($_POST['email']), $_POST['password'])) {
            flash('Καλώς ήρθατε, ' . Auth::username() . '!', 'success');
            redirect('dashboard.php');
        }
        // Same message for unknown email and wrong password: no account enumeration.
        $validator->addError('form', 'Λάθος email ή κωδικός.');
    }
    $errors = $validator->errors();
}

$pageTitle = 'Σύνδεση';
require __DIR__ . '/includes/header.php';
?>
<section class="container narrow auth-page">
    <div class="card auth-card">
        <h1>Σύνδεση</h1>
        <p class="muted">Συνδεθείτε με το email και τον κωδικό σας.</p>

        <?php if (isset($errors['form'])): ?>
            <div class="alert alert-error"><?= e($errors['form']) ?></div>
        <?php endif; ?>

        <form method="post" action="login.php" class="form" data-validate="login" novalidate>
            <?= csrf_field() ?>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" autocomplete="email"
                       value="<?= old('email') ?>" required>
                <?= field_error($errors, 'email') ?>
            </div>
            <div class="field">
                <label for="password">Κωδικός</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
                <?= field_error($errors, 'password') ?>
            </div>
            <button class="btn btn-primary btn-block" type="submit">Σύνδεση</button>
        </form>
        <p class="auth-switch">Δεν έχετε λογαριασμό; <a href="register.php">Εγγραφή</a></p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php';
