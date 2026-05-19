<?php include 'includes/header.php'; ?>

<div class="layout-wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <h2 class="mb-6">My Profile</h2>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Profile Card -->
        <div class="card mb-6">
            <div class="card-body flex items-center gap-6">
                <img src="uploads/avatars/<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar"
                     style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary);"
                     onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($user['username']) ?>&background=6366f1&color=fff&size=100'">
                <div>
                    <h3><?= htmlspecialchars($user['username']) ?></h3>
                    <p class="mb-1"><?= htmlspecialchars($user['email']) ?></p>
                    <span class="badge badge-primary" style="text-transform: capitalize;"><?= htmlspecialchars($user['role']) ?></span>
                    <span style="font-size: 0.85rem; color: var(--text-muted); margin-left: 0.5rem;">
                        Member since <?= date('M Y', strtotime($user['created_at'])) ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Settings Tabs -->
        <div class="grid" style="grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">

            <!-- Change Avatar -->
            <div class="card">
                <div class="card-body">
                    <h4 class="mb-4"><i class="fa-solid fa-image"></i> Change Avatar</h4>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="avatar">
                        <div class="form-group">
                            <label class="form-label">New Avatar <small style="color:var(--text-muted);">JPG/PNG, max 2MB</small></label>
                            <input type="file" name="avatar" class="form-control" accept=".jpg,.jpeg,.png" required>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Upload Avatar</button>
                    </form>
                </div>
            </div>

            <!-- Change Password -->
            <div class="card">
                <div class="card-body">
                    <h4 class="mb-4"><i class="fa-solid fa-lock"></i> Change Password</h4>
                    <form action="" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="password">
                        <div class="form-group">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_password" class="form-control" required minlength="6">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control" required minlength="6">
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Change Password</button>
                    </form>
                </div>
            </div>

            <!-- Change Email -->
            <div class="card">
                <div class="card-body">
                    <h4 class="mb-4"><i class="fa-solid fa-envelope"></i> Change Email</h4>
                    <form action="" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="email">
                        <div class="form-group">
                            <label class="form-label">Current Email</label>
                            <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled style="opacity: 0.6;">
                        </div>
                        <div class="form-group">
                            <label class="form-label">New Email</label>
                            <input type="email" name="new_email" class="form-control" required placeholder="new@email.com">
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Update Email</button>
                    </form>
                </div>
            </div>

        </div>

        <!-- My Reviews -->
        <?php if (count($user_reviews) > 0): ?>
            <h3 class="mb-4"><i class="fa-solid fa-star"></i> My Reviews</h3>
            <div class="card mb-8">
                <div class="card-body" style="padding: 0;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left;">
                        <thead>
                            <tr style="border-bottom: 2px solid var(--border);">
                                <th style="padding: 1rem;">Album</th>
                                <th style="padding: 1rem;">Rating</th>
                                <th style="padding: 1rem;">Review</th>
                                <th style="padding: 1rem;">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($user_reviews as $rev): ?>
                                <tr style="border-bottom: 1px solid var(--border);">
                                    <td style="padding: 1rem;">
                                        <a href="index.php?page=album_detail&id=<?= $rev['album_id'] ?>" style="font-weight: 600;">
                                            <?= htmlspecialchars($rev['album_title']) ?>
                                        </a>
                                    </td>
                                    <td style="padding: 1rem;">
                                        <span class="stars" style="font-size: 0.85rem;">
                                            <?= str_repeat('<i class="fa-solid fa-star"></i>', $rev['rating']) ?>
                                            <?= str_repeat('<i class="fa-regular fa-star"></i>', 5 - $rev['rating']) ?>
                                        </span>
                                    </td>
                                    <td style="padding: 1rem; color: var(--text-muted);">
                                        <?= htmlspecialchars(mb_substr($rev['content'], 0, 80)) ?><?= mb_strlen($rev['content']) > 80 ? '...' : '' ?>
                                    </td>
                                    <td style="padding: 1rem; font-size: 0.85rem; color: var(--text-muted);">
                                        <?= date('M d, Y', strtotime($rev['created_at'])) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- My Collection -->
        <h3 class="mb-4"><i class="fa-solid fa-bookmark"></i> My Collection <span style="font-size: 1rem; font-weight: 400; color: var(--text-muted);">(<?= count($collections) ?>)</span></h3>
        <?php if (count($collections) > 0): ?>
            <div class="grid albums-grid">
                <?php foreach ($collections as $item): ?>
                    <div class="card">
                        <img src="uploads/covers/<?= htmlspecialchars($item['cover_image']) ?>" alt="Cover" class="card-img"
                             onerror="this.src='https://via.placeholder.com/300x300?text=No+Cover'">
                        <div class="card-body">
                            <h4 style="font-size: 1rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                <?= htmlspecialchars($item['title']) ?>
                            </h4>
                            <p class="mb-4" style="font-size: 0.9rem; color: var(--primary);"><?= htmlspecialchars($item['artist_name']) ?></p>
                            <a href="index.php?page=album_detail&id=<?= $item['album_id'] ?>" class="btn btn-primary" style="width: 100%;">View Album</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-body text-center">
                    <i class="fa-solid fa-bookmark fa-2x mb-4" style="color: var(--text-muted);"></i>
                    <p>Your collection is empty. Start saving albums you love!</p>
                    <a href="index.php?page=home" class="btn btn-primary mt-4">Explore Albums</a>
                </div>
            </div>
        <?php endif; ?>

    </main>
</div>

<?php include 'includes/footer.php'; ?>
