export default (url, interval = 0) => ({
    data: null,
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

            this.data = await response.json();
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
