/**
 * Music Studio — Global Persistent Audio Player
 * Handles playback, prev/next, seek, volume across all pages.
 */
(function () {
    'use strict';

    /* ── State ─────────────────────────────────────────── */
    let playlist    = [];   // [{src, title, artist, cover}]
    let currentIdx  = -1;
    let isSeeking   = false;

    /* ── DOM refs (resolved after DOMContentLoaded) ────── */
    let audio, bar, coverEl, titleEl, artistEl,
        btnPlay, btnPrev, btnNext, btnClose,
        seekBar, currentTimeEl, durationEl,
        volBar, volIcon, btnMute;

    /* ── Helpers ────────────────────────────────────────── */
    function fmt(sec) {
        if (!sec || isNaN(sec)) return '0:00';
        const m = Math.floor(sec / 60);
        const s = Math.floor(sec % 60);
        return m + ':' + String(s).padStart(2, '0');
    }

    function setIcon(btn, icon) {
        btn.innerHTML = `<i class="fa-solid ${icon}"></i>`;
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

        bar.style.display = 'flex';
        document.body.style.paddingBottom = '80px';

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
        document.querySelectorAll('.track-row').forEach(function(row, i) {
            const icon    = row.querySelector('.track-play-icon');
            const numDef  = row.querySelector('.track-num-default');
            const numEq   = row.querySelector('.track-eq');

            if (i === idx) {
                row.classList.add('track-playing');
                if (icon)   icon.className   = 'fa-solid fa-pause track-play-icon';
                if (numDef) numDef.style.display = 'none';
                if (numEq)  numEq.style.display  = 'inline';
            } else {
                row.classList.remove('track-playing');
                if (icon)   icon.className   = 'fa-solid fa-play track-play-icon';
                if (numDef) numDef.style.display = 'inline';
                if (numEq)  numEq.style.display  = 'none';
            }
        });
    }

    function updatePlayIcon() {
        if (!btnPlay) return;
        if (audio.paused) {
            setIcon(btnPlay, 'fa-play');
            // also update row icon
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

    /* ── Public API (called from view HTML) ─────────────── */
    window.NeedlePlayer = {
        /**
         * Load a playlist and start playing from `startIdx`.
         * @param {Array}  tracks   [{src, title, artist, cover}]
         * @param {number} startIdx index to start from
         */
        load: function (tracks, startIdx) {
            playlist   = tracks;
            loadAndPlay(startIdx);
        },
        /**
         * Toggle play/pause for a specific track index
         * (used by row buttons when a track is already loaded).
         */
        toggleTrack: function (tracks, idx) {
            playlist = tracks;
            if (currentIdx === idx) {
                togglePlay();
            } else {
                loadAndPlay(idx);
            }
        }
    };

    /* ── DOMContentLoaded ──────────────────────────────── */
    document.addEventListener('DOMContentLoaded', function () {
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

        if (!audio) return;

        /* Audio events */
        audio.addEventListener('play',  updatePlayIcon);
        audio.addEventListener('pause', updatePlayIcon);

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
                // End of playlist
                setIcon(btnPlay, 'fa-play');
                highlightRow(-1);
            }
        });

        /* Control buttons */
        btnPlay.addEventListener('click', function () {
            if (currentIdx === -1 && playlist.length > 0) {
                loadAndPlay(0);
            } else {
                togglePlay();
            }
        });

        btnPrev.addEventListener('click', function () {
            if (audio.currentTime > 3) {
                audio.currentTime = 0;
            } else {
                loadAndPlay(Math.max(0, currentIdx - 1));
            }
        });

        btnNext.addEventListener('click', function () {
            loadAndPlay(Math.min(playlist.length - 1, currentIdx + 1));
        });

        btnClose.addEventListener('click', function () {
            audio.pause();
            audio.src = '';
            bar.style.display = 'none';
            document.body.style.paddingBottom = '';
            currentIdx = -1;
            playlist   = [];
            highlightRow(-1);
        });

        /* Seek */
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

        /* Volume */
        volBar.addEventListener('input', function () {
            audio.volume = volBar.value;
            updateVolIcon();
        });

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
                    volBar.value   = 0;
                } else {
                    audio.volume = audio._prevVol || 1;
                    volBar.value = audio.volume;
                }
                updateVolIcon();
            });
        }

        /* ── Star Rating (from main.js, merged here) ───── */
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
    });
})();
