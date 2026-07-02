<?php include 'includes/header.php'; ?>

<div class="auth-wrapper">
    <!-- Decorative Left Panel -->
    <div class="auth-decorative">
        <div class="auth-deco-icon">
            <i class="fa-solid fa-headphones"></i>
        </div>
        <h2 class="auth-deco-title">Join the Community</h2>
        <p class="auth-deco-subtitle">
            Upload your music, write reviews, and grow your audience with thousands of music lovers.
        </p>

        <!-- Floating feature pills -->
        <div style="display:flex; flex-wrap:wrap; gap:0.6rem; justify-content:center; margin-top:2rem; position:relative; z-index:1;">
            <span style="background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.12); color:rgba(255,255,255,0.7); padding:0.35rem 0.85rem; border-radius:9999px; font-size:0.78rem;">
                <i class="fa-solid fa-music"></i> Upload Tracks
            </span>
            <span style="background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.12); color:rgba(255,255,255,0.7); padding:0.35rem 0.85rem; border-radius:9999px; font-size:0.78rem;">
                <i class="fa-solid fa-star"></i> Write Reviews
            </span>
            <span style="background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.12); color:rgba(255,255,255,0.7); padding:0.35rem 0.85rem; border-radius:9999px; font-size:0.78rem;">
                <i class="fa-solid fa-bookmark"></i> Save Collection
            </span>
        </div>
    </div>

    <!-- Form Panel -->
    <div class="auth-form-panel">
        <div class="auth-form-box">
            <h1 class="auth-title">Create Account</h1>
            <p class="auth-subtitle">Join for free — it only takes a minute</p>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" hx-boost="false">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control"
                           placeholder="Choose a username" required autocomplete="username">
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control"
                           placeholder="you@example.com" required autocomplete="email">
                </div>

                <div class="form-group">
                    <label class="form-label" for="reg_password">Password</label>
                    <div class="input-with-toggle">
                        <input type="password" id="reg_password" name="password" class="form-control"
                               placeholder="Min. 8 chars, 1 Upper, 1 Lower, 1 Num, 1 Symbol" required minlength="8" autocomplete="new-password">
                        <button type="button" class="pw-toggle" onclick="togglePassword('reg_password', this)">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    <small style="display:block; margin-top:0.35rem; color:var(--text-muted); font-size:0.75rem;">Password must be at least 8 characters and contain at least one uppercase letter, one lowercase letter, one number, and one special character.</small>
                </div>

                <div class="form-group">
                    <label class="form-label">I want to join as</label>
                    <div class="role-cards" id="roleCards">
                        <div class="role-card selected" onclick="selectRole('member')" id="card-member">
                            <div class="role-icon">🎧</div>
                            <div class="role-name">Listener</div>
                        </div>
                        <div class="role-card" onclick="selectRole('artist')" id="card-artist">
                            <div class="role-icon">🎤</div>
                            <div class="role-name">Artist</div>
                        </div>
                    </div>
                    <input type="hidden" name="role" id="roleInput" value="member">
                </div>

                <button type="submit" class="btn btn-primary w-full" style="margin-top:0.5rem; padding:0.85rem; font-size:1rem;">
                    <i class="fa-solid fa-user-plus"></i> Create Account
                </button>
            </form>

            <div style="text-align:center; margin-top:1.75rem; padding-top:1.5rem; border-top:1px solid var(--glass-border);">
                <p style="margin:0; font-size:0.875rem;">
                    Already have an account?
                    <a href="index.php?page=login" style="color:var(--primary); font-weight:600; margin-left:0.25rem;">
                        Sign in <i class="fa-solid fa-arrow-right" style="font-size:0.75rem;"></i>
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

function selectRole(role) {
    document.getElementById('roleInput').value = role;
    document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
    document.getElementById('card-' + role).classList.add('selected');
}
</script>

<?php include 'includes/footer.php'; ?>
