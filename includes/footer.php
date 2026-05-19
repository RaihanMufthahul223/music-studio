<footer class="footer">
    <div class="container">
        <p>&copy; <?= date('Y'); ?> Music Studio. Curated Music Community. All rights reserved.</p>
    </div>
</footer>

<!-- Hidden audio engine -->
<audio id="globalAudio" preload="none"></audio>

<!-- ══════════════════════════════════════════════════════
     GLOBAL PERSISTENT PLAYER BAR
     All critical layout properties are inlined to guarantee
     they are applied even if the external CSS is cached.
══════════════════════════════════════════════════════ -->
<div id="globalPlayer"
     style="
       display:none;
       position:fixed;
       bottom:0; left:0; right:0;
       z-index:9999;
       height:76px;
       background:#fff;
       border-top:1px solid #e2e8f0;
       box-shadow:0 -4px 24px rgba(0,0,0,0.10);
       align-items:center;
       gap:1.25rem;
       padding:0 1.25rem;
       flex-wrap:nowrap;
       overflow:hidden;
     ">

    <!-- LEFT: Cover + Track info -->
    <div style="display:flex;align-items:center;gap:0.75rem;min-width:160px;max-width:220px;flex-shrink:0;">
        <img id="playerCover" src="" alt=""
             style="width:50px;height:50px;border-radius:8px;object-fit:cover;border:1px solid #e2e8f0;flex-shrink:0;">
        <div style="overflow:hidden;">
            <div id="playerTitle"
                 style="font-weight:600;font-size:0.88rem;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">—</div>
            <div id="playerArtist"
                 style="font-size:0.76rem;color:#6366f1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">—</div>
        </div>
    </div>

    <!-- CENTRE: Controls + Seek -->
    <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:4px;min-width:0;">

        <!-- Transport buttons -->
        <div style="display:flex;align-items:center;gap:0.5rem;">
            <button id="playerPrev"  class="gp-btn" title="Previous" style="background:none;border:none;cursor:pointer;width:32px;height:32px;border-radius:50%;color:#64748b;font-size:0.9rem;display:flex;align-items:center;justify-content:center;">
                <i class="fa-solid fa-backward-step"></i>
            </button>
            <button id="playerPlayPause" title="Play / Pause"
                    style="background:#6366f1;border:none;cursor:pointer;width:38px;height:38px;border-radius:50%;color:#fff;font-size:1rem;display:flex;align-items:center;justify-content:center;">
                <i class="fa-solid fa-play"></i>
            </button>
            <button id="playerNext"  class="gp-btn" title="Next" style="background:none;border:none;cursor:pointer;width:32px;height:32px;border-radius:50%;color:#64748b;font-size:0.9rem;display:flex;align-items:center;justify-content:center;">
                <i class="fa-solid fa-forward-step"></i>
            </button>
        </div>

        <!-- Seek bar -->
        <div style="display:flex;align-items:center;gap:0.5rem;width:100%;max-width:480px;">
            <span id="playerCurrentTime" style="font-size:0.72rem;color:#64748b;width:34px;text-align:right;flex-shrink:0;">0:00</span>
            <input type="range" id="playerSeek" min="0" max="100" value="0" step="0.1"
                   style="flex:1;height:4px;cursor:pointer;accent-color:#6366f1;">
            <span id="playerDuration" style="font-size:0.72rem;color:#64748b;width:34px;flex-shrink:0;">0:00</span>
        </div>
    </div>

    <!-- RIGHT: Volume -->
    <div style="display:flex;align-items:center;gap:0.5rem;flex-shrink:0;min-width:100px;">
        <i class="fa-solid fa-volume-high" id="playerVolIcon"
           style="color:#64748b;font-size:0.9rem;cursor:pointer;width:18px;text-align:center;"></i>
        <input type="range" id="playerVolume" min="0" max="1" step="0.05" value="1"
               style="width:80px;height:4px;cursor:pointer;accent-color:#6366f1;">
    </div>

    <!-- CLOSE -->
    <button id="playerClose" title="Close"
            style="background:none;border:none;cursor:pointer;width:30px;height:30px;border-radius:50%;color:#94a3b8;font-size:0.85rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <i class="fa-solid fa-xmark"></i>
    </button>
</div>

<script src="assets/js/player.js"></script>
</body>
</html>
