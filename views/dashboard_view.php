<?php include 'includes/header.php'; ?>

<div class="layout-wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <!-- Welcome Header -->
        <div style="margin-bottom:2rem;">
            <h2 style="font-size:1.6rem; margin-bottom:0.25rem;">
                Welcome back, <?= htmlspecialchars($_SESSION['username']) ?>! 👋
            </h2>
            <p style="margin:0;">
                <span class="badge badge-primary" style="text-transform:capitalize; font-size:0.78rem;">
                    <i class="fa-solid fa-circle-dot" style="font-size:0.5rem;"></i>
                    <?= htmlspecialchars($role) ?>
                </span>
            </p>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <?= htmlspecialchars($flash) ?>
            </div>
        <?php endif; ?>

        <!-- Stats Cards (Admin) -->
        <?php if ($role === 'admin'): ?>
            <div class="stats-grid" style="margin-bottom:2rem;">
                <div class="stat-card" style="--stat-color:#a855f7; --stat-color-bg:rgba(168,85,247,0.12);">
                    <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                    <div class="stat-value" data-count="<?= $stats['users'] ?>"><?= $stats['users'] ?></div>
                    <div class="stat-label">Total Users</div>
                </div>
                <div class="stat-card" style="--stat-color:#ec4899; --stat-color-bg:rgba(236,72,153,0.12);">
                    <div class="stat-icon"><i class="fa-solid fa-compact-disc"></i></div>
                    <div class="stat-value" data-count="<?= $stats['albums'] ?>"><?= $stats['albums'] ?></div>
                    <div class="stat-label">Total Albums</div>
                </div>
                <div class="stat-card" style="--stat-color:#f59e0b; --stat-color-bg:rgba(245,158,11,0.12);">
                    <div class="stat-icon"><i class="fa-solid fa-star"></i></div>
                    <div class="stat-value" data-count="<?= $stats['reviews'] ?>"><?= $stats['reviews'] ?></div>
                    <div class="stat-label">Total Reviews</div>
                </div>
                <div class="stat-card" style="--stat-color:#f43f5e; --stat-color-bg:rgba(244,63,94,0.12);">
                    <div class="stat-icon"><i class="fa-solid fa-flag"></i></div>
                    <div class="stat-value" data-count="<?= $stats['flagged'] ?>"><?= $stats['flagged'] ?></div>
                    <div class="stat-label">
                        <?php if ($stats['flagged'] > 0): ?>
                            <a href="index.php?page=admin_reviews" style="color:var(--danger); font-size:0.8rem;">
                                Flagged — Review <i class="fa-solid fa-arrow-right" style="font-size:0.7rem;"></i>
                            </a>
                        <?php else: ?>
                            Flagged Reviews
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Quick Cards -->
        <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:1.25rem; margin-bottom:2rem;">
            <!-- My Recent Reviews -->
            <div class="card no-hover">
                <div class="card-body">
                    <h3 style="display:flex; align-items:center; gap:0.6rem; margin-bottom:1.25rem;">
                        <span style="width:32px; height:32px; border-radius:8px; background:rgba(245,158,11,0.15);
                                     display:flex; align-items:center; justify-content:center; color:#f59e0b;">
                            <i class="fa-solid fa-star" style="font-size:0.85rem;"></i>
                        </span>
                        My Recent Reviews
                    </h3>
                    <?php if (count($reviews) > 0): ?>
                        <ul style="list-style:none;">
                            <?php foreach ($reviews as $rev): ?>
                                <li style="padding:0.75rem 0; border-bottom:1px solid var(--glass-border);">
                                    <a href="index.php?page=album_detail&id=<?= $rev['album_id'] ?>"
                                       style="font-weight:600; color:var(--text-main); font-size:0.9rem;">
                                        <?= htmlspecialchars($rev['title']) ?>
                                    </a>
                                    <div class="stars" style="font-size:0.75rem; margin:0.2rem 0;">
                                        <?= str_repeat('<i class="fa-solid fa-star"></i>', $rev['rating']) ?>
                                        <?= str_repeat('<i class="fa-regular fa-star"></i>', 5 - $rev['rating']) ?>
                                    </div>
                                    <p style="font-size:0.82rem; color:var(--text-faint); margin:0;">
                                        <?= htmlspecialchars(mb_substr($rev['content'], 0, 70)) ?><?= mb_strlen($rev['content']) > 70 ? '…' : '' ?>
                                    </p>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <div style="text-align:center; padding:2rem 0;">
                            <i class="fa-regular fa-star fa-2x" style="color:var(--text-faint); margin-bottom:0.75rem; display:block;"></i>
                            <p style="font-size:0.875rem; margin-bottom:1rem;">No reviews written yet.</p>
                            <a href="index.php?page=home" class="btn btn-outline" style="font-size:0.85rem;">Explore Albums</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card no-hover">
                <div class="card-body">
                    <h3 style="display:flex; align-items:center; gap:0.6rem; margin-bottom:1.25rem;">
                        <span style="width:32px; height:32px; border-radius:8px; background:var(--primary-light);
                                     display:flex; align-items:center; justify-content:center; color:var(--primary);">
                            <i class="fa-solid fa-bolt" style="font-size:0.85rem;"></i>
                        </span>
                        Quick Actions
                    </h3>
                    <div style="display:flex; flex-direction:column; gap:0.6rem;">
                        <a href="index.php?page=home" class="btn btn-ghost" style="justify-content:flex-start; text-align:left; gap:0.75rem;">
                            <i class="fa-solid fa-compass" style="color:var(--primary);"></i> Browse All Music
                        </a>
                        <a href="index.php?page=profile" class="btn btn-ghost" style="justify-content:flex-start; text-align:left; gap:0.75rem;">
                            <i class="fa-solid fa-bookmark" style="color:var(--accent);"></i> My Collection
                        </a>
                        <?php if ($role === 'artist' || $role === 'admin'): ?>
                            <a href="index.php?page=upload_track" class="btn btn-primary" style="justify-content:flex-start; text-align:left; gap:0.75rem;">
                                <i class="fa-solid fa-cloud-arrow-up"></i> Upload New Release
                            </a>
                        <?php endif; ?>
                        <?php if ($role === 'admin'): ?>
                            <a href="index.php?page=admin_reviews" class="btn btn-ghost" style="justify-content:flex-start; text-align:left; gap:0.75rem; color:var(--danger);">
                                <i class="fa-solid fa-shield-halved" style="color:var(--danger);"></i>
                                Moderation
                                <?php if ($stats['flagged'] > 0): ?>
                                    <span class="badge badge-danger" style="margin-left:auto;"><?= $stats['flagged'] ?></span>
                                <?php endif; ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Releases (Artist / Admin) -->
        <?php if (($role === 'artist' || $role === 'admin') && count($my_albums) > 0): ?>
            <div>
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fa-solid fa-music"></i>
                        My Releases
                        <span style="font-size:0.9rem; font-weight:400; color:var(--text-faint);">(<?= count($my_albums) ?>)</span>
                    </h3>
                    <a href="index.php?page=upload_track" class="btn btn-primary" style="font-size:0.85rem;">
                        <i class="fa-solid fa-plus"></i> Upload New
                    </a>
                </div>
                <div class="card no-hover" style="overflow:hidden;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Album</th>
                                <th>Genre</th>
                                <th>Year</th>
                                <th>Reviews</th>
                                <th>Rating</th>
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($my_albums as $alb): ?>
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-4">
                                            <img src="uploads/covers/<?= htmlspecialchars($alb['cover_image']) ?>"
                                                 alt="cover"
                                                 style="width:44px; height:44px; object-fit:cover; border-radius:8px; border:1px solid var(--glass-border);"
                                                 onerror="this.src='https://via.placeholder.com/44/111120/a855f7?text=♪'">
                                            <div>
                                                <div style="font-weight:600; font-size:0.875rem;"><?= htmlspecialchars($alb['title']) ?></div>
                                                <div style="font-size:0.78rem; color:var(--primary);"><?= htmlspecialchars($alb['artist_name']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-secondary"><?= htmlspecialchars($alb['genre'] ?: '—') ?></span></td>
                                    <td style="color:var(--text-muted);"><?= htmlspecialchars($alb['release_year'] ?: '—') ?></td>
                                    <td style="color:var(--text-muted);"><?= $alb['review_count'] ?></td>
                                    <td>
                                        <?php if ($alb['avg_rating']): ?>
                                            <span class="stars" style="font-size:0.82rem;">
                                                <i class="fa-solid fa-star"></i> <?= $alb['avg_rating'] ?>
                                            </span>
                                        <?php else: ?>
                                            <span style="color:var(--text-faint);">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align:right;">
                                        <div style="display:flex; gap:0.4rem; justify-content:flex-end;">
                                            <a href="index.php?page=album_detail&id=<?= $alb['id'] ?>"
                                               class="btn btn-ghost" style="padding:0.3rem 0.6rem; font-size:0.8rem;" title="View">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                            <a href="index.php?page=edit_album&id=<?= $alb['id'] ?>"
                                               class="btn btn-outline" style="padding:0.3rem 0.6rem; font-size:0.8rem;" title="Edit">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                            <form method="POST" action="index.php?page=delete_album" style="display:inline-block;"
                                                  onsubmit="return confirm('Permanently delete this album?');">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="album_id" value="<?= $alb['id'] ?>">
                                                <button type="submit" class="btn btn-danger" style="padding:0.3rem 0.6rem; font-size:0.8rem;" title="Delete">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php elseif ($role === 'artist' || $role === 'admin'): ?>
            <div class="empty-state">
                <span class="empty-state-icon"><i class="fa-solid fa-music"></i></span>
                <h3>No releases yet</h3>
                <p>Upload your first album or single to get started.</p>
                <a href="index.php?page=upload_track" class="btn btn-primary">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Upload Your First Release
                </a>
            </div>
        <?php endif; ?>

    </main>
</div>

<?php include 'includes/footer.php'; ?>
