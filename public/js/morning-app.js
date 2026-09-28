/**
 * Morning-IT Frontend Interactive Application Engine
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Copy to Clipboard utility
    window.copyToClipboard = function(text, buttonElement) {
        navigator.clipboard.writeText(text).then(() => {
            const originalText = buttonElement.innerHTML;
            buttonElement.innerHTML = '✓ Copied!';
            buttonElement.classList.add('bg-emerald-500', 'text-white');
            setTimeout(() => {
                buttonElement.innerHTML = originalText;
                buttonElement.classList.remove('bg-emerald-500', 'text-white');
            }, 2000);
        });
    };
});

// Alpine Component: Countdown Clock
window.countdownComponent = function(targetDateString) {
    return {
        targetDate: new Date(targetDateString).getTime(),
        days: '00',
        hours: '00',
        minutes: '00',
        seconds: '00',
        isExpired: false,
        timer: null,

        init() {
            this.update();
            this.timer = setInterval(() => this.update(), 1000);
        },

        update() {
            const now = new Date().getTime();
            const difference = this.targetDate - now;

            if (difference <= 0) {
                this.isExpired = true;
                this.days = '00';
                this.hours = '00';
                this.minutes = '00';
                this.seconds = '00';
                if (this.timer) clearInterval(this.timer);
                return;
            }

            const d = Math.floor(difference / (1000 * 60 * 60 * 24));
            const h = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const m = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
            const s = Math.floor((difference % (1000 * 60)) / 1000);

            this.days = d < 10 ? '0' + d : '' + d;
            this.hours = h < 10 ? '0' + h : '' + h;
            this.minutes = m < 10 ? '0' + m : '' + m;
            this.seconds = s < 10 ? '0' + s : '' + s;
        }
    };
};

// Alpine Component: Blog Reader Timer with Active Tab Detection
window.blogTimerComponent = function(totalSeconds, jobId) {
    return {
        total: totalSeconds,
        remaining: totalSeconds,
        isCompleted: false,
        isActiveTab: true,
        verificationCode: '',
        progressPercent: 0,
        intervalId: null,

        init() {
            this.updateProgress();

            // Listen for visibility change (pause timer if tab is hidden)
            document.addEventListener('visibilitychange', () => {
                this.isActiveTab = !document.hidden;
            });

            this.intervalId = setInterval(() => {
                if (this.isActiveTab && this.remaining > 0) {
                    this.remaining--;
                    this.updateProgress();

                    if (this.remaining <= 0) {
                        this.finishTimer();
                    }
                }
            }, 1000);
        },

        updateProgress() {
            this.progressPercent = Math.round(((this.total - this.remaining) / this.total) * 100);
        },

        finishTimer() {
            this.isCompleted = true;
            clearInterval(this.intervalId);
            // Generate deterministic client-side completion code
            this.verificationCode = 'MIT-TASK-' + jobId + '-' + Math.random().toString(36).substring(2, 8).toUpperCase();
        }
    };
};

/* ==========================================================================
   ✨ LIVE INTERACTIVE & SMOOTH SCROLL ANIMATION ENGINE
   ========================================================================== */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Top Scroll Progress Glow Bar
    const progressBar = document.getElementById('scroll-progress');

    const updateScrollMetrics = () => {
        const scrollTop = window.scrollY || document.documentElement.scrollTop;
        const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        
        if (progressBar && scrollHeight > 0) {
            const scrollPercentage = (scrollTop / scrollHeight) * 100;
            progressBar.style.width = scrollPercentage + '%';
        }
    };

    window.addEventListener('scroll', updateScrollMetrics, { passive: true });
    updateScrollMetrics();

    // 3. Ultra-Smooth Intersection Observer Scroll-Reveal
    const revealElements = document.querySelectorAll('.reveal, section > div, .interactive-card, .shimmer-card');
    
    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    // Once revealed, unobserve to keep high performance
                    observer.unobserve(entry.target);
                }
            });
        }, {
            root: null,
            threshold: 0.08,
            rootMargin: '0px 0px -40px 0px'
        });

        revealElements.forEach((el, index) => {
            if (!el.classList.contains('reveal')) {
                el.classList.add('reveal');
            }
            revealObserver.observe(el);
        });
    } else {
        // Fallback for older browsers
        revealElements.forEach(el => el.classList.add('revealed'));
    }

    // 4. Subtle Interactive Card Magnetic Lift Effect
    document.querySelectorAll('.interactive-card').forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.transform = 'translateY(-6px) scale(1.01)';
        });
        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
        });
    });
});
