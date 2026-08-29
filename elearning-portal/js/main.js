// ============================================================
// EduLearn Portal - Main JavaScript
// AJAX Search, Filters, OTP, UI Interactions
// ============================================================

// ── Global Search with AJAX ──────────────────────────────────
const globalSearch = document.getElementById('globalSearch');
const searchDropdown = document.getElementById('searchDropdown');
let searchTimer;

if (globalSearch) {
    globalSearch.addEventListener('input', function () {
        clearTimeout(searchTimer);
        const query = this.value.trim();
        if (query.length < 2) {
            searchDropdown.classList.remove('active');
            searchDropdown.innerHTML = '';
            return;
        }
        searchTimer = setTimeout(() => fetchSearchResults(query), 300);
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('#navSearchWrapper')) {
            searchDropdown.classList.remove('active');
        }
    });
}

function fetchSearchResults(query) {
    fetch(`php/search.php?q=${encodeURIComponent(query)}`)
        .then(res => res.json())
        .then(data => {
            if (!data.length) {
                searchDropdown.innerHTML = '<div class="search-item"><span>No results found</span></div>';
            } else {
                searchDropdown.innerHTML = data.map(course => `
                    <div class="search-item" onclick="location.href='course-detail.php?id=${course.id}'">
                        <div class="search-item-info">
                            <div class="title">${escHtml(course.title)}</div>
                            <div class="meta">${escHtml(course.level)} &bull; ${course.price > 0 ? '₹' + course.price : 'Free'}</div>
                        </div>
                    </div>
                `).join('');
            }
            searchDropdown.classList.add('active');
        })
        .catch(() => {
            searchDropdown.innerHTML = '<div class="search-item"><span>Search unavailable</span></div>';
            searchDropdown.classList.add('active');
        });
}

// ── Course Filter with AJAX ──────────────────────────────────
function filterCourses(categorySlug, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const grid = document.getElementById('coursesGrid');
    if (!grid) return;
    grid.innerHTML = '<div style="text-align:center;padding:40px;color:#64748b"><i class="fas fa-spinner fa-spin fa-2x"></i></div>';

    fetch(`php/get_courses.php?cat=${encodeURIComponent(categorySlug)}`)
        .then(res => res.json())
        .then(data => {
            if (!data.length) {
                grid.innerHTML = '<div style="text-align:center;padding:40px;color:#64748b">No courses found in this category.</div>';
                return;
            }
            grid.innerHTML = data.map(renderCourseCard).join('');
        })
        .catch(() => {
            grid.innerHTML = '<div style="text-align:center;padding:40px;color:#ef4444">Failed to load courses. Please refresh.</div>';
        });
}

function renderCourseCard(c) {
    const priceHtml = c.price > 0
        ? `<span class="course-price">₹${parseFloat(c.price).toFixed(2)}</span>`
        : `<span class="course-price free">FREE</span>`;
    const levelClass = { Beginner: 'beginner', Intermediate: 'intermediate', Advanced: 'advanced' }[c.level] || 'beginner';
    return `
        <div class="course-card">
            <div class="course-card-img"><i class="fas fa-book-open"></i></div>
            <div class="course-card-body">
                <span class="course-badge badge-${levelClass}">${escHtml(c.level)}</span>
                <h3 class="course-card-title">${escHtml(c.title)}</h3>
                <div class="course-card-meta">
                    <span><i class="fas fa-clock"></i> ${escHtml(c.duration || 'N/A')}</span>
                    <span><i class="fas fa-tag"></i> ${escHtml(c.category_name || '')}</span>
                </div>
                <div class="course-card-footer">
                    ${priceHtml}
                    <a href="course-detail.php?id=${c.id}" class="btn btn-primary btn-sm">View Course</a>
                </div>
            </div>
        </div>`;
}

// ── OTP Input Handling ────────────────────────────────────────
function setupOTPInputs() {
    const inputs = document.querySelectorAll('.otp-inputs input');
    inputs.forEach((inp, i) => {
        inp.addEventListener('input', () => {
            if (inp.value && i < inputs.length - 1) inputs[i + 1].focus();
            combineOTP(inputs);
        });
        inp.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !inp.value && i > 0) inputs[i - 1].focus();
        });
    });
}

function combineOTP(inputs) {
    const combined = document.getElementById('otpHidden');
    if (combined) combined.value = Array.from(inputs).map(i => i.value).join('');
}

// ── Toggle Nav (Mobile) ───────────────────────────────────────
function toggleNav() {
    document.querySelector('.nav-links').classList.toggle('mobile-open');
}

// ── Enrollment via AJAX ───────────────────────────────────────
function enrollCourse(courseId) {
    fetch('php/enroll.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `course_id=${courseId}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast('Enrolled successfully! 🎉', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(data.message || 'Enrollment failed.', 'error');
        }
    });
}

// ── Mark Lesson Complete ──────────────────────────────────────
function markLesson(lessonId, courseId) {
    fetch('php/progress.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `lesson_id=${lessonId}&course_id=${courseId}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const el = document.getElementById(`lesson-${lessonId}`);
            if (el) el.classList.add('done');
            updateProgress(data.progress);
            showToast('Lesson marked as complete!', 'success');
        }
    });
}

function updateProgress(pct) {
    const bar = document.getElementById('progressFill');
    const label = document.getElementById('progressLabel');
    if (bar) bar.style.width = pct + '%';
    if (label) label.textContent = pct + '%';
}

// ── Toast Notification ────────────────────────────────────────
function showToast(msg, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i> ${msg}`;
    toast.style.cssText = `
        position:fixed;bottom:24px;right:24px;z-index:9999;
        padding:14px 20px;border-radius:10px;color:#fff;
        background:${type === 'success' ? '#10b981' : '#ef4444'};
        box-shadow:0 4px 15px rgba(0,0,0,0.2);
        display:flex;align-items:center;gap:10px;
        font-weight:600;animation:slideIn .3s ease;
    `;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

// ── Utility ──────────────────────────────────────────────────
function escHtml(str) {
    const d = document.createElement('div');
    d.textContent = str || '';
    return d.innerHTML;
}

// ── Init ─────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    setupOTPInputs();

    // Auto-dismiss alerts
    document.querySelectorAll('.alert').forEach(el => {
        setTimeout(() => el.style.opacity = '0', 4000);
        setTimeout(() => el.remove(), 4500);
    });

    // Animate stats
    document.querySelectorAll('.stat-info .value[data-count]').forEach(el => {
        const target = parseInt(el.dataset.count);
        let count = 0;
        const step = Math.ceil(target / 50);
        const timer = setInterval(() => {
            count = Math.min(count + step, target);
            el.textContent = count.toLocaleString();
            if (count >= target) clearInterval(timer);
        }, 20);
    });
});

// CSS animation for toast
const style = document.createElement('style');
style.textContent = `@keyframes slideIn { from{transform:translateX(100%);opacity:0} to{transform:translateX(0);opacity:1} }`;
document.head.appendChild(style);
