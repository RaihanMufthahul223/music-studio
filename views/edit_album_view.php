<?php include 'includes/header.php'; ?>

<div class="layout-wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <h2 class="mb-6"><i class="fa-solid fa-pen-to-square"></i> Edit Release</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <div class="card" style="max-width: 800px;">
            <div class="card-body">
                <form action="" method="POST">
                    <?= csrf_field() ?>
                    <h4 class="mb-4 text-muted">Update Album Details</h4>
                    <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label class="form-label">Release Title</label>
                            <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($album['title']) ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Artist Name</label>
                            <input type="text" name="artist_name" class="form-control" required value="<?= htmlspecialchars($album['artist_name']) ?>">
                        </div>
                    </div>

                    <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label class="form-label">Genre</label>
                            <input type="text" name="genre" class="form-control" value="<?= htmlspecialchars($album['genre']) ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Release Year</label>
                            <input type="number" name="release_year" class="form-control" required value="<?= htmlspecialchars($album['release_year']) ?>">
                        </div>
                    </div>

                    <div class="form-group mb-6">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($album['description']) ?></textarea>
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" class="btn btn-primary" style="font-size: 1.1rem; padding: 0.8rem 2rem;">Save Changes</button>
                        <a href="index.php?page=album_detail&id=<?= $album['id'] ?>" class="btn btn-outline" style="font-size: 1.1rem; padding: 0.8rem 2rem;">View Album</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>
