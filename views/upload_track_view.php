<?php include 'includes/header.php'; ?>

<div class="layout-wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <div style="max-width:820px;">

            <div style="margin-bottom:2rem;">
                <h2 style="font-size:1.6rem; margin-bottom:0.25rem;">
                    <i class="fa-solid fa-cloud-arrow-up" style="background:var(--gradient); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;"></i>
                    Upload New Release
                </h2>
                <p style="margin:0; font-size:0.875rem;">Share your music with the community.</p>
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
                    <?= $success ?>
                </div>
            <?php endif; ?>

            <div class="card no-hover">
                <div class="card-body">
                    <form action="" method="POST" enctype="multipart/form-data" hx-boost="false" id="uploadForm">
                        <?= csrf_field() ?>

                        <!-- Section: Release Details -->
                        <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:1.5rem;">
                            <div style="width:28px; height:28px; border-radius:8px; background:var(--primary-light);
                                        display:flex; align-items:center; justify-content:center; color:var(--primary); font-size:0.8rem;">
                                <i class="fa-solid fa-circle-info"></i>
                            </div>
                            <h4 style="margin:0; font-size:1rem;">Release Details</h4>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Release Type</label>
                            <select name="release_type" id="release_type" class="form-control">
                                <option value="Single">Single (1 Track)</option>
                                <option value="Album">Album / EP (Multiple Tracks)</option>
                            </select>
                        </div>

                        <div class="grid" style="grid-template-columns:1fr 1fr; gap:1rem;">
                            <div class="form-group">
                                <label class="form-label">Release Title</label>
                                <input type="text" name="title" class="form-control"
                                       placeholder="e.g., Neon Echoes" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Artist Name</label>
                                <input type="text" name="artist_name" class="form-control" required
                                       value="<?= htmlspecialchars($_SESSION['username']) ?>">
                            </div>
                        </div>

                        <div class="grid" style="grid-template-columns:1fr 1fr; gap:1rem;">
                            <div class="form-group">
                                <label class="form-label">Genre</label>
                                <input type="text" name="genre" class="form-control"
                                       placeholder="e.g., Shoegaze, Dream Pop" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Release Year</label>
                                <input type="number" name="release_year" class="form-control"
                                       required value="<?= date('Y') ?>" min="1900" max="<?= date('Y') + 1 ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Description <span style="color:var(--text-faint); font-weight:400;">(Optional)</span></label>
                            <textarea name="description" class="form-control" rows="3"
                                      placeholder="Tell listeners about this release…"></textarea>
                        </div>

                        <!-- Cover Artwork -->
                        <div class="form-group">
                            <label class="form-label">Cover Artwork</label>
                            <div class="drop-zone" id="coverDropZone">
                                <input type="file" name="cover" accept=".jpg,.jpeg,.png" required
                                       onchange="previewFile(this, 'coverPreview', 'image')">
                                <div class="drop-zone-icon"><i class="fa-solid fa-image"></i></div>
                                <p style="font-size:0.875rem; color:var(--text-muted); margin:0;">
                                    Drop cover art here or <span style="color:var(--primary);">browse</span>
                                </p>
                                <p class="drop-hint">JPG, PNG — Max 2MB · Recommended: 1:1 ratio</p>
                            </div>
                            <div id="coverPreview" style="display:none;" class="file-preview">
                                <img id="coverPreviewImg" src="" alt="cover preview">
                                <div>
                                    <div class="file-name" id="coverFileName"></div>
                                    <div class="file-size" id="coverFileSize"></div>
                                </div>
                            </div>
                        </div>

                        <hr class="divider">

                        <!-- Section: Track Details -->
                        <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:1.5rem;">
                            <div style="width:28px; height:28px; border-radius:8px; background:rgba(236,72,153,0.12);
                                        display:flex; align-items:center; justify-content:center; color:var(--accent); font-size:0.8rem;">
                                <i class="fa-solid fa-music"></i>
                            </div>
                            <h4 style="margin:0; font-size:1rem;">Track Details</h4>
                        </div>

                        <div id="track-container">
                            <div class="track-entry" id="track-entry-1"
                                 style="background:var(--glass); border:1px solid var(--glass-border);
                                        border-radius:var(--radius-lg); padding:1.25rem; margin-bottom:1rem;">
                                <h5 class="track-number-label" style="font-size:0.9rem; color:var(--text-muted);
                                                                        margin-bottom:1rem; font-weight:600;">
                                    Track 1
                                </h5>
                                <div class="form-group">
                                    <label class="form-label">Track Title</label>
                                    <input type="text" name="track_title[]" class="form-control"
                                           placeholder="Enter track name" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Lyrics <span style="color:var(--text-faint); font-weight:400;">(Optional)</span></label>
                                    <textarea name="track_lyrics[]" class="form-control" rows="3"
                                              placeholder="Paste track lyrics here…"></textarea>
                                </div>
                                <div class="form-group mb-0">
                                    <label class="form-label">Audio File</label>
                                    <div class="drop-zone" style="padding:1.5rem;">
                                        <input type="file" name="audio[]" accept=".mp3,.wav" required
                                               onchange="previewFile(this, 'audioPreview0', 'audio')">
                                        <div class="drop-zone-icon" style="font-size:1.8rem;">
                                            <i class="fa-solid fa-waveform-lines"></i>
                                        </div>
                                        <p style="font-size:0.82rem; color:var(--text-muted); margin:0;">
                                            Drop audio here or <span style="color:var(--primary);">browse</span>
                                        </p>
                                        <p class="drop-hint">MP3, WAV — Max 10MB</p>
                                    </div>
                                    <div id="audioPreview0" style="display:none;" class="file-preview">
                                        <i class="fa-solid fa-music" style="color:var(--primary); font-size:1.5rem;"></i>
                                        <div>
                                            <div class="file-name" id="audioPreview0FileName"></div>
                                            <div class="file-size" id="audioPreview0FileSize"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="button" id="add-track-btn" class="btn btn-ghost mb-6" style="display:none; width:100%;">
                            <i class="fa-solid fa-plus"></i> Add Another Track
                        </button>

                        <button type="submit" class="btn btn-primary"
                                style="width:100%; padding:0.9rem; font-size:1rem;">
                            <i class="fa-solid fa-rocket"></i> Publish Release
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
(function() {
    const releaseType    = document.getElementById('release_type');
    const addTrackBtn    = document.getElementById('add-track-btn');
    const trackContainer = document.getElementById('track-container');
    if (!releaseType || !addTrackBtn || !trackContainer) return;

    let trackCount = 1;

    if (releaseType.value === 'Album') addTrackBtn.style.display = 'flex';

    releaseType.addEventListener('change', function() {
        if (this.value === 'Album') {
            addTrackBtn.style.display = 'flex';
        } else {
            addTrackBtn.style.display = 'none';
            const tracks = trackContainer.querySelectorAll('.track-entry');
            for (let i = 1; i < tracks.length; i++) tracks[i].remove();
            trackCount = 1;
        }
    });

    addTrackBtn.addEventListener('click', function() {
        trackCount++;
        const id = 'audio-prev-' + trackCount;
        const html = `
            <div class="track-entry"
                 style="background:var(--glass); border:1px solid var(--glass-border);
                        border-radius:var(--radius-lg); padding:1.25rem; margin-bottom:1rem; animation:fadeInUp 0.3s ease;">
                <div class="flex justify-between items-center mb-4">
                    <h5 class="track-number-label" style="font-size:0.9rem; color:var(--text-muted); font-weight:600; margin:0;">
                        Track ${trackCount}
                    </h5>
                    <button type="button" class="btn btn-danger remove-track" style="padding:0.3rem 0.7rem; font-size:0.8rem;">
                        <i class="fa-solid fa-trash"></i> Remove
                    </button>
                </div>
                <div class="form-group">
                    <label class="form-label">Track Title</label>
                    <input type="text" name="track_title[]" class="form-control" placeholder="Enter track name" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Lyrics <span style="color:var(--text-faint); font-weight:400;">(Optional)</span></label>
                    <textarea name="track_lyrics[]" class="form-control" rows="3" placeholder="Paste track lyrics here…"></textarea>
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">Audio File</label>
                    <div class="drop-zone" style="padding:1.5rem;">
                        <input type="file" name="audio[]" accept=".mp3,.wav" required
                               onchange="previewFile(this, '${id}', 'audio')">
                        <div class="drop-zone-icon" style="font-size:1.8rem;"><i class="fa-solid fa-waveform-lines"></i></div>
                        <p style="font-size:0.82rem; color:var(--text-muted); margin:0;">
                            Drop audio here or <span style="color:var(--primary);">browse</span>
                        </p>
                        <p class="drop-hint">MP3, WAV — Max 10MB</p>
                    </div>
                    <div id="${id}" style="display:none;" class="file-preview">
                        <i class="fa-solid fa-music" style="color:var(--primary); font-size:1.5rem;"></i>
                        <div>
                            <div class="file-name" id="${id}FileName"></div>
                            <div class="file-size" id="${id}FileSize"></div>
                        </div>
                    </div>
                </div>
            </div>`;
        trackContainer.insertAdjacentHTML('beforeend', html);
    });

    trackContainer.addEventListener('click', function(e) {
        if (e.target.closest('.remove-track')) {
            e.target.closest('.track-entry').remove();
            const remaining = trackContainer.querySelectorAll('.track-entry');
            trackCount = 0;
            remaining.forEach(row => {
                trackCount++;
                row.querySelector('.track-number-label').textContent = 'Track ' + trackCount;
            });
        }
    });
})();
</script>

<?php include 'includes/footer.php'; ?>