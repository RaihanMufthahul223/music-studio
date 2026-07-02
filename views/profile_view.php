<?php include 'includes/header.php'; ?>

<div class="layout-wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Profile Card with Banner -->
        <div class="card no-hover mb-6" style="overflow:visible;">
            <div class="profile-banner"></div>
            <div class="profile-avatar-area">
                <img src="uploads/avatars/<?= htmlspecialchars($user['avatar']) ?>"
                     alt="Avatar"
                     class="profile-avatar-img"
                     onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($user['username']) ?>&background=7c3aed&color=fff&size=90'">
                <div>
                    <h2 style="font-size:1.4rem; margin-bottom:0.2rem;"><?= htmlspecialchars($user['username']) ?></h2>
                    <div style="display:flex; align-items:center; gap:0.75rem; flex-wrap:wrap;">
                        <span class="badge badge-primary" style="text-transform:capitalize;">
                            <?= htmlspecialchars($user['role']) ?>
                        </span>
                        <span style="font-size:0.8rem; color:var(--text-faint);">
                            <i class="fa-regular fa-calendar-alt" style="margin-right:0.3rem;"></i>
                            Member since <?= date('M Y', strtotime($user['created_at'])) ?>
                        </span>
                        <span style="font-size:0.8rem; color:var(--text-faint);">
                            <i class="fa-regular fa-envelope" style="margin-right:0.3rem;"></i>
                            <?= htmlspecialchars($user['email']) ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Settings Tabs -->
        <div class="profile-tabs" id="profileTabs">
            <button class="profile-tab active" onclick="switchTab('avatar')" id="tab-avatar">
                <i class="fa-solid fa-image"></i> Avatar
            </button>
            <button class="profile-tab" onclick="switchTab('password')" id="tab-password">
                <i class="fa-solid fa-lock"></i> Password
            </button>
            <button class="profile-tab" onclick="switchTab('email')" id="tab-email">
                <i class="fa-solid fa-envelope"></i> Email
            </button>
        </div>

        <div style="max-width: 480px; margin-bottom: 2rem;">

            <!-- Tab: Avatar -->
            <div class="profile-tab-panel active" id="panel-avatar">
                <div class="card no-hover">
                    <div class="card-body">
                        <h4 style="margin-bottom:1.25rem; font-size:1rem;">Change Avatar</h4>
                        <form action="" method="POST" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="avatar">
                            <div class="form-group">
                                <label class="form-label">New Avatar
                                    <small style="color:var(--text-faint); font-weight:400;"> — JPG/PNG, max 2MB</small>
                                </label>
                                <div class="drop-zone" id="avatarDropZone">
                                    <input type="file" name="avatar" accept=".jpg,.jpeg,.png" required
                                           onchange="previewFile(this, 'avatarPreview', 'image')">
                                    <div class="drop-zone-icon"><i class="fa-solid fa-camera"></i></div>
                                    <p style="font-size:0.875rem; color:var(--text-muted); margin:0;">
                                        Drop image here or <span style="color:var(--primary);">browse</span>
                                    </p>
                                    <p class="drop-hint">JPG, PNG up to 2MB</p>
                                </div>
                                <div id="avatarPreview" style="display:none;" class="file-preview mt-2">
                                    <img id="avatarPreviewImg" src="" alt="preview">
                                    <div>
                                        <div class="file-name" id="avatarFileName"></div>
                                        <div class="file-size" id="avatarFileSize"></div>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-full">
                                <i class="fa-solid fa-cloud-arrow-up"></i> Upload Avatar
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tab: Password -->
            <div class="profile-tab-panel" id="panel-password">
                <div class="card no-hover">
                    <div class="card-body">
                        <h4 style="margin-bottom:1.25rem; font-size:1rem;">Change Password</h4>
                        <form action="" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="password">
                            <div class="form-group">
                                <label class="form-label">Current Password</label>
                                <div class="input-with-toggle">
                                    <input type="password" name="current_password" class="form-control"
                                           id="curr_pw" placeholder="Enter current password" required>
                                    <button type="button" class="pw-toggle" onclick="togglePassword('curr_pw', this)">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">New Password</label>
                                <div class="input-with-toggle">
                                    <input type="password" name="new_password" class="form-control"
                                           id="new_pw" placeholder="Min. 8 chars, 1 Upper, 1 Lower, 1 Num, 1 Symbol" required minlength="8">
                                    <button type="button" class="pw-toggle" onclick="togglePassword('new_pw', this)">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                                <small style="display:block; margin-top:0.35rem; color:var(--text-muted); font-size:0.75rem;">Password must be at least 8 characters and contain at least one uppercase letter, one lowercase letter, one number, and one special character.</small>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Confirm New Password</label>
                                <div class="input-with-toggle">
                                    <input type="password" name="confirm_password" class="form-control"
                                           id="conf_pw" placeholder="Repeat new password" required minlength="8">
                                    <button type="button" class="pw-toggle" onclick="togglePassword('conf_pw', this)">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-full">
                                <i class="fa-solid fa-key"></i> Update Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tab: Email -->
            <div class="profile-tab-panel" id="panel-email">
                <div class="card no-hover">
                    <div class="card-body">
                        <h4 style="margin-bottom:1.25rem; font-size:1rem;">Change Email</h4>
                        <form action="" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="email">
                            <div class="form-group">
                                <label class="form-label">Current Email</label>
                                <input type="email" class="form-control"
                                       value="<?= htmlspecialchars($user['email']) ?>" disabled
                                       style="opacity:0.45; cursor:not-allowed;">
                            </div>
                            <div class="form-group">
                                <label class="form-label">New Email</label>
                                <input type="email" name="new_email" class="form-control"
                                       placeholder="new@example.com" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-full">
                                <i class="fa-solid fa-envelope-circle-check"></i> Update Email
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Reviews -->
        <?php if (count($user_reviews) > 0): ?>
            <div class="section-header mt-4">
                <h3 class="section-title">
                    <i class="fa-solid fa-star"></i> My Reviews
                </h3>
                <span style="font-size:0.85rem; color:var(--text-faint);"><?= count($user_reviews) ?> total</span>
            </div>
            <div class="card no-hover mb-6" style="overflow:hidden;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Album</th>
                            <th>Rating</th>
                            <th>Review</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($user_reviews as $rev): ?>
                            <tr>
                                <td>
                                    <a href="index.php?page=album_detail&id=<?= $rev['album_id'] ?>"
                                       style="font-weight:600; color:var(--primary);">
                                        <?= htmlspecialchars($rev['album_title']) ?>
                                    </a>
                                </td>
                                <td>
                                    <span class="stars" style="font-size:0.8rem;">
                                        <?= str_repeat('<i class="fa-solid fa-star"></i>', $rev['rating']) ?>
                                        <?= str_repeat('<i class="fa-regular fa-star" style="color:var(--text-faint)"></i>', 5 - $rev['rating']) ?>
                                    </span>
                                </td>
                                <td style="color:var(--text-muted); font-size:0.875rem;">
                                    <?= htmlspecialchars(mb_substr($rev['content'], 0, 80)) ?><?= mb_strlen($rev['content']) > 80 ? '…' : '' ?>
                                </td>
                                <td style="font-size:0.8rem; color:var(--text-faint); white-space:nowrap;">
                                    <?= date('M d, Y', strtotime($rev['created_at'])) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <!-- Favorite Tracks -->
        <?php
            $js_fav_tracks = json_encode(array_map(function($t) {
                return [
                    'id'           => $t['track_id'],
                    'src'          => 'uploads/music/' . $t['audio_file'],
                    'title'        => $t['track_title'],
                    'artist'       => $t['artist_name'],
                    'cover'        => 'uploads/covers/' . $t['cover_image'],
                    'album_id'     => $t['album_id'],
                    'is_favorited' => 1,
                    'lyrics'       => $t['lyrics'] ?? ''
                ];
            }, $favorite_tracks), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
        ?>

        <div class="section-header mt-8">
            <h3 class="section-title">
                <i class="fa-solid fa-heart" style="color:var(--accent);"></i> Favorite Tracks
                <span style="font-size:0.9rem; font-weight:400; color:var(--text-faint);">(<?= count($favorite_tracks) ?>)</span>
            </h3>
        </div>

        <?php if (count($favorite_tracks) > 0): ?>
            <div class="card no-hover mb-6" style="overflow:hidden;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;"></th>
                            <th>Title</th>
                            <th>Album</th>
                            <th>Date Added</th>
                            <th style="text-align: right; width: 120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($favorite_tracks as $index => $track): ?>
                            <tr id="fav-row-<?= $track['track_id'] ?>">
                                <td>
                                    <img src="uploads/covers/<?= htmlspecialchars($track['cover_image']) ?>" 
                                         alt="cover" 
                                         style="width: 40px; height: 40px; object-fit: cover; border-radius: var(--radius-sm);"
                                         onerror="this.src='https://via.placeholder.com/40x40/111120/a855f7?text=♪'">
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: var(--text-main);"><?= htmlspecialchars($track['track_title']) ?></div>
                                    <div style="font-size: 0.8rem; color: var(--text-muted);"><?= htmlspecialchars($track['artist_name']) ?></div>
                                </td>
                                <td>
                                    <a href="index.php?page=album_detail&id=<?= $track['album_id'] ?>" style="font-size: 0.9rem; color: var(--primary);">
                                        <?= htmlspecialchars($track['album_title']) ?>
                                    </a>
                                </td>
                                <td style="font-size: 0.85rem; color: var(--text-faint);">
                                    <?= date('M d, Y', strtotime($track['created_at'])) ?>
                                </td>
                                <td style="text-align: right;">
                                    <div style="display: inline-flex; gap: 0.5rem; align-items: center;">
                                        <!-- Play Button -->
                                        <button class="btn btn-ghost" 
                                                title="Play Track"
                                                onclick="window.NeedlePlayer.toggleTrack(<?= htmlspecialchars($js_fav_tracks, ENT_QUOTES, 'UTF-8') ?>, <?= $index ?>)"
                                                style="padding: 0.35rem; font-size: 0.85rem; border-radius: 50%; width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; color: var(--primary); border-color: rgba(168,85,247,0.2);">
                                            <i class="fa-solid fa-play"></i>
                                        </button>
                                        <!-- Unlike Button -->
                                        <button class="btn btn-ghost" 
                                                title="Remove from Favorites"
                                                hx-post="index.php?page=favorite_track"
                                                hx-vals='{"track_id": <?= $track['track_id'] ?>, "csrf_token": "<?= generate_csrf_token() ?>"}'
                                                hx-target="#fav-row-<?= $track['track_id'] ?>"
                                                hx-swap="delete"
                                                style="padding: 0.35rem; font-size: 0.85rem; border-radius: 50%; width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; color: var(--danger); border-color: rgba(244,63,94,0.2);">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state mb-6">
                <span class="empty-state-icon" style="color: var(--accent); opacity: 0.6;"><i class="fa-solid fa-heart"></i></span>
                <h3>No favorite tracks yet</h3>
                <p>Click the heart icon next to any track on album pages to build your favorites list.</p>
                <a href="index.php?page=home" class="btn btn-outline">
                    <i class="fa-solid fa-compass"></i> Discover Music
                </a>
            </div>
        <?php endif; ?>

        <!-- My Collection -->
        <div class="section-header">
            <h3 class="section-title">
                <i class="fa-solid fa-bookmark"></i> My Collection
                <span style="font-size:0.9rem; font-weight:400; color:var(--text-faint);">(<?= count($collections) ?>)</span>
            </h3>
        </div>

        <?php if (count($collections) > 0): ?>
            <div class="grid albums-grid">
                <?php foreach ($collections as $i => $item): ?>
                    <div class="card album-card" style="animation: fadeInUp 0.4s <?= $i * 0.06 ?>s ease both;">
                        <div class="card-img-wrapper">
                            <img src="uploads/covers/<?= htmlspecialchars($item['cover_image']) ?>"
                                 alt="<?= htmlspecialchars($item['title']) ?>"
                                 class="card-img"
                                 onerror="this.src='https://via.placeholder.com/300x300/111120/a855f7?text=♪'">
                            <div class="card-overlay">
                                <div class="overlay-play">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <h4 style="font-size:0.95rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin-bottom:0.25rem;">
                                <?= htmlspecialchars($item['title']) ?>
                            </h4>
                            <p style="font-size:0.82rem; color:var(--primary); margin-bottom:0.75rem;">
                                <?= htmlspecialchars($item['artist_name']) ?>
                            </p>
                            <a href="index.php?page=album_detail&id=<?= $item['album_id'] ?>"
                               class="btn btn-outline w-full" style="font-size:0.82rem; padding:0.45rem;">
                                View Album
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <span class="empty-state-icon"><i class="fa-solid fa-bookmark"></i></span>
                <h3>Your collection is empty</h3>
                <p>Save albums you love to build your personal collection.</p>
                <a href="index.php?page=home" class="btn btn-primary">
                    <i class="fa-solid fa-compass"></i> Explore Albums
                </a>
            </div>
        <?php endif; ?>

    </main>
</div>

<script>
function switchTab(tab) {
    document.querySelectorAll('.profile-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.profile-tab-panel').forEach(p => p.classList.remove('active'));
    document.getElementById('tab-' + tab).classList.add('active');
    document.getElementById('panel-' + tab).classList.add('active');
}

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
</script>

<?php include 'includes/footer.php'; ?>
