export default (url, interval = 0, limit = 0) => ({
    data: null,
    records: [],
    loading: true,
    error: false,
    timer: null,
    stopped: false,

    init() {
        this.fetchData();
    },

    async fetchData() {
        try {
            const response = await fetch(url, {
                headers: {
                    Accept: 'application/json',
                },
            });

            if (!response.ok) {
                throw new Error('Request failed');
            }

            this.data = await response.json();
            this.error = false;

            if (limit > 0) {
                this.records.push(this.data);

                if (this.records.length > limit) {
                    this.records.shift();
                }
            }

        } catch {
            this.error = true;

        } finally {
            this.loading = false;

            if (interval > 0 && !this.stopped) {
                this.timer = setTimeout(
                    () => this.fetchData(),
                    interval
                );
            }
        }
    },

    destroy() {
        this.stopped = true;
        clearTimeout(this.timer);
    },
});