const PLAN_CHANGE = 181; // 1 July, counting from 0 on 1 January

// Drag a claim through the year and see which plan each method gives it.
export default () => ({
    day: 72,

    get early() {
        return this.day < PLAN_CHANGE;
    },

    get date() {
        return new Date(Date.UTC(2025, 0, 1 + this.day)).toLocaleDateString('en-GB', {
            day: 'numeric',
            month: 'short',
            timeZone: 'UTC',
        }).replace('Sept', 'Sep');
    },
});
