/* ===== Little Lemon – main.js ===== */

/* ============================================================
   1. Navigation – Hamburger menu (DOM manipulation + events)
   ============================================================ */
document.addEventListener('DOMContentLoaded', function () {

    // Hamburger toggle
    const hamburger = document.querySelector('.hamburger');
    const navMenu   = document.querySelector('nav ul');

    if (hamburger && navMenu) {
        hamburger.addEventListener('click', function () {
            navMenu.classList.toggle('open');
        });
    }

    // Active nav link
    const currentPage = window.location.pathname.split('/').pop();
    document.querySelectorAll('nav ul li a').forEach(link => {
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
        }
    });

    /* ============================================================
       2. Alert banner – dismiss (add/remove elements)
       ============================================================ */
    const alertClose = document.querySelector('.alert-close');
    if (alertClose) {
        alertClose.addEventListener('click', function () {
            const alert = document.querySelector('.alert');
            if (alert) {
                alert.style.transition = 'opacity 0.3s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            }
        });
    }

    /* ============================================================
       3. Menu – Filter buttons (DOM + events)
       ============================================================ */
    const filterBtns = document.querySelectorAll('.filter-btn');
    const menuCards  = document.querySelectorAll('.menu-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            // Update active button
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;

            menuCards.forEach(card => {
                const category = card.dataset.category;
                if (filter === 'all' || category === filter) {
                    card.style.display = 'block';
                    card.style.animation = 'fadeIn 0.3s ease';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    /* ============================================================
       4. Menu – Live search via AJAX (fetch)
       ============================================================ */
    const searchInput = document.getElementById('menu-search');
    if (searchInput) {
        let debounceTimer;
        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            const query = this.value.trim();
            debounceTimer = setTimeout(() => {
                searchMenu(query);
            }, 300);
        });
    }

    /* ============================================================
       5. Auth tabs – Login / Register
       ============================================================ */
    const tabBtns   = document.querySelectorAll('.tab-btn');
    const tabPanels = document.querySelectorAll('.tab-panel');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            tabBtns.forEach(b => b.classList.remove('active'));
            tabPanels.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            document.getElementById(this.dataset.tab).classList.add('active');
        });
    });

    /* ============================================================
       6. Login form validation (client-side)
       ============================================================ */
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (validateLoginForm()) {
                this.submit();
            }
        });
    }

    /* ============================================================
       7. Register form validation + AJAX email check
       ============================================================ */
    const registerForm = document.getElementById('register-form');
    if (registerForm) {
        // Live email availability check via AJAX
        const emailInput = document.getElementById('reg-email');
        if (emailInput) {
            let emailTimer;
            emailInput.addEventListener('input', function () {
                clearTimeout(emailTimer);
                const email = this.value.trim();
                if (isValidEmail(email)) {
                    emailTimer = setTimeout(() => checkEmailAvailability(email), 500);
                }
            });
        }

        registerForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (validateRegisterForm()) {
                this.submit();
            }
        });
    }

    /* ============================================================
       8. Reservation form validation
       ============================================================ */
    const reservationForm = document.getElementById('reservation-form');
    if (reservationForm) {
        reservationForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (validateReservationForm()) {
                submitReservation(this);
            }
        });

        // Set min date to today
        const dateInput = document.getElementById('res-date');
        if (dateInput) {
            const today = new Date().toISOString().split('T')[0];
            dateInput.min = today;
        }
    }

    /* ============================================================
       9. Dynamic content modification – greeting
       ============================================================ */
    const greetingEl = document.getElementById('time-greeting');
    if (greetingEl) {
        const hour = new Date().getHours();
        let greeting = 'Bienvenue';
        if (hour < 12) greeting = 'Bonjour';
        else if (hour < 18) greeting = 'Bon après-midi';
        else greeting = 'Bonsoir';
        greetingEl.textContent = greeting;
    }

});

/* ============================================================
   AJAX – Search menu items
   ============================================================ */
function searchMenu(query) {
    const resultsContainer = document.getElementById('search-results');
    if (!resultsContainer) return;

    if (query === '') {
        resultsContainer.innerHTML = '';
        document.querySelectorAll('.menu-card').forEach(c => c.style.display = 'block');
        return;
    }

    // Show loader
    resultsContainer.innerHTML = '<em style="color:#aaa">Recherche en cours…</em>';

    fetch('../back/search_menu.php?q=' + encodeURIComponent(query))
        .then(res => res.json())
        .then(data => {
            resultsContainer.innerHTML = '';
            if (data.length === 0) {
                resultsContainer.innerHTML = '<p style="color:#aaa">Aucun résultat trouvé.</p>';
            } else {
                data.forEach(item => {
                    const div = document.createElement('div');
                    div.className = 'ajax-result-item';
                    div.innerHTML = `<strong>${escapeHtml(item.nom)}</strong> — <span style="color:#495E57">${escapeHtml(item.prix)} TND</span>`;
                    resultsContainer.appendChild(div);
                });
            }
        })
        .catch(() => {
            resultsContainer.innerHTML = '<p style="color:#e74c3c">Erreur de connexion.</p>';
        });
}

/* ============================================================
   AJAX – Check email availability during registration
   ============================================================ */
function checkEmailAvailability(email) {
    const statusEl = document.getElementById('email-availability');
    if (!statusEl) return;

    statusEl.textContent = 'Vérification…';
    statusEl.className = 'email-status checking';

    fetch('../back/check_email.php?email=' + encodeURIComponent(email))
        .then(res => res.json())
        .then(data => {
            if (data.available) {
                statusEl.textContent = '✓ Email disponible';
                statusEl.className = 'email-status available';
            } else {
                statusEl.textContent = '✗ Email déjà utilisé';
                statusEl.className = 'email-status taken';
            }
        })
        .catch(() => {
            statusEl.textContent = '';
            statusEl.className = '';
        });
}

/* ============================================================
   AJAX – Submit reservation without full reload
   ============================================================ */
function submitReservation(form) {
    const formData = new FormData(form);

    fetch('../back/save_reservation.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        const banner = document.getElementById('reservation-success');
        if (data.success && banner) {
            banner.textContent = '🎉 Réservation confirmée ! Merci ' + (formData.get('nom') || '') + '.';
            banner.classList.add('show');
            form.reset();
            window.scrollTo({ top: banner.offsetTop - 20, behavior: 'smooth' });
        }
    })
    .catch(() => {
        alert('Erreur lors de la réservation. Veuillez réessayer.');
    });
}

/* ============================================================
   Form validation helpers
   ============================================================ */
function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function isStrongPassword(pwd) {
    return pwd.length >= 6;
}

function showError(fieldId, msgId, message) {
    const field = document.getElementById(fieldId);
    const msg   = document.getElementById(msgId);
    if (field) field.classList.add('error');
    if (msg)   { msg.textContent = message; msg.classList.add('show'); }
    return false;
}

function clearError(fieldId, msgId) {
    const field = document.getElementById(fieldId);
    const msg   = document.getElementById(msgId);
    if (field) { field.classList.remove('error'); field.classList.add('valid'); }
    if (msg)   msg.classList.remove('show');
}

/* ---- Login validation ---- */
function validateLoginForm() {
    let valid = true;

    const email = document.getElementById('login-email').value.trim();
    const pwd   = document.getElementById('login-password').value;

    if (!email) {
        showError('login-email', 'login-email-err', 'Email requis.');
        valid = false;
    } else if (!isValidEmail(email)) {
        showError('login-email', 'login-email-err', 'Format email invalide.');
        valid = false;
    } else {
        clearError('login-email', 'login-email-err');
    }

    if (!pwd) {
        showError('login-password', 'login-pwd-err', 'Mot de passe requis.');
        valid = false;
    } else {
        clearError('login-password', 'login-pwd-err');
    }

    return valid;
}

/* ---- Register validation ---- */
function validateRegisterForm() {
    let valid = true;

    const nom    = document.getElementById('reg-nom').value.trim();
    const email  = document.getElementById('reg-email').value.trim();
    const pwd    = document.getElementById('reg-password').value;
    const pwd2   = document.getElementById('reg-password2').value;

    if (!nom) {
        showError('reg-nom', 'reg-nom-err', 'Nom requis.');
        valid = false;
    } else {
        clearError('reg-nom', 'reg-nom-err');
    }

    if (!email) {
        showError('reg-email', 'reg-email-err', 'Email requis.');
        valid = false;
    } else if (!isValidEmail(email)) {
        showError('reg-email', 'reg-email-err', 'Format email invalide.');
        valid = false;
    } else {
        clearError('reg-email', 'reg-email-err');
    }

    if (!pwd) {
        showError('reg-password', 'reg-pwd-err', 'Mot de passe requis.');
        valid = false;
    } else if (!isStrongPassword(pwd)) {
        showError('reg-password', 'reg-pwd-err', 'Minimum 6 caractères.');
        valid = false;
    } else {
        clearError('reg-password', 'reg-pwd-err');
    }

    if (pwd !== pwd2) {
        showError('reg-password2', 'reg-pwd2-err', 'Les mots de passe ne correspondent pas.');
        valid = false;
    } else if (pwd2) {
        clearError('reg-password2', 'reg-pwd2-err');
    }

    return valid;
}

/* ---- Reservation validation ---- */
function validateReservationForm() {
    let valid = true;

    const fields = [
        { id: 'res-nom',    errId: 'res-nom-err',    msg: 'Nom requis.' },
        { id: 'res-email',  errId: 'res-email-err',  msg: 'Email requis.' },
        { id: 'res-date',   errId: 'res-date-err',   msg: 'Date requise.' },
        { id: 'res-time',   errId: 'res-time-err',   msg: 'Heure requise.' },
        { id: 'res-guests', errId: 'res-guests-err', msg: 'Nombre de personnes requis.' },
    ];

    fields.forEach(f => {
        const val = document.getElementById(f.id)?.value.trim();
        if (!val) {
            showError(f.id, f.errId, f.msg);
            valid = false;
        } else {
            clearError(f.id, f.errId);
        }
    });

    const email = document.getElementById('res-email')?.value.trim();
    if (email && !isValidEmail(email)) {
        showError('res-email', 'res-email-err', 'Format email invalide.');
        valid = false;
    }

    return valid;
}

/* ---- XSS protection helper ---- */
function escapeHtml(str) {
    const div = document.createElement('div');
    div.appendChild(document.createTextNode(str));
    return div.innerHTML;
}

/* ============================================================
   CSS animation (injected dynamically)
   ============================================================ */
const style = document.createElement('style');
style.textContent = `
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}
.ajax-result-item {
    padding: 10px 14px;
    background: #fff;
    border-radius: 8px;
    margin-bottom: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    animation: fadeIn 0.2s ease;
}
`;
document.head.appendChild(style);