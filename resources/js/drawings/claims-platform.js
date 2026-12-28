import { prefersReducedMotion } from './motion';

const STEPS = 4;

// A small dashboard and a scripted export. No file is made.
export default (months, premium) => ({
    month: 9,
    format: 'Parquet',
    step: 0,
    timer: null,

    destroy() {
        clearTimeout(this.timer);
    },

    get monthName() {
        return months[this.month].name;
    },

    get rate() {
        return `${months[this.month].rate.toFixed(1)}%`;
    },

    // The rate is claims paid divided by premium, so the figures always agree.
    get paid() {
        return ((months[this.month].rate / 100) * premium).toLocaleString('en-GB', { minimumFractionDigits: 2 });
    },

    get finished() {
        return this.step === STEPS;
    },

    pickFormat(format) {
        clearTimeout(this.timer);
        this.format = format;
        this.step = 0;
    },

    runExport() {
        clearTimeout(this.timer);

        if (prefersReducedMotion()) {
            this.step = STEPS;
            return;
        }

        this.step = 0;

        const next = () => {
            this.timer = setTimeout(() => {
                this.step++;

                if (!this.finished) {
                    next();
                }
            }, 700);
        };

        next();
    },
});
