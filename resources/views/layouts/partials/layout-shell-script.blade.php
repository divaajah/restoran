<script>
    function layoutShell() {
        return {
            // Drawer di mobile
            sidebarOpen: false,
            // Mode ikon-saja di desktop (disimpan di localStorage)
            collapsed: localStorage.getItem('sidebarCollapsed') === '1',
            isDesktop: window.innerWidth >= 1024,

            init() {
                const sync = () => {
                    this.isDesktop = window.innerWidth >= 1024;
                    if (this.isDesktop) {
                        this.sidebarOpen = false;
                    } else {
                        // Di mobile sidebar selalu tampil penuh saat dibuka
                        this.collapsed = false;
                    }
                };
                sync();
                window.addEventListener('resize', sync);

                // Ctrl/Cmd + K untuk fokus ke pencarian menu
                window.addEventListener('keydown', (e) => {
                    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                        e.preventDefault();
                        document.querySelector('header input[type="text"]')?.focus();
                    }
                });
            },

            toggleSidebar() {
                if (this.isDesktop) {
                    this.collapsed = ! this.collapsed;
                    localStorage.setItem('sidebarCollapsed', this.collapsed ? '1' : '0');
                    return;
                }
                this.sidebarOpen = ! this.sidebarOpen;
            },
        };
    }

    function menuSearch(items) {
        return {
            items: items,
            query: '',
            open: false,
            active: 0,

            get results() {
                const q = this.query.trim().toLowerCase();
                if (! q) {
                    return [];
                }
                return this.items
                    .filter((item) => (item.label + ' ' + item.group).toLowerCase().includes(q))
                    .slice(0, 8);
            },

            move(step) {
                const total = this.results.length;
                if (! total) {
                    return;
                }
                this.active = (this.active + step + total) % total;
            },

            go() {
                const target = this.results[this.active];
                if (target) {
                    window.location = target.url;
                }
            },

            close() {
                this.open = false;
            },
        };
    }
</script>
