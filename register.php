<?php
/**
 * User registration form and handling.
 *
 * GET  → shows the form.
 * POST → validates (Validator), checks the registration code, stores
 *        the user with a hashed password (Auth::register) and sends
 *        them to the login page.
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
    } elseif ($validator->validateRegistration($_POST)) {
        $clash = Auth::register(
            trim($_POST['username']),
            trim($_POST['email']),
            $_POST['password'],
            (int)$_POST['role_id']
        );
        if ($clash === null) {
            flash('Η εγγραφή ολοκληρώθηκε ως ' . Auth::roleLabel((int)$_POST['role_id'])
                . '. Συνδεθείτε με το email και τον κωδικό σας.', 'success');
            redirect('login.php');
        }
        $validator->addError($clash, $clash === 'email'
            ? 'Υπάρχει ήδη λογαριασμός με αυτό το email.'
            : 'Το username χρησιμοποιείται ήδη.');
    }
    $errors = $validator->errors();
}

$pageTitle = 'Εγγραφή';
require __DIR__ . '/includes/header.php';
$selectedRole = (int)($_POST['role_id'] ?? 0);
?>
<section class="container narrow auth-page">
    <div class="card auth-card">
        <h1>Εγγραφή</h1>
        <p class="muted">Ο κωδικός εγγραφής δίνεται από τη Διεύθυνση της βιβλιοθήκης.</p>

        <?php if (isset($errors['form'])): ?>
            <div class="alert alert-error"><?= e($errors['form']) ?></div>
        <?php elseif ($errors): ?>
            <div class="alert alert-error">Η εγγραφή απορρίφθηκε. Διορθώστε τα πεδία με κόκκινο.</div>
        <?php endif; ?>

        <form method="post" action="register.php" class="form" data-validate="register" novalidate>
            <?= csrf_field() ?>
            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" autocomplete="username"
                       value="<?= old('username') ?>" required minlength="3" maxlength="30"
                       pattern="[A-Za-z0-9._]{3,30}">
                <?= field_error($errors, 'username') ?>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" autocomplete="email"
                       value="<?= old('email') ?>" required maxlength="255">
                <?= field_error($errors, 'email') ?>
            </div>
            <div class="field-row">
                <div class="field">
                    <label for="password">Κωδικός</label>
                    <input id="password" name="password" type="password" autocomplete="new-password"
                           required minlength="8">
                    <small class="hint">Τουλάχιστον 8 χαρακτήρες, με γράμμα και αριθμό.</small>
                    <?= field_error($errors, 'password') ?>
                </div>
                <div class="field">
                    <label for="password_confirm">Επιβεβαίωση κωδικού</label>
                    <input id="password_confirm" name="password_confirm" type="password"
                           autocomplete="new-password" required>
                    <?= field_error($errors, 'password_confirm') ?>
                </div>
            </div>
            <fieldset class="field role-choice">
                <legend>Ρόλος</legend>
                <label class="radio-card">
                    <input type="radio" name="role_id" value="<?= ROLE_MEMBER ?>" required
                        <?= $selectedRole === ROLE_MEMBER ? 'checked' : '' ?>>
                    <span><strong>Μέλος</strong><small>Κρατήσεις και δανεισμοί</small></span>
                </label>
                <label class="radio-card">
                    <input type="radio" name="role_id" value="<?= ROLE_LIBRARIAN ?>"
                        <?= $selectedRole === ROLE_LIBRARIAN ? 'checked' : '' ?>>
                    <span><strong>Βιβλιοθηκονόμος</strong><small>Διαχείριση συλλογής</small></span>
                </label>
                <?= field_error($errors, 'role_id') ?>
            </fieldset>
            <div class="field">
                <label for="reg_code">Ειδικός κωδικός εγγραφής</label>
                <input id="reg_code" name="reg_code" type="text" autocomplete="off"
                       value="<?= old('reg_code') ?>" required maxlength="20">
                <?= field_error($errors, 'reg_code') ?>
            </div>
            <button class="btn btn-primary btn-block" type="submit">Δημιουργία λογαριασμού</button>
        </form>
        <p class="auth-switch">Έχετε ήδη λογαριασμό; <a href="login.php">Σύνδεση</a></p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php';
