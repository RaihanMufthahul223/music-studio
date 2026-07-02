</div><!-- /main-container -->

<!-- ═══════════════ FOOTER ═══════════════ -->
<footer class="footer">
    <div class="container">
        <div class="footer-top">
            <div class="footer-brand-col">
                <div class="footer-brand">
                    <i class="fa-solid fa-compact-disc"></i>
                    Music Studio
                </div>
                <p class="footer-desc">
                    A community platform for discovering, reviewing, and celebrating independent music.
                    Support your favorite underground artists.
                </p>
            </div>
            <div class="footer-col">
                <h5>Explore</h5>
                <ul class="footer-links">
                    <li><a href="index.php?page=home">Browse Albums</a></li>
                    <li><a href="index.php?page=home">Latest Releases</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="index.php?page=dashboard">Dashboard</a></li>
                        <li><a href="index.php?page=profile">My Collection</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="footer-col">
                <h5>Account</h5>
                <ul class="footer-links">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="index.php?page=profile">My Profile</a></li>
                        <?php if (($_SESSION['role'] ?? '') === 'artist' || ($_SESSION['role'] ?? '') === 'admin'): ?>
                            <li><a href="index.php?page=upload_track">Upload Release</a></li>
                        <?php endif; ?>
                        <li><a href="index.php?page=logout" hx-boost="false">Sign Out</a></li>
                    <?php else: ?>
                        <li><a href="index.php?page=login">Sign In</a></li>
                        <li><a href="index.php?page=register">Create Account</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> Music Studio. All rights reserved.</p>
            <p>Made with <span style="color:var(--accent);">♥</span> for independent music.</p>
        </div>
    </div>
</footer>

<!-- ═══════════════ HIDDEN AUDIO ═══════════════ -->
<audio id="globalAudio" preload="none"></audio>

<!-- ═══════════════ LYRICS DRAWER ═══════════════ -->
<div id="lyricsDrawer">
    <div class="lyrics-header" style="display:flex; align-items:center; justify-content:space-between; padding:1.25rem 1.25rem 0.75rem; border-bottom:1px solid var(--glass-border);">
        <h4 style="margin:0; font-size:1.1rem; display:flex; align-items:center; gap:0.5rem; background:var(--gradient); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;">
            <i class="fa-solid fa-microphone-lines" style="-webkit-text-fill-color:var(--accent);"></i> Lyrics
        </h4>
        <button id="lyricsCloseBtn" title="Close Lyrics" style="background:transparent; border:none; color:var(--text-muted); cursor:pointer; font-size:1.1rem; transition:var(--transition); margin-left:auto; display:flex; align-items:center; justify-content:center; width:28px; height:28px; border-radius:50%;">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <div id="lyricsContent" style="flex:1; overflow-y:auto; padding:1.5rem; text-align:center; font-family:'Outfit', sans-serif; font-size:1.05rem; line-height:1.9; color:var(--text-main); font-weight:500;">
        <!-- Lyrics content populated dynamically -->
    </div>
</div>

<!-- ═══════════════ GLOBAL PLAYER ═══════════════ -->
<div id="globalPlayer" style="display:none; overflow:hidden;">
    <canvas id="playerVisualizer"></canvas>

    <!-- Track Info -->
    <div class="info-block" style="display:flex; align-items:center; gap:0.85rem; min-width:180px; max-width:280px; flex-shrink:0;">
        <img id="playerCover" src="" alt="cover">
        <div style="overflow:hidden; min-width:0; flex:1;">
            <div id="playerTitle" style="font-weight:600; font-size:0.88rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">—</div>
            <div id="playerArtist" style="font-size:0.76rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">—</div>
        </div>
        <!-- Player Like Button -->
        <button id="playerFav" title="Like Track" data-csrf="<?= generate_csrf_token() ?>" style="background:transparent; border:none; color:var(--text-muted); cursor:pointer; font-size:1.1rem; padding:0.25rem; transition:var(--transition); display:none;">
            <i class="fa-regular fa-heart"></i>
        </button>
        <!-- Player Lyrics Button -->
        <button id="playerLyricsBtn" title="Lyrics" style="background:transparent; border:none; color:var(--text-muted); cursor:pointer; font-size:1rem; padding:0.25rem; transition:var(--transition); display:none; margin-left:0.35rem;">
            <i class="fa-solid fa-microphone-lines"></i>
        </button>
    </div>

    <!-- Centre: Controls + Seek -->
    <div style="flex:1; display:flex; flex-direction:column; align-items:center; gap:5px; min-width:0;">

        <div style="display:flex; align-items:center; gap:0.6rem;">
            <button id="playerPrev" title="Previous">
                <i class="fa-solid fa-backward-step"></i>
            </button>
            <button id="playerPlayPause" title="Play / Pause">
                <i class="fa-solid fa-play"></i>
            </button>
            <button id="playerNext" title="Next">
                <i class="fa-solid fa-forward-step"></i>
            </button>
        </div>

        <div style="display:flex; align-items:center; gap:0.6rem; width:100%; max-width:520px;">
            <span id="playerCurrentTime">0:00</span>
            <input type="range" id="playerSeek" min="0" max="100" value="0" step="0.1">
            <span id="playerDuration">0:00</span>
        </div>
    </div>

    <!-- Volume -->
    <div style="display:flex; align-items:center; gap:0.5rem; flex-shrink:0; min-width:110px;">
        <i class="fa-solid fa-volume-high" id="playerVolIcon"></i>
        <input type="range" id="playerVolume" min="0" max="1" step="0.05" value="1">
    </div>

    <!-- Close -->
    <button id="playerClose" title="Close">
        <i class="fa-solid fa-xmark"></i>
    </button>
</div>

</body>
</html>