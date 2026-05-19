<?php include 'includes/header.php'; ?>

<div class="hero">
    <div class="container">
        <h1>Discover <span>Independent</span> Music</h1>
        <p>Join the community, review your favorite alternative tracks, and support independent artists.</p>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="index.php?page=register" class="btn btn-primary" style="font-size: 1.1rem; padding: 0.8rem 2rem;">Get Started</a>
        <?php endif; ?>
    </div>
</div>

<!-- Search & Filter Bar -->
<div class="container mt-8">
    <form method="GET" action="index.php" class="flex gap-4 items-center" style="flex-wrap: wrap;">
        <input type="hidden" name="page" value="home">
        <input type="text" name="q" class="form-control" placeholder="Search albums or artists..." value="<?= htmlspecialchars($search) ?>" style="flex: 1; min-width: 200px;">
        <select name="genre" class="form-control" style="width: auto; min-width: 150px;">
            <option value="">All Genres</option>
            <?php foreach ($genres as $g): ?>
                <option value="<?= htmlspecialchars($g) ?>" <?= $genre === $g ? 'selected' : '' ?>><?= htmlspecialchars($g) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
        <?php if ($search || $genre): ?>
            <a href="index.php?page=home" class="btn btn-outline"><i class="fa-solid fa-xmark"></i> Clear</a>
        <?php endif; ?>
    </form>
</div>

<div class="container mt-6 mb-8">
    <?php if ($search || $genre): ?>
        <h2 class="mb-6">
            <i class="fa-solid fa-magnifying-glass"></i>
            Results for "<?= htmlspecialchars($search ?: $genre) ?>"
            <span style="font-size: 1rem; font-weight: 400; color: var(--text-muted);">(<?= count($albums) ?> found)</span>
        </h2>
    <?php else: ?>
        <h2 class="mb-6"><i class="fa-solid fa-fire"></i> Latest Releases</h2>
    <?php endif; ?>

    <?php if (count($albums) > 0): ?>
        <div class="grid albums-grid">
            <?php foreach ($albums as $album): ?>
                <div class="card">
                    <img src="uploads/covers/<?= htmlspecialchars($album['cover_image']) ?>" alt="Cover" class="card-img" onerror="this.src='https://via.placeholder.com/300x300?text=No+Cover'">
                    <div class="card-body">
                        <h3 style="font-size: 1.1rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($album['title']) ?>">
                            <?= htmlspecialchars($album['title']) ?>
                        </h3>
                        <p class="mb-2" style="color: var(--primary); font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            <?= htmlspecialchars($album['artist_name']) ?>
                        </p>
                        <div class="flex justify-between items-center" style="margin-top: auto;">
                            <div>
                                <span class="badge badge-secondary"><?= htmlspecialchars($album['genre'] ?: 'Unknown') ?></span>
                                <?php if ($album['avg_rating']): ?>
                                    <span class="stars" style="font-size: 0.8rem; margin-left: 0.5rem;">
                                        <i class="fa-solid fa-star"></i> <?= $album['avg_rating'] ?>
                                        <span style="color: var(--text-muted); font-size: 0.75rem;">(<?= $album['review_count'] ?>)</span>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <a href="index.php?page=album_detail&id=<?= $album['id'] ?>" class="btn btn-outline" style="padding: 0.3rem 0.6rem; font-size: 0.9rem;">View <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 4rem; background: var(--bg-card); border-radius: var(--radius); border: 1px solid var(--border);">
            <i class="fa-solid fa-compact-disc fa-3x mb-4" style="color: var(--text-muted);"></i>
            <h3>No albums found</h3>
            <p>Try a different search term or genre filter.</p>
            <?php if ($search || $genre): ?>
                <a href="index.php?page=home" class="btn btn-primary mt-4">View All Albums</a>
            <?php else: ?>
                <p>Be the first to upload an album!</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
