/**
 * Music Studio — Global Persistent Audio Player
 * Handles playback, prev/next, seek, volume across all pages (HTMX Compatible).
 */
(function () {
    'use strict';

    /* ── State ─────────────────────────────────────────── */
    let playlist    = [];   // [{src, title, artist, cover}]
    let currentIdx  = -1;
    let isSeeking   = false;
    let isPlayerInitialized = false; // Mencegah global player dirender ganda

    /* ── DOM refs (resolved dynamically) ───────────────── */
    let audio, bar, coverEl, titleEl, artistEl,
        btnPlay, btnPrev, btnNext, btnClose,
        seekBar, currentTimeEl, durationEl,
        volBar, volIcon, btnMute, btnFav,
        canvas, canvasCtx, btnLyrics, drawerLyrics, contentLyrics, btnLyricsClose;

    /* ── Audio Context & Analyser refs (lazy initialized) ─ */
    let audioCtx, analyser, source, dataArray, bufferLength, visualizerActive = false;

    /* ── Helpers ────────────────────────────────────────── */
    function fmt(sec) {
        if (!sec || isNaN(sec)) return '0:00';
        const m = Math.floor(sec / 60);
        const s = Math.floor(sec % 60);
        return m + ':' + String(s).padStart(2, '0');
    }

    function setIcon(btn, icon) {
        if (btn) btn.innerHTML = `<i class="fa-solid ${icon}"></i>`;
    }

    function updatePlayerFavUI(t) {
        if (!btnFav) return;
        if (t.is_favorited) {
            btnFav.innerHTML = '<i class="fa-solid fa-heart" style="color: var(--accent);"></i>';
            btnFav.title = 'Remove from Favorites';
        } else {
            btnFav.innerHTML = '<i class="fa-regular fa-heart"></i>';
            btnFav.title = 'Add to Favorites';
        }
    }

    function togglePlayerFavorite() {
        if (currentIdx === -1 || !playlist[currentIdx]) return;
        const t = playlist[currentIdx];
        const csrfToken = btnFav.getAttribute('data-csrf');
        
        btnFav.disabled = true;
        
        const formData = new FormData();
        formData.append('track_id', t.id);
        formData.append('csrf_token', csrfToken);
        
        fetch('index.php?page=favorite_track', {
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'text/html'
            }
        })
        .then(response => {
            const triggers = response.headers.get('HX-Trigger');
            if (triggers) {
                try {
                    const parsed = JSON.parse(triggers);
                    for (const [evtName, evtData] of Object.entries(parsed)) {
                        const event = new CustomEvent(evtName, { detail: evtData });
                        document.body.dispatchEvent(event);
                    }
                } catch(e) {}
            }
            return response.text();
        })
        .then(html => {
            t.is_favorited = html.includes('fa-solid') ? 1 : 0;
            updatePlayerFavUI(t);
            
            const trackFavBtn = document.getElementById('btn-fav-' + t.id);
            if (trackFavBtn) {
                trackFavBtn.innerHTML = html;
            }
        })
        .catch(err => {
            console.error(err);
        })
        .finally(() => {
            btnFav.disabled = false;
        });
    }

    /* ── Audio Visualizer Helpers ───────────────────────── */
    function initAudioContext() {
        if (audioCtx) return;
        try {
            const AudioContextClass = window.AudioContext || window.webkitAudioContext;
            audioCtx = new AudioContextClass();
            analyser = audioCtx.createAnalyser();
            analyser.fftSize = 256;
            
            source = audioCtx.createMediaElementSource(audio);
            source.connect(analyser);
            analyser.connect(audioCtx.destination);
            
            bufferLength = analyser.frequencyBinCount;
            dataArray = new Uint8Array(bufferLength);
        } catch (e) {
            console.error("Failed to initialize AudioContext:", e);
        }
    }

    function resizeCanvas() {
        if (!canvas || !bar) return;
        canvas.width = bar.clientWidth;
        canvas.height = bar.clientHeight;
    }

    function drawRoundedRect(ctx, x, y, width, height, radius) {
        if (height < radius * 2) radius = height / 2;
        if (width < radius * 2) radius = width / 2;
        if (radius < 0) radius = 0;
        ctx.beginPath();
        ctx.moveTo(x + radius, y);
        ctx.arcTo(x + width, y, x + width, y + height, radius);
        ctx.arcTo(x + width, y + height, x, y + height, radius);
        ctx.arcTo(x, y + height, x, y, radius);
        ctx.arcTo(x, y, x + width, y, radius);
        ctx.closePath();
        ctx.fill();
    }

    function draw() {
        if (!audioCtx || audio.paused || !canvas || !canvasCtx) {
            visualizerActive = false;
            return;
        }
        
        visualizerActive = true;
        requestAnimationFrame(draw);

        analyser.getByteFrequencyData(dataArray);

        canvasCtx.clearRect(0, 0, canvas.width, canvas.height);

        // Calculate bar width to cover the full canvas width
        const barWidth = (canvas.width / bufferLength) * 1.3;
        let x = 0;

        // Violet-Pink linear gradient
        const grad = canvasCtx.createLinearGradient(0, 0, canvas.width, 0);
        grad.addColorStop(0, '#a855f7');
        grad.addColorStop(0.5, '#ec4899');
        grad.addColorStop(1, '#a855f7');
        canvasCtx.fillStyle = grad;

        // Subtle glowing shadow
        canvasCtx.shadowBlur = 8;
        canvasCtx.shadowColor = 'rgba(236, 72, 153, 0.4)';

        for (let i = 0; i < bufferLength; i++) {
            const percent = dataArray[i] / 255.0;
            // Scale bar height to fit the canvas beautifully
            const barHeight = percent * canvas.height * 0.72;
            
            // Draw symmetrical capsules centered on the horizontal axis
            const y = (canvas.height - barHeight) / 2;
            
            drawRoundedRect(canvasCtx, x, y, barWidth * 0.55, barHeight, 4);

            x += barWidth;
        }
    }
    /* ── Lyrics Helpers ─────────────────────────────────── */
    function toggleLyrics() {
        if (!drawerLyrics) return;
        if (drawerLyrics.style.display === 'flex') {
            closeLyrics();
        } else {
            openLyrics();
        }
    }

    function openLyrics() {
        if (!drawerLyrics || !btnLyrics) return;
        drawerLyrics.style.display = 'flex';
        btnLyrics.classList.add('active');
    }

    function closeLyrics() {
        if (!drawerLyrics || !btnLyrics) return;
        drawerLyrics.style.display = 'none';
        btnLyrics.classList.remove('active');
    }

    /* ── Core playback ─────────────────────────────────── */
    function loadAndPlay(idx) {
        if (idx < 0 || idx >= playlist.length) return;
        currentIdx = idx;
        const t = playlist[idx];

        audio.src = t.src;
        audio.load();
        audio.play().catch(() => {});

        // Update player bar UI
        coverEl.src         = t.cover || 'assets/img/default_cover.png';
        coverEl.onerror     = () => { coverEl.src = 'https://via.placeholder.com/56?text=♪'; };
        titleEl.textContent  = t.title;
        artistEl.textContent = t.artist;

        if (btnFav) {
            btnFav.style.display = 'block';
            updatePlayerFavUI(t);
        }

        // Update Lyrics Button and Content
        const lyricsText = t.lyrics ? t.lyrics.trim() : '';
        if (btnLyrics) {
            if (lyricsText) {
                btnLyrics.style.display = 'block';
                const safeLyrics = lyricsText
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;")
                    .replace(/"/g, "&quot;")
                    .replace(/'/g, "&#039;")
                    .replace(/\n/g, '<br>');
                if (contentLyrics) contentLyrics.innerHTML = safeLyrics;
            } else {
                btnLyrics.style.display = 'none';
                if (contentLyrics) contentLyrics.innerHTML = '<span style="color:var(--text-faint);">Lyrics not available for this track.</span>';
                closeLyrics();
            }
        }

        bar.style.display = 'flex';
        resizeCanvas();
        document.body.classList.add('has-player');

        // Highlight active row in tracklist (if on album page)
        highlightRow(idx);

        // Reset seek
        seekBar.value       = 0;
        currentTimeEl.textContent = '0:00';
        durationEl.textContent    = '0:00';
    }

    function togglePlay() {
        if (audio.paused) {
            audio.play().catch(() => {});
        } else {
            audio.pause();
        }
    }

    /* ── Track highlighting ─────────────────────────────── */
    function highlightRow(idx) {
        const trackListEl = document.getElementById('trackList');
        let shouldHighlight = false;

        if (trackListEl && currentIdx !== -1) {
            const pageAlbumId = trackListEl.getAttribute('data-album-id');
            const currentTrack = playlist[currentIdx];
            if (currentTrack && String(currentTrack.album_id) === String(pageAlbumId)) {
                shouldHighlight = true;
            }
        }

        document.querySelectorAll('.track-row').forEach(function(row, i) {
            const icon    = row.querySelector('.track-play-icon');

            if (shouldHighlight && i === idx) {
                row.classList.add('track-playing');
                if (icon)   icon.className   = 'fa-solid fa-pause track-play-icon';
            } else {
                row.classList.remove('track-playing');
                if (icon)   icon.className   = 'fa-solid fa-play track-play-icon';
            }
        });
    }

    function updatePlayIcon() {
        if (!btnPlay) return;
        if (audio.paused) {
            setIcon(btnPlay, 'fa-play');
            const activeRow = document.querySelector('.track-row.track-playing');
            if (activeRow) {
                const icon = activeRow.querySelector('.track-play-icon');
                if (icon) icon.className = 'fa-solid fa-play track-play-icon';
            }
        } else {
            setIcon(btnPlay, 'fa-pause');
            const activeRow = document.querySelector('.track-row.track-playing');
            if (activeRow) {
                const icon = activeRow.querySelector('.track-play-icon');
                if (icon) icon.className = 'fa-solid fa-pause track-play-icon';
            }
        }
    }

    // Toggle favorite track from tracklist using native JS Fetch (HTMX-free for maximum robustness)
    window.toggleTrackFavorite = function (trackId, btn, event) {
        if (event) event.stopPropagation();
        const csrfToken = btn.getAttribute('data-csrf');
        if (!csrfToken) return;
        
        btn.disabled = true;
        
        const formData = new FormData();
        formData.append('track_id', trackId);
        formData.append('csrf_token', csrfToken);
        
        fetch('index.php?page=favorite_track', {
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'text/html'
            }
        })
        .then(response => {
            const triggers = response.headers.get('HX-Trigger');
            if (triggers) {
                try {
                    const parsed = JSON.parse(triggers);
                    for (const [evtName, evtData] of Object.entries(parsed)) {
                        const event = new CustomEvent(evtName, { detail: evtData });
                        document.body.dispatchEvent(event);
                    }
                } catch(e) {}
            }
            return response.text();
        })
        .then(html => {
            btn.innerHTML = html;
        })
        .catch(err => {
            console.error(err);
        })
        .finally(() => {
            btn.disabled = false;
        });
    };

    /* ── Public API (called from view HTML) ─────────────── */
    window.NeedlePlayer = {
        load: function (tracks, startIdx) {
            playlist   = tracks;
            loadAndPlay(startIdx);
        },
        toggleTrack: function (tracks, idx) {
            const currentTrack = playlist[currentIdx];
            const clickedTrack = tracks[idx];
            
            const isSameTrack = currentIdx === idx &&
                                currentTrack &&
                                clickedTrack &&
                                String(currentTrack.album_id) === String(clickedTrack.album_id);

            playlist = tracks;

            if (isSameTrack) {
                togglePlay();
            } else {
                loadAndPlay(idx);
            }
        }
    };

    /* ── Initialization Functions ──────────────────────── */

    // 1. Inisialisasi Player Global (Hanya Berjalan Sekali)
    function initGlobalPlayerCore() {
        if (isPlayerInitialized) return;

        audio        = document.getElementById('globalAudio');
        bar          = document.getElementById('globalPlayer');
        coverEl      = document.getElementById('playerCover');
        titleEl      = document.getElementById('playerTitle');
        artistEl     = document.getElementById('playerArtist');
        btnPlay      = document.getElementById('playerPlayPause');
        btnPrev      = document.getElementById('playerPrev');
        btnNext      = document.getElementById('playerNext');
        btnClose     = document.getElementById('playerClose');
        seekBar      = document.getElementById('playerSeek');
        currentTimeEl = document.getElementById('playerCurrentTime');
        durationEl   = document.getElementById('playerDuration');
        volBar       = document.getElementById('playerVolume');
        volIcon      = document.getElementById('playerVolIcon');
        btnFav       = document.getElementById('playerFav');
        canvas       = document.getElementById('playerVisualizer');
        btnLyrics    = document.getElementById('playerLyricsBtn');
        drawerLyrics = document.getElementById('lyricsDrawer');
        contentLyrics = document.getElementById('lyricsContent');
        btnLyricsClose = document.getElementById('lyricsCloseBtn');

        if (canvas) {
            canvasCtx = canvas.getContext('2d');
            resizeCanvas();
            window.addEventListener('resize', resizeCanvas);
        }

        if (btnFav) {
            btnFav.addEventListener('click', function () {
                togglePlayerFavorite();
            });
        }

        if (btnLyrics) {
            btnLyrics.addEventListener('click', function () {
                toggleLyrics();
            });
        }

        if (btnLyricsClose) {
            btnLyricsClose.addEventListener('click', function () {
                closeLyrics();
            });
        }

        if (!audio) return;

        // Load Volume dari localStorage
        const savedVolume = localStorage.getItem('needle_volume');
        if (savedVolume !== null && volBar) {
            audio.volume = parseFloat(savedVolume);
            volBar.value = parseFloat(savedVolume);
        }
        updateVolIcon();

        /* Audio events */
        audio.addEventListener('play',  function() {
            initAudioContext();
            if (audioCtx && audioCtx.state === 'suspended') {
                audioCtx.resume();
            }
            updatePlayIcon();
            
            if (!visualizerActive && canvas && canvasCtx) {
                visualizerActive = true;
                requestAnimationFrame(draw);
            }
        });
        audio.addEventListener('pause', function() {
            updatePlayIcon();
            visualizerActive = false;
        });

        audio.addEventListener('timeupdate', function () {
            if (isSeeking || !audio.duration) return;
            seekBar.value = (audio.currentTime / audio.duration) * 100;
            currentTimeEl.textContent = fmt(audio.currentTime);
        });

        audio.addEventListener('loadedmetadata', function () {
            durationEl.textContent = fmt(audio.duration);
        });

        audio.addEventListener('ended', function () {
            if (currentIdx < playlist.length - 1) {
                loadAndPlay(currentIdx + 1);
            } else {
                setIcon(btnPlay, 'fa-play');
                highlightRow(-1);
            }
        });

        /* Control buttons */
        if (btnPlay) {
            btnPlay.addEventListener('click', function () {
                if (currentIdx === -1 && playlist.length > 0) {
                    loadAndPlay(0);
                } else {
                    togglePlay();
                }
            });
        }

        if (btnPrev) {
            btnPrev.addEventListener('click', function () {
                if (audio.currentTime > 3) {
                    audio.currentTime = 0;
                } else {
                    loadAndPlay(Math.max(0, currentIdx - 1));
                }
            });
        }

        if (btnNext) {
            btnNext.addEventListener('click', function () {
                loadAndPlay(Math.min(playlist.length - 1, currentIdx + 1));
            });
        }

        if (btnClose) {
            btnClose.addEventListener('click', function () {
                audio.pause();
                audio.src = '';
                bar.style.display = 'none';
                document.body.classList.remove('has-player');
                currentIdx = -1;
                playlist   = [];
                highlightRow(-1);
                closeLyrics();
            });
        }

        /* Seek */
        if (seekBar) {
            seekBar.addEventListener('mousedown', () => { isSeeking = true; });
            seekBar.addEventListener('input', function () {
                if (audio.duration) {
                    currentTimeEl.textContent = fmt((seekBar.value / 100) * audio.duration);
                }
            });
            seekBar.addEventListener('change', function () {
                if (audio.duration) {
                    audio.currentTime = (seekBar.value / 100) * audio.duration;
                }
                isSeeking = false;
            });
        }

        /* Volume */
        if (volBar) {
            volBar.addEventListener('input', function () {
                audio.volume = volBar.value;
                localStorage.setItem('needle_volume', audio.volume); // Simpan ke storage
                updateVolIcon();
            });
        }

        function updateVolIcon() {
            if (!volIcon) return;
            const v = audio.volume;
            if (v === 0) {
                volIcon.className = 'fa-solid fa-volume-xmark';
            } else if (v < 0.5) {
                volIcon.className = 'fa-solid fa-volume-low';
            } else {
                volIcon.className = 'fa-solid fa-volume-high';
            }
        }

        /* Mute toggle via icon click */
        if (volIcon) {
            volIcon.addEventListener('click', function () {
                if (audio.volume > 0) {
                    audio._prevVol = audio.volume;
                    audio.volume   = 0;
                    if (volBar) volBar.value = 0;
                } else {
                    audio.volume = audio._prevVol || 1;
                    if (volBar) volBar.value = audio.volume;
                }
                localStorage.setItem('needle_volume', audio.volume); // Simpan ke storage
                updateVolIcon();
            });
        }

        isPlayerInitialized = true;
    }

    // 2. Inisialisasi Elemen Spesifik Halaman (Berjalan Setiap Kali HTMX Memuat Halaman)
    function initPageSpecificLogic() {
        /* ── Star Rating ───── */
        const stars       = document.querySelectorAll('.star-rating i');
        const ratingInput = document.getElementById('rating-input');

        if (stars.length > 0 && ratingInput) {
            stars.forEach(star => {
                star.addEventListener('click', function () {
                    let value = this.getAttribute('data-value');
                    ratingInput.value = value;
                    stars.forEach(s => {
                        s.classList.remove('fa-solid');
                        s.classList.add('fa-regular');
                    });
                    for (let i = 0; i < value; i++) {
                        stars[i].classList.remove('fa-regular');
                        stars[i].classList.add('fa-solid');
                    }
                });
                star.addEventListener('mouseover', function () {
                    let value = this.getAttribute('data-value');
                    stars.forEach((s, index) => {
                        s.style.color = index < value ? '#f59e0b' : '#e2e8f0';
                    });
                });
                star.addEventListener('mouseout', function () {
                    let current = ratingInput.value;
                    stars.forEach((s, index) => {
                        s.style.color = '';
                        if (index < current) {
                            s.classList.remove('fa-regular');
                            s.classList.add('fa-solid');
                        } else {
                            s.classList.remove('fa-solid');
                            s.classList.add('fa-regular');
                        }
                    });
                });
            });
        }

        /* ── Kembalikan Highlight Track (Jika kembali ke album yang sedang diputar) ───── */
        if (currentIdx !== -1) {
            highlightRow(currentIdx);
            updatePlayIcon();
        }
    }

    // Listen to favorite toggles from HTMX tracklist clicks to synchronize player state
    document.body.addEventListener('favoriteToggled', function (evt) {
        const data = evt.detail;
        if (!data || !data.trackId) return;
        
        playlist.forEach(function(track) {
            if (String(track.id) === String(data.trackId)) {
                track.is_favorited = data.isFavorited ? 1 : 0;
            }
        });
        
        if (currentIdx !== -1 && playlist[currentIdx] && String(playlist[currentIdx].id) === String(data.trackId)) {
            updatePlayerFavUI(playlist[currentIdx]);
        }
    });

    /* ── HTMX & DOMContentLoaded Bindings ──────────────── */
    
    // Dipicu saat pertama kali buka website
    document.addEventListener('DOMContentLoaded', function () {
        initGlobalPlayerCore();
        initPageSpecificLogic();
    });

    // Dipicu setiap kali navigasi antar halaman menggunakan HTMX selesai
    document.addEventListener('htmx:afterSwap', function () {
        initPageSpecificLogic();
    });

})();