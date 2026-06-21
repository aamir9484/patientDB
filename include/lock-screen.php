<?php
// Lock Screen Component
// Usage: Include this file in your pages to add lock screen functionality
?>

<!-- Lock Screen Overlay -->
<div id="lockScreen" class="lock-screen-overlay">
    <div class="lock-screen-container">
        <!-- Lock Screen Header -->
        <div class="lock-screen-header">
            <div class="lock-screen-logo">
                <img src="images/logo2.png" alt="Logo" class="lock-logo">
            </div>
            <h2 class="lock-screen-title">Session Locked</h2>
            <p class="lock-screen-subtitle">Enter your password to continue</p>
        </div>

        <!-- Lock Screen Form -->
        <div class="lock-screen-form">
            <form id="lockScreenForm" class="lock-form">
                <div class="lock-input-group">
                    <div class="lock-input-wrapper">
                        <i class="fa fa-lock lock-input-icon"></i>
                        <input type="password" id="lockPassword" class="lock-input" placeholder="Enter password" autocomplete="current-password" required>
                        <button type="button" class="lock-toggle-password" id="togglePassword">
                            <i class="fa fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <button type="submit" class="lock-submit-btn">
                    <i class="fa fa-unlock"></i>
                    <span>Unlock</span>
                </button>
            </form>
        </div>

        <!-- Lock Screen Footer -->
        <div class="lock-screen-footer">
            <div class="lock-screen-info">
                <i class="fa fa-clock-o"></i>
                <span id="lockTime"></span>
            </div>
            <div class="lock-screen-date">
                <span id="lockDate"></span>
            </div>
        </div>

        <!-- Lock Screen Actions -->
        <div class="lock-screen-actions">
            <button type="button" class="lock-action-btn" id="refreshLock">
                <i class="fa fa-refresh"></i>
                <span>Refresh</span>
            </button>
            <button type="button" class="lock-action-btn lock-logout-btn" id="logoutLock">
                <i class="fa fa-sign-out"></i>
                <span>Logout</span>
            </button>
        </div>
        
    </div>
</div>

<!-- Lock Screen Styles -->
<style>
/* Lock Screen Overlay */
.lock-screen-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #1e40af 100%);
    z-index: 999999;
    display: none;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.lock-screen-overlay.show {
    display: flex;
    opacity: 1;
}

.lock-screen-container {
    width: 100%;
    max-width: 320px;
    margin: auto;
    padding: 24px 20px;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 14px;
    box-shadow: 0 14px 28px rgba(0, 0, 0, 0.22);
    backdrop-filter: blur(8px);
    text-align: center;
    animation: lockSlideIn 0.35s ease-out;
}

@keyframes lockSlideIn {
    from {
        transform: translateY(-50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Lock Screen Header */
.lock-screen-header {
    margin-bottom: 18px;
}

.lock-screen-logo {
    margin-bottom: 20px;
}

.lock-logo {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    box-shadow: 0 6px 14px rgba(0, 0, 0, 0.18);
}

.lock-screen-title {
    font-size: 20px;
    font-weight: 600;
    color: #1e3a8a;
    margin: 0 0 4px 0;
}

.lock-screen-subtitle {
    font-size: 13px;
    color: #64748b;
    margin: 0;
}

/* Lock Screen Form */
.lock-screen-form {
    margin-bottom: 16px;
}

.lock-input-group {
    margin-bottom: 12px;
}

.lock-input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 0 12px;
    transition: all 0.2s ease;
}

.lock-input-wrapper:focus-within {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.lock-input-icon {
    color: #64748b;
    font-size: 16px;
    margin-right: 10px;
}

.lock-input {
    flex: 1;
    border: none;
    background: transparent;
    padding: 12px 0;
    font-size: 14px;
    color: #1e293b;
    outline: none;
}

.lock-input::placeholder {
    color: #94a3b8;
}

.lock-toggle-password {
    background: none;
    border: none;
    color: #64748b;
    cursor: pointer;
    padding: 6px;
    border-radius: 6px;
    transition: all 0.2s ease;
}

.lock-toggle-password:hover {
    background: #e2e8f0;
    color: #3b82f6;
}

.lock-submit-btn {
    width: 100%;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
    border: none;
    padding: 10px 16px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: all 0.2s ease;
    box-shadow: 0 3px 10px rgba(59, 130, 246, 0.25);
}

.lock-submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4);
}

.lock-submit-btn:active {
    transform: translateY(0);
}

/* Lock Screen Footer */
.lock-screen-footer {
    margin-bottom: 10px;
    padding-top: 10px;
    border-top: 1px solid #e2e8f0;
}

.lock-screen-info {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-bottom: 8px;
    color: #0ea5e9;
    font-size: 14px;
    font-weight: 700;
}
.lock-screen-info i { color: #22d3ee; }
#lockTime { color: #38bdf8; font-weight: 700; letter-spacing: 0.3px; }

.lock-screen-date {
    color: #22c55e;
    font-size: 12px;
    font-weight: 600;
}

/* Lock Screen Actions */
.lock-screen-actions {
    display: flex;
    gap: 10px;
    justify-content: center;
}

.lock-action-btn {
    background: #f8fafc;
    color: #0f172a;
    border: none;
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 12px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
    box-shadow: 0 2px 8px rgba(2,6,23,.08);
}

.lock-action-btn:hover {
    background: #e2e8f0;
    color: #111827;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(2,6,23,.12);
}

.lock-action-btn i { font-size: 14px; }
.lock-action-btn#refreshLock { background: linear-gradient(135deg,#22c55e,#16a34a); color:#fff; }
.lock-action-btn#refreshLock:hover { filter: brightness(1.05); }
.lock-action-btn.lock-logout-btn { background: linear-gradient(135deg,#ef4444,#dc2626); color:#fff; }
.lock-action-btn.lock-logout-btn:hover { filter: brightness(1.05); }

/* Dark Theme Support */
html[data-theme="dark"] .lock-screen-container {
    background: rgba(15, 23, 42, 0.95);
    color: #e2e8f0;
}

html[data-theme="dark"] .lock-screen-title {
    color: #f59e0b;
}

html[data-theme="dark"] .lock-screen-subtitle {
    color: #94a3b8;
}

html[data-theme="dark"] .lock-input-wrapper {
    background: #1e293b;
    border-color: #334155;
}

html[data-theme="dark"] .lock-input {
    color: #e2e8f0;
}

html[data-theme="dark"] .lock-input::placeholder {
    color: #64748b;
}

html[data-theme="dark"] .lock-screen-footer {
    border-color: #334155;
}

html[data-theme="dark"] .lock-action-btn {
    background: #1f2937;
    color: #e5e7eb;
}

html[data-theme="dark"] .lock-action-btn:hover {
    background: #374151;
    color: #fefefe;
}

/* Logout confirm styles */
.lock-confirm-overlay{ position:fixed; top:0; left:0; right:0; bottom:0; background: transparent; z-index: 1000005; pointer-events:none; }
.lock-confirm-dialog{ position:fixed; top:16px; right:16px; width:100%; max-width:280px; background:#ffffff; border-radius:12px; padding:12px; text-align:center; box-shadow:0 10px 20px rgba(0,0,0,.18); pointer-events:auto; }
.lock-confirm-icon{ width:40px; height:40px; border-radius:50%; margin:0 auto 8px; display:flex; align-items:center; justify-content:center; color:#fff; background: linear-gradient(135deg,#ef4444,#dc2626); box-shadow:0 4px 10px rgba(239,68,68,.3); }
.lock-confirm-icon i{ font-size:16px; }
.lock-confirm-title{ margin:4px 0 2px; font-size:16px; font-weight:700; color:#0f172a; }
.lock-confirm-subtitle{ margin:0 0 8px; font-size:12px; color:#475569; }
.lock-confirm-actions{ display:flex; gap:8px; justify-content:center; }
.lock-confirm-btn{ border:none; border-radius:8px; padding:8px 12px; font-size:12px; cursor:pointer; transition: all .2s ease; }
.lock-confirm-btn.lock-cancel{ background:#f1f5f9; color:#0f172a; }
.lock-confirm-btn.lock-cancel:hover{ background:#e2e8f0; }
.lock-confirm-btn.lock-confirm{ background: linear-gradient(135deg,#ef4444,#dc2626); color:#fff; box-shadow:0 3px 10px rgba(239,68,68,.25); }
.lock-confirm-btn.lock-confirm:hover{ filter: brightness(1.05); }

html[data-theme="dark"] .lock-confirm-dialog{ background:#111827; color:#e5e7eb; }
html[data-theme="dark"] .lock-confirm-subtitle{ color:#cbd5e1; }
html[data-theme="dark"] .lock-confirm-btn.lock-cancel{ background:#1f2937; color:#e5e7eb; }
html[data-theme="dark"] .lock-confirm-btn.lock-cancel:hover{ background:#374151; }

/* Responsive Design */
@media (max-width: 480px) {
    .lock-screen-container {
        margin: 16px;
        padding: 18px 16px;
    }
    .lock-screen-title { font-size: 18px; }
    .lock-logo { width: 52px; height: 52px; }
}
</style>

<!-- Lock Screen JavaScript -->
<script>
class LockScreen {
    constructor() {
        this.isLocked = false;
        this.lockTimeout = null;
        this.sessionTimeout = 15 * 60 * 1000; // 15 minutes
        this.warningTime = 5 * 60 * 1000; // 5 minutes warning
        
        this.init();
    }

    init() {
        this.bindEvents();
        this.updateDateTime();
        setInterval(() => this.updateDateTime(), 1000);

        // Always clear stale persisted lock state on load
        try { localStorage.setItem('appLocked', 'false'); } catch (_) {}
    }

    bindEvents() {
        // Form submission
        document.getElementById('lockScreenForm').addEventListener('submit', (e) => {
            e.preventDefault();
            this.unlock();
        });

        // Password toggle
        document.getElementById('togglePassword').addEventListener('click', () => {
            this.togglePasswordVisibility();
        });

        // Action buttons
        document.getElementById('refreshLock').addEventListener('click', () => {
            this.refreshSession();
        });

        document.getElementById('logoutLock').addEventListener('click', () => {
            this.logout();
        });

        // Confirm modal actions (bind directly to buttons)
        const overlay = document.getElementById('lockLogoutConfirm');
        const cancelBtn = document.getElementById('cancelLogout');
        const confirmBtn = document.getElementById('confirmLogout');
        if (cancelBtn) {
            cancelBtn.addEventListener('click', () => {
                if (overlay) overlay.style.display = 'none';
            });
        }
        if (confirmBtn) {
            confirmBtn.addEventListener('click', (e) => {
                e.preventDefault();
                try { localStorage.setItem('appLocked', 'false'); } catch (_) {}
                this.isLocked = false;
                window.location.assign('logout.php');
            });
        }
        if (overlay) {
            overlay.addEventListener('click', (e) => {
                // Click outside dialog closes
                const dialog = overlay.querySelector('.lock-confirm-dialog');
                if (dialog && !dialog.contains(e.target)) {
                    overlay.style.display = 'none';
                }
            });
        }

        // Keyboard shortcuts
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.isLocked) {
                this.showLockScreen();
            }
        });

        // Activity detection
        ['mousedown', 'mousemove', 'keypress', 'scroll', 'touchstart'].forEach(event => {
            document.addEventListener(event, () => {
                this.resetSessionTimer();
            });
        });
    }

    lock() {
        this.isLocked = true;
        this.showLockScreen();
        this.clearSessionTimer();
        localStorage.setItem('appLocked', 'true');
    }

    async unlock() {
        const password = document.getElementById('lockPassword').value;
        try {
            const res = await fetch('include/verify-password.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'password=' + encodeURIComponent(password)
            });
            const data = await res.json();
            if (data && data.status === 'ok') {
                this.isLocked = false;
                this.hideLockScreen();
                this.startSessionTimer();
                this.showNotification('Session unlocked successfully', 'success');
            } else {
                this.showNotification('Invalid password', 'error');
                document.getElementById('lockPassword').value = '';
                document.getElementById('lockPassword').focus();
            }
        } catch (e) {
            this.showNotification('Network error', 'error');
        }
    }

    showLockScreen() {
        const lockScreen = document.getElementById('lockScreen');
        lockScreen.classList.add('show');
        document.getElementById('lockPassword').focus();
        document.body.style.overflow = 'hidden';
    }

    hideLockScreen() {
        const lockScreen = document.getElementById('lockScreen');
        lockScreen.classList.remove('show');
        document.body.style.overflow = '';
        document.getElementById('lockPassword').value = '';
        localStorage.setItem('appLocked', 'false');
    }

    togglePasswordVisibility() {
        const passwordInput = document.getElementById('lockPassword');
        const toggleBtn = document.getElementById('togglePassword');
        const icon = toggleBtn.querySelector('i');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.className = 'fa fa-eye-slash';
        } else {
            passwordInput.type = 'password';
            icon.className = 'fa fa-eye';
        }
    }

    refreshSession() {
        this.showNotification('Session refreshed', 'success');
    }

    logout() {
        const overlay = document.getElementById('lockLogoutConfirm');
        if (overlay) { overlay.style.display = 'flex'; }
    }

    startSessionTimer() {
        this.clearSessionTimer();
        // Auto-lock is disabled, so no timeout is scheduled.
    }

    clearSessionTimer() {
        if (this.lockTimeout) {
            clearTimeout(this.lockTimeout);
            this.lockTimeout = null;
        }
    }

    resetSessionTimer() {
        if (!this.isLocked) {
            this.startSessionTimer();
        }
    }

    updateDateTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString();
        const dateString = now.toLocaleDateString();
        
        document.getElementById('lockTime').textContent = timeString;
        document.getElementById('lockDate').textContent = dateString;
    }

    showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `lock-notification lock-notification-${type}`;
        notification.textContent = message;
        
        // Style the notification
        Object.assign(notification.style, {
            position: 'fixed',
            top: '20px',
            right: '20px',
            padding: '12px 20px',
            borderRadius: '8px',
            color: 'white',
            fontWeight: '500',
            zIndex: '1000000',
            transform: 'translateX(100%)',
            transition: 'transform 0.3s ease',
            backgroundColor: type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6'
        });

        document.body.appendChild(notification);

        // Animate in
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 100);

        // Remove after 3 seconds
        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 3000);
    }

    // Public methods for external control
    setSessionTimeout(minutes) {
        this.sessionTimeout = minutes * 60 * 1000;
        this.startSessionTimer();
    }

    forceLock() {
        this.lock();
    }

    forceUnlock() {
        this.unlock();
    }
}

// Initialize lock screen when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.lockScreen = new LockScreen();
});

// Global functions for easy access
function lockApp() {
    if (window.lockScreen) {
        window.lockScreen.forceLock();
    }
}

function unlockApp() {
    if (window.lockScreen) {
        window.lockScreen.forceUnlock();
    }
}

function setLockTimeout(minutes) {
    if (window.lockScreen) {
        window.lockScreen.setSessionTimeout(minutes);
    }
}
</script>

<!-- Logout Confirm Portal (outside lock overlay) -->
<div id="lockLogoutConfirm" class="lock-confirm-overlay" style="display:none;">
    <div class="lock-confirm-dialog">
        <div class="lock-confirm-icon"><i class="fa fa-sign-out"></i></div>
        <h3 class="lock-confirm-title">Confirm Logout</h3>
        <p class="lock-confirm-subtitle">Are you sure you want to logout?</p>
        <div class="lock-confirm-actions">
            <button type="button" class="lock-confirm-btn lock-cancel" id="cancelLogout">Cancel</button>
            <button type="button" class="lock-confirm-btn lock-confirm" id="confirmLogout">Logout</button>
        </div>
    </div>
    
</div>
