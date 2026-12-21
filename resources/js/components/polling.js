export default (url, interval = 0, limit = 0) => ({
    data: null,
    records: [],
    loading: false,
    error: false,
    timer: null,

    init() {
        this.refresh();

        if (interval > 0) {
            this.timer = setInterval(() => {
                this.refresh();
            }, interval);
        }
    },

    async refresh() {
        if (this.loading) return;

        this.loading = true;
        this.error = false;

        try {
            const response = await fetch(url, {
                headers: {
                    Accept: 'application/json',
                },
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const result = await response.json();

            this.data = result;

            if (limit > 0) {
                this.records.push(result);

                if (this.records.length > limit) {
                    this.records.shift();
                }
            }
        } catch (error) {
            this.error = true;
            this.data = null;
        } finally {
            this.loading = false;
        }
    },

    destroy() {
        clearInterval(this.timer);
    },
});
