<?php include 'includes/header.php'; ?>

<div class="container mt-8 mb-8">
    <div class="flex gap-8" style="align-items:flex-start; flex-wrap:wrap;">

        <!-- LEFT: Cover + Info -->
        <div style="flex:0 0 300px; min-width:260px; max-width:320px;">
            <div class="album-cover-wrapper" style="position:relative; margin-bottom:1.25rem;">
                <div class="album-cover-glow"></div>
                <div class="card no-hover" style="overflow:hidden; border-radius:var(--radius-lg);">
                    <img src="uploads/covers/<?= htmlspecialchars($album['cover_image']) ?>"
                         alt="<?= htmlspecialchars($album['title']) ?>"
                         style="width:100%; height:300px; object-fit:cover; display:block;"
                         onerror="this.src='https://via.placeholder.com/400x400/111120/a855f7?text=♪'">
                </div>
            </div>

            <div class="card no-hover">
                <div class="card-body">
                    <h1 style="font-size:1.35rem; margin-bottom:0.3rem; line-height:1.3;">
                        <?= htmlspecialchars($album['title']) ?>
                    </h1>
                    <p style="color:var(--primary); font-weight:700; font-size:1rem; margin-bottom:1rem;">
                        <?= htmlspecialchars($album['artist_name']) ?>
                    </p>

                    <div class="flex gap-2 mb-4" style="flex-wrap:wrap;">
                        <span class="badge badge-secondary"><?= htmlspecialchars($album['genre'] ?: 'Unknown') ?></span>
                        <span class="badge badge-primary"><?= htmlspecialchars($album['release_year'] ?: 'Unknown') ?></span>
                    </div>

                    <?php if ($avg_rating > 0): ?>
                        <div style="background:var(--glass); border-radius:var(--radius); padding:1rem;
                                    text-align:center; border:1px solid var(--glass-border); margin-bottom:1rem;">
                            <div class="stars" style="font-size:1.3rem; margin-bottom:0.3rem;">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <?php if ($i <= round($avg_rating)): ?>
                                        <i class="fa-solid fa-star"></i>
                                    <?php else: ?>
                                        <i class="fa-regular fa-star" style="color:var(--text-faint);"></i>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </div>
                            <strong style="font-size:1.4rem; color:var(--text-main);"><?= $avg_rating ?></strong>
                            <span style="color:var(--text-faint); font-size:0.82rem;">
                                / 5 &nbsp;·&nbsp; <?= count($reviews) ?> review<?= count($reviews) != 1 ? 's' : '' ?>
                            </span>
                        </div>
                    <?php endif; ?>

                    <?php if ($album['description']): ?>
                        <p style="font-size:0.875rem; color:var(--text-muted); line-height:1.7; margin-bottom:1rem;">
                            <?= nl2br(htmlspecialchars($album['description'])) ?>
                        </p>
                    <?php endif; ?>

                    <?php if ($user_id): ?>
                        <form method="POST" class="mb-2" hx-boost="false">
                            <?= csrf_field() ?>
                            <button type="submit" name="toggle_collection"
                                class="btn <?= $in_collection ? 'btn-outline' : 'btn-primary' ?> w-full">
                                <i class="fa-solid <?= $in_collection ? 'fa-bookmark' : 'fa-plus' ?>"></i>
                                <?= $in_collection ? 'Remove from Collection' : 'Save to Collection' ?>
                            </button>
                        </form>

                        <?php if ($album['created_by'] == $user_id || ($is_admin ?? false)): ?>
                            <div class="flex gap-2 mt-2">
                                <a href="index.php?page=edit_album&id=<?= $album['id'] ?>"
                                   class="btn btn-outline" style="flex:1; font-size:0.875rem;">
                                    <i class="fa-solid fa-pen"></i> Edit
                                </a>
                                <form method="POST" action="index.php?page=delete_album" style="flex:1;"
                                      onsubmit="return confirm('Permanently delete this album?');" hx-boost="false">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="album_id" value="<?= $album['id'] ?>">
                                    <button type="submit" class="btn btn-danger w-full" style="font-size:0.875rem;">
                                        <i class="fa-solid fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>

                    <?php else: ?>
                        <div class="alert alert-success" style="text-align:center; padding:0.6rem;">
                            <a href="index.php?page=login">Log in</a> to save to collection
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- RIGHT: Tracklist + Reviews -->
        <div style="flex:1; min-width:300px;">

            <?php if ($msg): ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <?= htmlspecialchars($msg) ?>
                </div>
            <?php endif; ?>

            <!-- TRACKLIST -->
            <div class="card no-hover mb-6">
                <div class="card-body">
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem;">
                        <h2 style="font-size:1.2rem; display:flex; align-items:center; gap:0.6rem; margin:0;">
                            <span style="width:32px; height:32px; border-radius:8px; background:var(--primary-light);
                                         display:flex; align-items:center; justify-content:center; color:var(--primary);">
                                <i class="fa-solid fa-list-music" style="font-size:0.85rem;"></i>
                            </span>
                            Tracklist
                        </h2>
                        <span style="font-size:0.8rem; color:var(--text-faint);">
                            <?= count($tracks) ?> track<?= count($tracks) != 1 ? 's' : '' ?>
                        </span>
                    </div>

                    <?php if (count($tracks) > 0): ?>
                        <?php
                            $js_tracks = json_encode(array_map(function($t) use ($album, $user_favorites) {
                                return [
                                    'id'           => $t['id'],
                                    'src'          => 'uploads/music/' . $t['audio_file'],
                                    'title'        => $t['title'],
                                    'artist'       => $album['artist_name'],
                                    'cover'        => 'uploads/covers/' . $album['cover_image'],
                                    'album_id'     => $album['id'],
                                    'is_favorited' => in_array($t['id'], $user_favorites) ? 1 : 0,
                                    'lyrics'       => $t['lyrics'] ?? '',
                                ];
                            }, $tracks), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                        ?>

                        <div class="mb-4">
                            <button class="btn btn-primary" onclick='window.NeedlePlayer.load(<?= $js_tracks ?>, 0)'>
                                <i class="fa-solid fa-circle-play"></i> Play All
                            </button>
                        </div>

                        <div id="trackList" data-album-id="<?= $album['id'] ?>">
                            <?php foreach ($tracks as $index => $track): ?>
                                <div class="track-row" id="track-row-<?= $index ?>"
                                     onclick='window.NeedlePlayer.toggleTrack(<?= $js_tracks ?>, <?= $index ?>)'>

                                    <span class="track-num">
                                        <span class="track-num-default"><?= $index + 1 ?></span>
                                        <span class="track-eq">
                                            <span></span><span></span><span></span>
                                        </span>
                                    </span>

                                    <span class="track-title"><?= htmlspecialchars($track['title']) ?></span>

                                    <!-- Favorite Button -->
                                    <?php $is_fav_track = in_array($track['id'], $user_favorites); ?>
                                    <button class="btn-track-fav" 
                                            id="btn-fav-<?= $track['id'] ?>"
                                            data-track-id="<?= $track['id'] ?>"
                                            data-csrf="<?= generate_csrf_token() ?>"
                                            title="Favorite Track"
                                            onclick="window.toggleTrackFavorite(<?= $track['id'] ?>, this, event);"
                                            style="background:transparent; border:none; color:var(--text-muted); cursor:pointer; font-size:0.95rem; padding:0.5rem; transition:var(--transition); margin-right:0.25rem;">
                                        <?php if ($is_fav_track): ?>
                                            <i class="fa-solid fa-heart" style="color: var(--accent);"></i>
                                        <?php else: ?>
                                            <i class="fa-regular fa-heart"></i>
                                        <?php endif; ?>
                                    </button>

                                    <button class="btn-track-play"
                                            title="<?= htmlspecialchars($track['title']) ?>"
                                            onclick="event.stopPropagation(); window.NeedlePlayer.toggleTrack(<?= $js_tracks ?>, <?= $index ?>)">
                                        <i class="fa-solid fa-play track-play-icon"></i>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p style="color:var(--text-faint); padding:1.5rem 0; text-align:center; font-size:0.875rem;">
                            <i class="fa-regular fa-music" style="display:block; font-size:2rem; margin-bottom:0.75rem;"></i>
                            No tracks available for this album.
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- REVIEWS -->
            <div class="card no-hover">
                <div class="card-body">
                    <h2 style="font-size:1.2rem; display:flex; align-items:center; gap:0.6rem; margin-bottom:1.5rem;">
                        <span style="width:32px; height:32px; border-radius:8px; background:rgba(245,158,11,0.12);
                                     display:flex; align-items:center; justify-content:center; color:#f59e0b;">
                            <i class="fa-solid fa-comments" style="font-size:0.85rem;"></i>
                        </span>
                        Reviews
                        <?php if (count($reviews) > 0): ?>
                            <span style="font-size:0.85rem; font-weight:400; color:var(--text-faint);">(<?= count($reviews) ?>)</span>
                        <?php endif; ?>
                    </h2>

                    <!-- Write Review Form -->
                    <?php if ($user_id): ?>
                        <?php
                            $already_reviewed = false;
                            foreach ($reviews as $r) {
                                if ($r['user_id'] == $user_id) { $already_reviewed = true; break; }
                            }
                        ?>
                        <?php if (!$already_reviewed): ?>
                            <div style="background:var(--glass); border:1px solid var(--glass-border);
                                        border-radius:var(--radius-lg); padding:1.5rem; margin-bottom:2rem;">
                                <h4 style="margin-bottom:1.25rem; font-size:1rem; display:flex; align-items:center; gap:0.5rem;">
                                    <i class="fa-solid fa-pen-to-square" style="color:var(--primary);"></i>
                                    Write a Review
                                </h4>
                                <form method="POST" hx-boost="false">
                                    <?= csrf_field() ?>
                                    <div class="form-group">
                                        <label class="form-label">Your Rating</label>
                                        <div class="star-rating" style="font-size:2rem; cursor:pointer; display:flex; gap:0.25rem;">
                                            <i class="fa-regular fa-star" data-value="1" style="transition:var(--transition);"></i>
                                            <i class="fa-regular fa-star" data-value="2" style="transition:var(--transition);"></i>
                                            <i class="fa-regular fa-star" data-value="3" style="transition:var(--transition);"></i>
                                            <i class="fa-regular fa-star" data-value="4" style="transition:var(--transition);"></i>
                                            <i class="fa-regular fa-star" data-value="5" style="transition:var(--transition);"></i>
                                        </div>
                                        <input type="hidden" name="rating" id="rating-input" value="0">
                                        <small style="color:var(--text-faint); font-size:0.78rem;">Click stars to rate</small>
                                    </div>
                                    <div class="form-group mb-4">
                                        <label class="form-label">Your Review</label>
                                        <textarea name="content" class="form-control" rows="4"
                                                  placeholder="What do you think about this album?" required></textarea>
                                    </div>
                                    <button type="submit" name="submit_review" class="btn btn-primary">
                                        <i class="fa-solid fa-paper-plane"></i> Submit Review
                                    </button>
                                </form>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-success mb-6">
                                <i class="fa-solid fa-circle-check"></i>
                                You've already reviewed this album.
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-success mb-6" style="text-align:center;">
                            <a href="index.php?page=login">Log in</a> to leave a review.
                        </div>
                    <?php endif; ?>

                    <!-- Reviews List -->
                    <?php if (count($reviews) > 0): ?>
                        <div style="display:flex; flex-direction:column; gap:1rem;">
                            <?php foreach ($reviews as $rev): ?>
                                <div class="review-card">
                                    <div class="flex gap-4">
                                        <img src="uploads/avatars/<?= htmlspecialchars($rev['avatar']) ?>"
                                             alt="<?= htmlspecialchars($rev['username']) ?>"
                                             class="review-avatar"
                                             onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($rev['username']) ?>&background=7c3aed&color=fff&size=44'">
                                        <div style="flex:1; min-width:0;">
                                            <div class="flex justify-between items-center mb-2" style="flex-wrap:wrap; gap:0.5rem;">
                                                <div>
                                                    <strong style="font-size:0.9rem;"><?= htmlspecialchars($rev['username']) ?></strong>
                                                    <?php if ($rev['flagged'] && ($is_admin ?? false)): ?>
                                                        <span class="badge badge-danger" style="margin-left:0.5rem; font-size:0.65rem;">Flagged</span>
                                                    <?php endif; ?>
                                                </div>
                                                <span style="font-size:0.78rem; color:var(--text-faint);">
                                                    <?= date('M d, Y', strtotime($rev['created_at'])) ?>
                                                </span>
                                            </div>
                                            <div class="stars mb-2" style="font-size:0.85rem;">
                                                <?= str_repeat('<i class="fa-solid fa-star"></i>', $rev['rating']) ?>
                                                <?= str_repeat('<i class="fa-regular fa-star" style="color:var(--text-faint);"></i>', 5 - $rev['rating']) ?>
                                            </div>
                                            <p style="font-size:0.875rem; margin-bottom:0.75rem; color:var(--text-muted);">
                                                <?= nl2br(htmlspecialchars($rev['content'])) ?>
                                            </p>

                                            <?php if ($user_id): ?>
                                                <div class="flex gap-2" style="justify-content:flex-end;">
                                                    <?php if ($rev['user_id'] == $user_id || ($is_admin ?? false)): ?>
                                                        <form method="POST" hx-boost="false">
                                                            <?= csrf_field() ?>
                                                            <input type="hidden" name="review_id" value="<?= $rev['id'] ?>">
                                                            <button type="submit" name="delete_review"
                                                                class="btn btn-ghost" style="padding:0.25rem 0.65rem; font-size:0.78rem; color:var(--danger); border-color:rgba(244,63,94,0.2);"
                                                                onclick="return confirm('Delete this review?');">
                                                                <i class="fa-solid fa-trash"></i> Delete
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                    <?php if ($rev['user_id'] != $user_id && !$rev['flagged']): ?>
                                                        <form method="POST" hx-boost="false">
                                                            <?= csrf_field() ?>
                                                            <input type="hidden" name="review_id" value="<?= $rev['id'] ?>">
                                                            <button type="submit" name="flag_review"
                                                                class="btn btn-ghost" style="padding:0.25rem 0.65rem; font-size:0.78rem; color:var(--warning); border-color:rgba(245,158,11,0.2);"
                                                                onclick="return confirm('Report this review as inappropriate?');">
                                                                <i class="fa-solid fa-flag"></i> Report
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div style="text-align:center; padding:3rem 0; color:var(--text-faint);">
                            <i class="fa-regular fa-comment fa-2x" style="margin-bottom:0.75rem; display:block;"></i>
                            No reviews yet. Be the first to review!
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div><!-- /RIGHT -->
    </div>
</div>

<?php include 'includes/footer.php'; ?>