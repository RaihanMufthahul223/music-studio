<?php include 'includes/header.php'; ?>

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-grid"></div>

    <div class="container" style="position:relative; z-index:1;">
        <div class="hero-eyebrow">
            <i class="fa-solid fa-bolt"></i>
            Independent Music Community
        </div>

        <h1>
            Discover <span class="gradient-text">Independent</span><br>Music You'll Love
        </h1>
        <p>
            Join the community — review your favorite alternative tracks,
            build your collection, and support independent artists.
        </p>

        <div class="hero-actions">
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="index.php?page=register" class="btn btn-primary" style="font-size:1rem; padding:0.85rem 2.2rem;">
                    <i class="fa-solid fa-rocket"></i> Get Started Free
                </a>
                <a href="index.php?page=login" class="btn btn-outline" style="font-size:1rem; padding:0.85rem 2rem;">
                    <i class="fa-solid fa-right-to-bracket"></i> Sign In
                </a>
            <?php else: ?>
                <a href="index.php?page=dashboard" class="btn btn-primary" style="font-size:1rem; padding:0.85rem 2rem;">
                    <i class="fa-solid fa-chart-line"></i> Go to Dashboard
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- SEARCH & FILTER -->
<div class="container">
    <form method="GET" action="index.php" id="searchForm">
        <input type="hidden" name="page" value="home">
        <div class="search-bar-wrapper">
            <div class="search-input-wrapper">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="q" placeholder="Search albums, artists, genres…"
                       value="<?= htmlspecialchars($search) ?>" id="searchInput" autocomplete="off">
            </div>
            <div class="search-divider"></div>
            <select name="genre" class="search-genre-select" onchange="this.form.submit()">
                <option value="">All Genres</option>
                <?php foreach ($genres as $g): ?>
                    <option value="<?= htmlspecialchars($g) ?>" <?= $genre === $g ? 'selected' : '' ?>>
                        <?= htmlspecialchars($g) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary" style="flex-shrink:0;">
                <i class="fa-solid fa-magnifying-glass"></i> Search
            </button>
            <?php if ($search || $genre): ?>
                <a href="index.php?page=home" class="btn btn-ghost" style="flex-shrink:0;">
                    <i class="fa-solid fa-xmark"></i> Clear
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- ALBUMS SECTION -->
<div class="container mb-8">
    <div class="section-header">
        <?php if ($search || $genre): ?>
            <h2 class="section-title">
                <i class="fa-solid fa-magnifying-glass"></i>
                Results for "<?= htmlspecialchars($search ?: $genre) ?>"
                <span style="font-size:0.9rem; font-weight:400; color:var(--text-faint); margin-left:0.5rem;">
                    (<?= count($albums) ?> found)
                </span>
            </h2>
            <a href="index.php?page=home" class="btn btn-ghost" style="font-size:0.85rem;">
                <i class="fa-solid fa-xmark"></i> Clear
            </a>
        <?php else: ?>
            <h2 class="section-title">
                <i class="fa-solid fa-fire"></i> Latest Releases
            </h2>
        <?php endif; ?>
    </div>

    <?php if (count($albums) > 0): ?>
        <div class="grid albums-grid">
            <?php foreach ($albums as $i => $album): ?>
                <div class="card album-card" style="animation: fadeInUp 0.4s <?= $i * 0.06 ?>s ease both;">
                    <div class="card-img-wrapper">
                        <img src="uploads/covers/<?= htmlspecialchars($album['cover_image']) ?>"
                             alt="<?= htmlspecialchars($album['title']) ?>"
                             class="card-img"
                             onerror="this.src='https://via.placeholder.com/400x300/111120/a855f7?text=♪'">
                        <div class="card-overlay">
                            <div class="overlay-play">
                                <i class="fa-solid fa-play" style="margin-left:2px;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <h3 style="font-size:1rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin-bottom:0.25rem;"
                            title="<?= htmlspecialchars($album['title']) ?>">
                            <?= htmlspecialchars($album['title']) ?>
                        </h3>
                        <p style="color:var(--primary); font-weight:600; font-size:0.85rem; margin-bottom:0.75rem;
                                  white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                            <?= htmlspecialchars($album['artist_name']) ?>
                        </p>
                        <div class="flex justify-between items-center">
                            <div style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap;">
                                <span class="badge badge-secondary"><?= htmlspecialchars($album['genre'] ?: 'Unknown') ?></span>
                                <?php if ($album['avg_rating']): ?>
                                    <span class="stars" style="font-size:0.78rem;">
                                        <i class="fa-solid fa-star"></i>
                                        <span style="color:var(--text-muted); font-size:0.78rem;">
                                            <?= $album['avg_rating'] ?> (<?= $album['review_count'] ?>)
                                        </span>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <a href="index.php?page=album_detail&id=<?= $album['id'] ?>"
                               class="btn btn-outline" style="padding:0.3rem 0.7rem; font-size:0.8rem; flex-shrink:0;">
                                View <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <span class="empty-state-icon"><i class="fa-solid fa-compact-disc"></i></span>
            <h3>No albums found</h3>
            <p>Try a different search term or browse all genres.</p>
            <?php if ($search || $genre): ?>
                <a href="index.php?page=home" class="btn btn-primary">View All Albums</a>
            <?php else: ?>
                <?php if (isset($_SESSION['user_id']) && (($_SESSION['role'] ?? '') === 'artist' || ($_SESSION['role'] ?? '') === 'admin')): ?>
                    <a href="index.php?page=upload_track" class="btn btn-primary">Upload First Release</a>
                <?php else: ?>
                    <p style="font-size:0.85rem;">Be the first to upload an album!</p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
