<?php include 'includes/header.php'; ?>

<div class="layout-wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <h2 class="mb-6"><i class="fa-solid fa-cloud-arrow-up"></i> Upload New Release</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <div class="card" style="max-width: 800px;">
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <h4 class="mb-4 text-muted">Album Details</h4>
                    <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label class="form-label">Release Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Artist Name</label>
                            <input type="text" name="artist_name" class="form-control" required value="<?= htmlspecialchars($_SESSION['username']) ?>">
                        </div>
                    </div>

                    <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label class="form-label">Genre</label>
                            <input type="text" name="genre" class="form-control" placeholder="e.g., Shoegaze, Dream Pop" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Release Year</label>
                            <input type="number" name="release_year" class="form-control" required value="<?= date('Y') ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Cover Artwork (JPG/PNG, Max 2MB)</label>
                        <input type="file" name="cover" class="form-control" accept=".jpg,.jpeg,.png" required>
                    </div>

                    <hr style="border: 0; border-top: 1px solid var(--border); margin: 2rem 0;">
                    <h4 class="mb-4 text-muted">Track Details</h4>

                    <div class="form-group">
                        <label class="form-label">Track Title</label>
                        <input type="text" name="track_title" class="form-control" required>
                    </div>

                    <div class="form-group mb-6">
                        <label class="form-label">Audio File (MP3/WAV, Max 10MB)</label>
                        <input type="file" name="audio" class="form-control" accept=".mp3,.wav" required>
                    </div>

                    <button type="submit" class="btn btn-primary" style="font-size: 1.1rem; padding: 0.8rem 2rem;">Upload Release</button>
                </form>
            </div>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>
