<?php include 'includes/header.php'; ?>

<div class="container mt-8" style="max-width: 500px;">
    <div class="card">
        <div class="card-body">
            <h2 class="text-center mb-6">Create an Account</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">I want to join as</label>
                    <select name="role" class="form-control" required>
                        <option value="member">Listener / Member</option>
                        <option value="artist">Artist / Musician</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
            </form>
            <p class="text-center mt-4">
                Already have an account? <a href="index.php?page=login">Login here</a>.
            </p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
