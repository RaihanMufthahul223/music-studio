// ═══════════════════════════════════════════════════
//  main.js — Music Studio UI Interactions
// ═══════════════════════════════════════════════════

document.addEventListener('DOMContentLoaded', initUI);
document.addEventListener('htmx:afterSwap', initUI);  // Re-init after HTMX swaps

function initUI() {

    // ── 1. Hamburger Menu ───────────────────────────
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const mobileNav    = document.getElementById('mobileNav');
    const appSidebar   = document.getElementById('appSidebar');

    if (hamburgerBtn && mobileNav) {
        hamburgerBtn.addEventListener('click', () => {
            hamburgerBtn.classList.toggle('active');
            mobileNav.classList.toggle('active');
        });

        // Close on overlay link click
        mobileNav.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', () => {
                hamburgerBtn.classList.remove('active');
                mobileNav.classList.remove('active');
            });
        });

        // Close on outside tap
        document.addEventListener('click', (e) => {
            if (!hamburgerBtn.contains(e.target) && !mobileNav.contains(e.target)) {
                hamburgerBtn.classList.remove('active');
                mobileNav.classList.remove('active');
            }
        });
    }

    // ── 2. Sidebar mobile toggle (hamburger also toggles sidebar) ──
    if (hamburgerBtn && appSidebar) {
        hamburgerBtn.addEventListener('click', () => {
            // On very small screens, also toggle the aside sidebar
            if (window.innerWidth <= 768) {
                appSidebar.classList.toggle('open');
            }
        });
    }

    // ── 3. Star Rating ──────────────────────────────
    const stars       = document.querySelectorAll('.star-rating i');
    const ratingInput = document.getElementById('rating-input');

    if (stars.length > 0 && ratingInput) {
        stars.forEach(star => {
            star.addEventListener('click', function () {
                const val = parseInt(this.getAttribute('data-value'));
                ratingInput.value = val;
                stars.forEach((s, idx) => {
                    if (idx < val) {
                        s.classList.replace('fa-regular', 'fa-solid');
                        s.style.color = 'var(--warning)';
                    } else {
                        s.classList.replace('fa-solid', 'fa-regular');
                        s.style.color = 'var(--text-faint)';
                    }
                });
            });

            star.addEventListener('mouseover', function () {
                const val = parseInt(this.getAttribute('data-value'));
                stars.forEach((s, idx) => {
                    s.style.color = idx < val ? 'var(--warning)' : 'var(--text-faint)';
                });
            });

            star.addEventListener('mouseout', function () {
                const current = parseInt(ratingInput.value);
                stars.forEach((s, idx) => {
                    s.style.color = idx < current ? 'var(--warning)' : 'var(--text-faint)';
                });
            });
        });
    }

    // ── 4. Count-Up Animation for Stat Cards ────────
    document.querySelectorAll('.stat-value[data-count]').forEach(el => {
        const target = parseInt(el.getAttribute('data-count')) || 0;
        if (target === 0) return;
        let start = 0;
        const duration = 1200;
        const step = Math.ceil(target / (duration / 16));
        const timer = setInterval(() => {
            start += step;
            if (start >= target) { start = target; clearInterval(timer); }
            el.textContent = start;
        }, 16);
    });

    // ── 5. Drag & Drop for Drop Zones ───────────────
    document.querySelectorAll('.drop-zone').forEach(zone => {
        zone.addEventListener('dragover', (e) => {
            e.preventDefault();
            zone.classList.add('dragover');
        });
        zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
        zone.addEventListener('drop', (e) => {
            e.preventDefault();
            zone.classList.remove('dragover');
            const input = zone.querySelector('input[type="file"]');
            if (input && e.dataTransfer.files.length) {
                input.files = e.dataTransfer.files;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });

    // ── 6. Alert Auto-Dismiss ───────────────────────
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease, max-height 0.5s ease';
            alert.style.opacity    = '0';
            alert.style.maxHeight  = '0';
            alert.style.overflow   = 'hidden';
            alert.style.margin     = '0';
            alert.style.padding    = '0';
            setTimeout(() => alert.remove(), 500);
        }, 6000);
    });

    // ── 7. Smooth navbar hide on scroll down ────────
    let lastScrollY = window.scrollY;
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > lastScrollY && window.scrollY > 100) {
                navbar.style.transform = 'translateY(-100%)';
            } else {
                navbar.style.transform = 'translateY(0)';
            }
            lastScrollY = window.scrollY;
        }, { passive: true });
        navbar.style.transition = 'transform 0.35s cubic-bezier(0.4,0,0.2,1), background 0.3s ease';
    }
}

// ── 8. File Preview ──────────────────────────────────
function previewFile(input, previewId, type) {
    const preview     = document.getElementById(previewId);
    const previewImg  = document.getElementById(previewId + 'Img');
    const fileName    = document.getElementById(previewId + 'FileName');
    const fileSize    = document.getElementById(previewId + 'FileSize');

    if (!input.files || !input.files[0]) return;

    const file = input.files[0];
    const sizeMB = (file.size / 1024 / 1024).toFixed(2);

    if (preview) {
        preview.style.display = 'flex';
        if (fileName) fileName.textContent = file.name;
        if (fileSize) fileSize.textContent = sizeMB + ' MB';
    }

    if (type === 'image' && previewImg) {
        const reader = new FileReader();
        reader.onload = e => { previewImg.src = e.target.result; };
        reader.readAsDataURL(file);
    }

    // Show drop zone success state
    const dropZone = input.closest('.drop-zone');
    if (dropZone) {
        dropZone.querySelector('.drop-zone-icon i').className = 'fa-solid fa-circle-check';
        dropZone.querySelector('.drop-zone-icon').style.color = 'var(--success)';
    }
}

// ── 9. Toast Notification System ─────────────────────
window.showToast = function(msg, type = 'info', duration = 4000) {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const iconMap = { success: 'fa-circle-check', error: 'fa-circle-exclamation', info: 'fa-circle-info' };
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <i class="fa-solid ${iconMap[type] || iconMap.info} toast-icon"></i>
        <span class="toast-msg">${msg}</span>
    `;
    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('toast-out');
        setTimeout(() => toast.remove(), 300);
    }, duration);
};

// ── 10. Confirm Dialogs → Toast-style (non-blocking) ─
// Keep native confirm() as fallback for critical destructive actions
// (delete album / delete review) for now — browser native is fine for safety

// ── 11. HTMX showToast Event Listener ────────────────
document.body.addEventListener('showToast', function (evt) {
    const msg = evt.detail.value || evt.detail.message || evt.detail;
    const type = evt.detail.type || 'info';
    window.showToast(msg, type);
});

