<?php include 'includes/header.php'; ?>

<div class="layout-wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <div style="max-width:720px;">

            <div style="margin-bottom:2rem;">
                <h2 style="font-size:1.6rem; margin-bottom:0.25rem;">
                    <i class="fa-solid fa-pen-to-square"
                       style="background:var(--gradient); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;"></i>
                    Edit Release
                </h2>
                <p style="margin:0; font-size:0.875rem;">
                    Update details for
                    <strong style="color:var(--primary);"><?= htmlspecialchars($album['title']) ?></strong>
                </p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <div class="card no-hover">
                <div class="card-body">
                    <form action="" method="POST">
                        <?= csrf_field() ?>

                        <div class="grid" style="grid-template-columns:1fr 1fr; gap:1rem;">
                            <div class="form-group">
                                <label class="form-label">Release Title</label>
                                <input type="text" name="title" class="form-control" required
                                       value="<?= htmlspecialchars($album['title']) ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Artist Name</label>
                                <input type="text" name="artist_name" class="form-control" required
                                       value="<?= htmlspecialchars($album['artist_name']) ?>">
                            </div>
                        </div>

                        <div class="grid" style="grid-template-columns:1fr 1fr; gap:1rem;">
                            <div class="form-group">
                                <label class="form-label">Genre</label>
                                <input type="text" name="genre" class="form-control"
                                       value="<?= htmlspecialchars($album['genre']) ?>"
                                       placeholder="e.g., Shoegaze, Dream Pop">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Release Year</label>
                                <input type="number" name="release_year" class="form-control" required
                                       value="<?= htmlspecialchars($album['release_year']) ?>"
                                       min="1900" max="<?= date('Y') + 1 ?>">
                            </div>
                        </div>

                        <div class="form-group mb-6">
                            <label class="form-label">Description <span style="color:var(--text-faint); font-weight:400;">(Optional)</span></label>
                            <textarea name="description" class="form-control" rows="4"
                                      placeholder="Describe this release…"><?= htmlspecialchars($album['description']) ?></textarea>
                        </div>

                        <!-- ═══ TRACK LYRICS SECTION ═══ -->
                        <div style="margin-top: 2.5rem; margin-bottom: 2.5rem; border-top: 1px solid var(--glass-border); padding-top: 2rem;">
                            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fa-solid fa-microphone-lines" style="color: var(--accent);"></i>
                                Edit Lyrics
                            </h3>
                            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.5rem; line-height: 1.5;">
                                Add, update, or clear lyrics for each track in this release. Left-blank tracks will not have the lyrics feature enabled.
                            </p>

                            <?php if (empty($tracks)): ?>
                                <div style="padding: 1.5rem; text-align: center; background: rgba(255,255,255,0.01); border: 1px dashed var(--glass-border); border-radius: var(--radius-md);">
                                    <p style="color: var(--text-faint); font-style: italic; margin: 0; font-size: 0.9rem;">
                                        No tracks found for this release.
                                    </p>
                                </div>
                            <?php else: ?>
                                <div class="flex flex-col gap-4">
                                    <?php foreach ($tracks as $t): ?>
                                        <div class="form-group" style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--glass-border); border-radius: var(--radius-md); padding: 1.25rem; margin-bottom: 1.25rem; transition: var(--transition);">
                                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
                                                <span style="font-weight: 600; color: var(--text-main); font-size: 0.95rem; display: flex; align-items: center; gap: 0.5rem;">
                                                    <span style="display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; border-radius: 50%; background: var(--gradient); font-size: 0.75rem; color: #fff; font-weight: 700;">
                                                        <?= htmlspecialchars($t['track_number']) ?>
                                                    </span>
                                                    <?= htmlspecialchars($t['title']) ?>
                                                </span>
                                            </div>
                                            <textarea name="track_lyrics[<?= (int)$t['id'] ?>]" class="form-control" rows="4"
                                                      placeholder="Paste track lyrics here…"
                                                      style="font-family: inherit; font-size: 0.9rem; line-height: 1.6; background: rgba(0,0,0,0.15); border-color: rgba(255,255,255,0.06);"><?= htmlspecialchars($t['lyrics'] ?? '') ?></textarea>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="flex gap-4">
                            <button type="submit" class="btn btn-primary" style="padding:0.8rem 2rem;">
                                <i class="fa-solid fa-floppy-disk"></i> Save Changes
                            </button>
                            <a href="index.php?page=album_detail&id=<?= $album['id'] ?>"
                               class="btn btn-ghost" style="padding:0.8rem 2rem;">
                                <i class="fa-solid fa-arrow-left"></i> Back to Album
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>
