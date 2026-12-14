export default function heroSlider({ count = 1, duration = 6000 } = {}) {
    return {
        active: 0,
        count,
        duration,
        paused: false,
        reducedMotion: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
        timer: null,

        init() {
            if (this.reducedMotion || this.count <= 1) {
                return;
            }

            this.startTimer();

            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    this.pause();
                } else {
                    this.resume();
                }
            });
        },

        startTimer() {
            this.clearTimer();
            if (this.reducedMotion || this.count <= 1 || this.paused) {
                return;
            }
            this.timer = setInterval(() => {
                this.next();
            }, this.duration);
        },

        clearTimer() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
        },

        next() {
            this.active = (this.active + 1) % this.count;
        },

        goTo(index) {
            if (index < 0 || index >= this.count) {
                return;
            }
            this.active = index;
            if (!this.paused && !this.reducedMotion) {
                this.startTimer();
            }
        },

        pause() {
            this.paused = true;
            this.clearTimer();
        },

        resume() {
            this.paused = false;
            this.startTimer();
        },
    };
}
