<?php include 'includes/header.php'; ?>

<div class="container mt-8 mb-8">
    <div class="flex gap-8" style="align-items: flex-start; flex-wrap: wrap;">

        <!-- Album Info -->
        <div style="flex: 1; min-width: 280px; max-width: 320px;">
            <div class="card">
                <img src="uploads/covers/<?= htmlspecialchars($album['cover_image']) ?>" alt="Cover"
                     class="card-img" style="height: 280px;"
                     onerror="this.src='https://via.placeholder.com/400?text=No+Cover'">
                <div class="card-body">
                    <h1 style="font-size: 1.4rem;" class="mb-1"><?= htmlspecialchars($album['title']) ?></h1>
                    <h3 class="mb-4" style="color: var(--primary); font-size: 1rem; font-weight: 600;"><?= htmlspecialchars($album['artist_name']) ?></h3>

                    <div class="flex gap-2 mb-4" style="flex-wrap: wrap;">
                        <span class="badge badge-secondary"><?= htmlspecialchars($album['genre'] ?: 'Unknown') ?></span>
                        <span class="badge badge-primary"><?= htmlspecialchars($album['release_year'] ?: 'Unknown') ?></span>
                    </div>

                    <!-- Average Rating -->
                    <?php if ($avg_rating > 0): ?>
                        <div class="mb-4" style="background: var(--bg-body); border-radius: 8px; padding: 0.75rem; text-align: center; border: 1px solid var(--border);">
                            <div class="stars" style="font-size: 1.2rem;">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <?php if ($i <= round($avg_rating)): ?>
                                        <i class="fa-solid fa-star"></i>
                                    <?php else: ?>
                                        <i class="fa-regular fa-star"></i>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </div>
                            <strong style="font-size: 1.2rem;"><?= $avg_rating ?></strong>
                            <span style="color: var(--text-muted); font-size: 0.85rem;"> / 5 from <?= count($reviews) ?> review<?= count($reviews) != 1 ? 's' : '' ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if ($album['description']): ?>
                        <p style="font-size: 0.9rem; margin-bottom: 1rem;"><?= nl2br(htmlspecialchars($album['description'])) ?></p>
                    <?php endif; ?>

                    <?php if ($user_id): ?>
                        <form method="POST" class="mb-2">
                            <?= csrf_field() ?>
                            <button type="submit" name="toggle_collection"
                                class="btn <?= $in_collection ? 'btn-outline' : 'btn-primary' ?>"
                                style="width: 100%;">
                                <i class="fa-solid <?= $in_collection ? 'fa-bookmark' : 'fa-plus' ?>"></i>
                                <?= $in_collection ? 'Remove from Collection' : 'Save to Collection' ?>
                            </button>
                        </form>

                        <?php if ($album['created_by'] == $user_id || ($is_admin ?? false)): ?>
                            <div class="flex gap-2 mt-2">
                                <a href="index.php?page=edit_album&id=<?= $album['id'] ?>" class="btn btn-outline" style="flex: 1; text-align: center; font-size: 0.9rem;">
                                    <i class="fa-solid fa-pen"></i> Edit
                                </a>
                                <form method="POST" action="index.php?page=delete_album" style="flex: 1;"
                                      onsubmit="return confirm('Permanently delete this album and all its tracks?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="album_id" value="<?= $album['id'] ?>">
                                    <button type="submit" class="btn btn-danger" style="width: 100%; font-size: 0.9rem;">
                                        <i class="fa-solid fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-success" style="padding: 0.5rem; text-align: center; font-size: 0.9rem;">
                            <a href="index.php?page=login">Log in</a> to save to collection
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Tracklist & Reviews -->
        <div style="flex: 2; min-width: 300px;">

            <!-- Flash/Status Message -->
            <?php if ($msg): ?>
                <div class="alert alert-success mb-6"><?= htmlspecialchars($msg) ?></div>
            <?php endif; ?>

            <!-- Tracklist -->
            <div class="card no-hover mb-6">
                <div class="card-body">
                    <h2 class="mb-2"><i class="fa-solid fa-list-music"></i> Tracklist</h2>
                    <p class="mb-4" style="font-size:0.85rem; color:var(--text-muted);"><?= count($tracks) ?> track<?= count($tracks) != 1 ? 's' : '' ?></p>
                    <?php if (count($tracks) > 0): ?>
                        <?php
                            $js_tracks = json_encode(array_map(function($t) use ($album) {
                                return [
                                    'src'    => 'uploads/music/' . $t['audio_file'],
                                    'title'  => $t['title'],
                                    'artist' => $album['artist_name'],
                                    'cover'  => 'uploads/covers/' . $album['cover_image'],
                                ];
                            }, $tracks));
                        ?>
                        <script>var albumPlaylist = <?= $js_tracks ?>;</script>

                        <!-- Play All button -->
                        <div class="mb-4">
                            <button class="btn btn-primary" onclick="NeedlePlayer.load(albumPlaylist, 0)" style="gap:0.5rem;">
                                <i class="fa-solid fa-circle-play"></i> Play All
                            </button>
                        </div>

                        <div id="trackList">
                            <?php foreach ($tracks as $index => $track): ?>
                                <div class="track-row" id="track-row-<?= $index ?>"
                                     onclick="NeedlePlayer.toggleTrack(albumPlaylist, <?= $index ?>)">

                                    <!-- Number / Equalizer indicator -->
                                    <span class="track-num">
                                        <span class="track-num-default"><?= $index + 1 ?></span>
                                        <span class="track-eq" style="display:none;">
                                            <i class="fa-solid fa-wave-square" style="font-size:0.7rem;"></i>
                                        </span>
                                    </span>

                                    <!-- Title -->
                                    <span class="track-title"><?= htmlspecialchars($track['title']) ?></span>

                                    <!-- Play / Pause button (appears on hover/playing) -->
                                    <button class="btn-track-play"
                                            title="<?= htmlspecialchars($track['title']) ?>"
                                            onclick="event.stopPropagation(); NeedlePlayer.toggleTrack(albumPlaylist, <?= $index ?>)">
                                        <i class="fa-solid fa-play track-play-icon"></i>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p style="color: var(--text-muted); padding: 1rem 0;">No tracks available for this album.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="card">
                <div class="card-body">
                    <h2 class="mb-6"><i class="fa-solid fa-comments"></i> Reviews</h2>

                    <?php if ($user_id): ?>
                        <!-- Check if user already reviewed -->
                        <?php
                            $already_reviewed = false;
                            foreach ($reviews as $r) {
                                if ($r['user_id'] == $user_id) { $already_reviewed = true; break; }
                            }
                        ?>
                        <?php if (!$already_reviewed): ?>
                            <form method="POST" class="mb-8 p-4" style="background: var(--bg-body); border-radius: var(--radius); border: 1px solid var(--border);">
                                <?= csrf_field() ?>
                                <h4 class="mb-4">Write a Review</h4>
                                <div class="form-group mb-4">
                                    <label class="form-label">Your Rating</label>
                                    <div class="star-rating" style="font-size: 1.8rem; cursor: pointer;">
                                        <i class="fa-regular fa-star" data-value="1"></i>
                                        <i class="fa-regular fa-star" data-value="2"></i>
                                        <i class="fa-regular fa-star" data-value="3"></i>
                                        <i class="fa-regular fa-star" data-value="4"></i>
                                        <i class="fa-regular fa-star" data-value="5"></i>
                                    </div>
                                    <input type="hidden" name="rating" id="rating-input" value="0">
                                    <small style="color: var(--text-muted);">Click stars to rate</small>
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
                        <?php else: ?>
                            <div class="alert alert-success mb-6" style="text-align: center;">
                                <i class="fa-solid fa-check-circle"></i> You have already reviewed this album.
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-success text-center mb-6">
                            <a href="index.php?page=login">Log in</a> to leave a review.
                        </div>
                    <?php endif; ?>

                    <!-- Reviews List -->
                    <div class="reviews-list">
                        <?php if (count($reviews) > 0): ?>
                            <?php foreach ($reviews as $rev): ?>
                                <div class="flex gap-4 mb-6" style="border-bottom: 1px solid var(--border); padding-bottom: 1.5rem;">
                                    <img src="uploads/avatars/<?= htmlspecialchars($rev['avatar']) ?>" alt="User"
                                         style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover; flex-shrink: 0;"
                                         onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($rev['username']) ?>&background=6366f1&color=fff&size=48'">
                                    <div style="flex: 1;">
                                        <div class="flex justify-between items-center mb-1">
                                            <strong><?= htmlspecialchars($rev['username']) ?></strong>
                                            <span style="font-size: 0.8rem; color: var(--text-muted);">
                                                <?= date('M d, Y', strtotime($rev['created_at'])) ?>
                                                <?php if ($rev['flagged'] && ($is_admin ?? false)): ?>
                                                    <span class="badge badge-secondary" style="margin-left: 0.5rem;">Flagged</span>
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                        <div class="stars mb-2" style="font-size: 0.9rem;">
                                            <?= str_repeat('<i class="fa-solid fa-star"></i>', $rev['rating']) ?>
                                            <?= str_repeat('<i class="fa-regular fa-star"></i>', 5 - $rev['rating']) ?>
                                        </div>
                                        <p style="margin-bottom: 0.5rem;"><?= nl2br(htmlspecialchars($rev['content'])) ?></p>

                                        <?php if ($user_id): ?>
                                            <form method="POST" class="mt-2" style="text-align: right;">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="review_id" value="<?= $rev['id'] ?>">
                                                <?php if ($rev['user_id'] == $user_id || ($is_admin ?? false)): ?>
                                                    <button type="submit" name="delete_review"
                                                        class="btn btn-outline"
                                                        style="padding: 0.2rem 0.5rem; font-size: 0.8rem; color: var(--danger); border-color: var(--danger);"
                                                        onclick="return confirm('Delete this review?');">
                                                        <i class="fa-solid fa-trash"></i> Delete
                                                    </button>
                                                <?php endif; ?>
                                                <?php if ($rev['user_id'] != $user_id && !$rev['flagged']): ?>
                                                    <button type="submit" name="flag_review"
                                                        class="btn btn-outline"
                                                        style="padding: 0.2rem 0.5rem; font-size: 0.8rem; color: var(--warning); border-color: var(--warning);"
                                                        onclick="return confirm('Report this review as inappropriate?');">
                                                        <i class="fa-solid fa-flag"></i> Report
                                                    </button>
                                                <?php endif; ?>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-center" style="color: var(--text-muted); padding: 2rem 0;">No reviews yet. Be the first to review!</p>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
