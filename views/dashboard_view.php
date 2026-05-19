<?php include 'includes/header.php'; ?>

<div class="layout-wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <h2 class="mb-2">Welcome back, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
        <p class="mb-6">Role: <span class="badge badge-primary" style="text-transform: capitalize;"><?= htmlspecialchars($role) ?></span></p>

        <?php if ($flash): ?>
            <div class="alert alert-success mb-6"><?= htmlspecialchars($flash) ?></div>
        <?php endif; ?>

        <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">

            <!-- Admin Stats -->
            <?php if ($role === 'admin'): ?>
                <div class="card">
                    <div class="card-body">
                        <h3><i class="fa-solid fa-chart-pie"></i> Platform Stats</h3>
                        <ul style="list-style: none; margin-top: 1rem;">
                            <li class="mb-2"><strong>Total Users:</strong> <?= $stats['users'] ?></li>
                            <li class="mb-2"><strong>Total Albums:</strong> <?= $stats['albums'] ?></li>
                            <li class="mb-2"><strong>Total Reviews:</strong> <?= $stats['reviews'] ?></li>
                            <li style="color: var(--danger)"><strong>Flagged Reviews:</strong>
                                <?php if ($stats['flagged'] > 0): ?>
                                    <a href="index.php?page=admin_reviews" style="color: var(--danger);"><?= $stats['flagged'] ?> <i class="fa-solid fa-arrow-right"></i></a>
                                <?php else: ?>
                                    0
                                <?php endif; ?>
                            </li>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Artist/Admin Recent Reviews stat -->
            <div class="card">
                <div class="card-body">
                    <h3><i class="fa-solid fa-star"></i> My Recent Reviews</h3>
                    <?php if (count($reviews) > 0): ?>
                        <ul style="list-style: none; margin-top: 1rem;">
                            <?php foreach ($reviews as $rev): ?>
                                <li class="mb-4" style="border-bottom: 1px solid var(--border); padding-bottom: 0.75rem;">
                                    <a href="index.php?page=album_detail&id=<?= $rev['album_id'] ?>" style="font-weight: 600; color: var(--text-main);">
                                        <?= htmlspecialchars($rev['title']) ?>
                                    </a><br>
                                    <span class="stars" style="font-size: 0.85rem;">
                                        <?= str_repeat('<i class="fa-solid fa-star"></i>', $rev['rating']) ?>
                                        <?= str_repeat('<i class="fa-regular fa-star"></i>', 5 - $rev['rating']) ?>
                                    </span>
                                    <p class="mt-1" style="font-size: 0.85rem; color: var(--text-muted);">
                                        <?= htmlspecialchars(mb_substr($rev['content'], 0, 60)) ?><?= mb_strlen($rev['content']) > 60 ? '...' : '' ?>
                                    </p>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="mt-4" style="color: var(--text-muted);">You haven't written any reviews yet.</p>
                        <a href="index.php?page=home" class="btn btn-outline mt-2">Explore Albums</a>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- Artist / Admin: My Releases List -->
        <?php if (($role === 'artist' || $role === 'admin') && count($my_albums) > 0): ?>
            <div class="mt-8">
                <div class="flex justify-between items-center mb-4">
                    <h3><i class="fa-solid fa-music"></i> My Releases <span style="font-weight:400; font-size:1rem; color: var(--text-muted);">(<?= count($my_albums) ?>)</span></h3>
                    <a href="index.php?page=upload_track" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Upload New</a>
                </div>
                <div class="card">
                    <table style="width: 100%; border-collapse: collapse; text-align: left;">
                        <thead>
                            <tr style="border-bottom: 2px solid var(--border);">
                                <th style="padding: 1rem;">Album</th>
                                <th style="padding: 1rem;">Genre</th>
                                <th style="padding: 1rem;">Year</th>
                                <th style="padding: 1rem;">Reviews</th>
                                <th style="padding: 1rem;">Avg Rating</th>
                                <th style="padding: 1rem; text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($my_albums as $alb): ?>
                                <tr style="border-bottom: 1px solid var(--border);">
                                    <td style="padding: 1rem;">
                                        <div class="flex items-center gap-4">
                                            <img src="uploads/covers/<?= htmlspecialchars($alb['cover_image']) ?>" alt="cover" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;" onerror="this.src='https://via.placeholder.com/50?text=?'">
                                            <div>
                                                <strong><?= htmlspecialchars($alb['title']) ?></strong><br>
                                                <span style="font-size: 0.85rem; color: var(--primary);"><?= htmlspecialchars($alb['artist_name']) ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding: 1rem;"><span class="badge badge-secondary"><?= htmlspecialchars($alb['genre'] ?: '—') ?></span></td>
                                    <td style="padding: 1rem;"><?= htmlspecialchars($alb['release_year'] ?: '—') ?></td>
                                    <td style="padding: 1rem;"><?= $alb['review_count'] ?></td>
                                    <td style="padding: 1rem;">
                                        <?php if ($alb['avg_rating']): ?>
                                            <span class="stars" style="font-size: 0.85rem;"><i class="fa-solid fa-star"></i> <?= $alb['avg_rating'] ?></span>
                                        <?php else: ?>
                                            <span style="color: var(--text-muted);">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="padding: 1rem; text-align: right;">
                                        <a href="index.php?page=album_detail&id=<?= $alb['id'] ?>" class="btn btn-outline" style="padding: 0.3rem 0.6rem; font-size: 0.85rem;" title="View"><i class="fa-solid fa-eye"></i></a>
                                        <a href="index.php?page=edit_album&id=<?= $alb['id'] ?>" class="btn btn-outline" style="padding: 0.3rem 0.6rem; font-size: 0.85rem;" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                        <form method="POST" action="index.php?page=delete_album" style="display: inline-block;" onsubmit="return confirm('Permanently delete this album and all its tracks?');">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="album_id" value="<?= $alb['id'] ?>">
                                            <button type="submit" class="btn btn-danger" style="padding: 0.3rem 0.6rem; font-size: 0.85rem;" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php elseif ($role === 'artist' || $role === 'admin'): ?>
            <div class="mt-8 card">
                <div class="card-body text-center">
                    <i class="fa-solid fa-music fa-3x mb-4" style="color: var(--text-muted);"></i>
                    <h3>No releases yet</h3>
                    <a href="index.php?page=upload_track" class="btn btn-primary mt-4">Upload Your First Release</a>
                </div>
            </div>
        <?php endif; ?>

    </main>
</div>

<?php include 'includes/footer.php'; ?>
