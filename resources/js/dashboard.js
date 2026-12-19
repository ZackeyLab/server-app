export default () => ({
    servers: [],
    timer: null,
    updating: false,

    init() {
        this.refresh();
        this.timer = setInterval(() => this.refresh(), 1000);
    },

    destroy() {
        clearInterval(this.timer);
    },

    async refresh() {
        if (this.updating) return;
        this.updating = true;

        try {
            const response = await fetch('?partial=1', {
                cache: 'no-store',
                headers: { Accept: 'application/json' },
            });

            if (!response.ok || response.redirected) return;

            const servers = await response.json();

            this.servers = servers.map(server => {
                const history = this.servers.find(
                    item => item.id === server.id
                )?.history ?? [];

                const status = server.status;

                if (!status) {
                    return { ...server, history: [] };
                }

                history.push({
                    cpu: status.cpu.usage,
                    memory: status.memory.total > 0
                        ? status.memory.used / status.memory.total * 100
                        : 0,
                    read: status.storage.read_rate,
                    write: status.storage.write_rate,
                    download: status.network.rx_rate,
                    upload: status.network.tx_rate,
                });

                return {
                    ...server,
                    history: history.slice(-60),
                };
            });
        } catch (error) {
            console.error(error);
        } finally {
            this.updating = false;
        }
    },
});
