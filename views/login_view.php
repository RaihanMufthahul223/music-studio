<?php include 'includes/header.php'; ?>

<div class="container mt-8" style="max-width: 400px;">
    <div class="card">
        <div class="card-body">
            <h2 class="text-center mb-6">Login to Needle</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
            </form>
            <p class="text-center mt-4">
                Don't have an account? <a href="index.php?page=register">Sign up here</a>.
            </p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
