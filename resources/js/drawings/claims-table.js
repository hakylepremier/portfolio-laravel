// A table of claims that can be filtered and sorted. Amounts are whole pesewas,
// so adding them up never gives a rounding error.
export default (claims) => ({
    plan: 'All',
    column: 'date',
    ascending: true,

    get rows() {
        const direction = this.ascending ? 1 : -1;

        return claims
            .filter((claim) => this.plan === 'All' || claim.plan === this.plan)
            .sort((a, b) => (a[this.column] < b[this.column] ? -direction : a[this.column] > b[this.column] ? direction : 0));
    },

    get total() {
        return this.money(this.rows.reduce((sum, claim) => sum + claim.amount, 0));
    },

    sortBy(column) {
        this.ascending = this.column === column ? !this.ascending : true;
        this.column = column;
    },

    sorted(column) {
        return this.column !== column ? 'none' : this.ascending ? 'ascending' : 'descending';
    },

    money(pesewas) {
        return (pesewas / 100).toLocaleString('en-GB', { minimumFractionDigits: 2 });
    },
});
