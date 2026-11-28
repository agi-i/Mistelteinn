<?php
$error = session()->getFlashdata('error');
?>

<?= view('partials/header', ['pageTitle' => 'Staff Login - Mistelteinn']) ?>

<style>
    .login-layout {
        display: flex;
        justify-content: center;
        padding: 48px 16px;
    }
    .login-card {
        width: 100%;
        max-width: 440px;
    }
    .login-intro {
        margin: 0 0 22px;
        color: #475569;
        font-size: 14px;
        line-height: 1.5;
    }
    .login-field {
        margin-bottom: 18px;
    }
    .login-field label {
        display: block;
        margin-bottom: 6px;
        color: #2c3e50;
        font-size: 14px;
        font-weight: bold;
    }
    .login-field input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #ffffff;
        color: #333333;
        font: inherit;
    }
    .login-field input:focus {
        outline: none;
        border-color: var(--brand-blue);
        box-shadow: 0 0 0 3px rgba(28, 143, 247, 0.15);
    }
    .login-submit {
        width: 100%;
        margin-top: 4px;
    }
    @media (max-width: 600px) {
        .login-layout {
            padding: 24px 0;
        }
    }
</style>

<main class="login-layout">
    <section class="card login-card">
        <div class="page-header">
            <h1>Staff Login</h1>
        </div>

        <p class="login-intro">Sign in to manage the Mistelteinn flower shop.</p>

        <?php if ($error): ?>
            <div class="alert alert-error" role="alert"><?= esc($error) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= site_url('/login') ?>">
            <?= csrf_field() ?>

            <div class="login-field">
                <label for="username">Username</label>
                <input
                    id="username"
                    type="text"
                    name="username"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="login-field">
                <label for="password">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-accent login-submit">Login</button>
        </form>
    </section>
</main>

    </div>
<?= view('partials/footer') ?>
</body>
</html>
