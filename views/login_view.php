<?php include 'includes/header.php'; ?>

<div class="auth-wrapper">
    <!-- Decorative Left Panel -->
    <div class="auth-decorative">
        <div class="auth-deco-icon">
            <i class="fa-solid fa-compact-disc"></i>
        </div>
        <h2 class="auth-deco-title">Welcome Back</h2>
        <p class="auth-deco-subtitle">
            Your music community awaits. Discover new sounds, review albums, and connect with artists.
        </p>
    </div>

    <!-- Form Panel -->
    <div class="auth-form-panel">
        <div class="auth-form-box">
            <h1 class="auth-title">Sign In</h1>
            <p class="auth-subtitle">Enter your credentials to continue</p>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" hx-boost="false">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control"
                           placeholder="Enter your username" required autocomplete="username">
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-with-toggle">
                        <input type="password" id="password" name="password" class="form-control"
                               placeholder="Enter your password" required autocomplete="current-password">
                        <button type="button" class="pw-toggle" onclick="togglePassword('password', this)">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-full" style="margin-top:0.5rem; padding:0.85rem; font-size:1rem;">
                    <i class="fa-solid fa-right-to-bracket"></i> Sign In
                </button>
            </form>

            <div style="text-align:center; margin-top:1.75rem; padding-top:1.5rem; border-top:1px solid var(--glass-border);">
                <p style="margin:0; font-size:0.875rem;">
                    Don't have an account?
                    <a href="index.php?page=register" style="color:var(--primary); font-weight:600; margin-left:0.25rem;">
                        Sign up free <i class="fa-solid fa-arrow-right" style="font-size:0.75rem;"></i>
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>

<?php include 'includes/footer.php'; ?>
