import Alpine from 'alpinejs';

// Daftarkan Alpine ke global window agar mudah diakses bila diperlukan
window.Alpine = Alpine;

// Komponen notifikasi flash dengan dukungan tutup manual & auto-dismiss
Alpine.data('uiaFlash', (autoDismiss = true, timeout = 5000) => ({
    show: true,
    timer: null,
    init() {
        if (autoDismiss && timeout > 0) {
            this.timer = window.setTimeout(() => {
                this.show = false;
            }, timeout);
        }
    },
    close() {
        this.show = false;
        if (this.timer) {
            window.clearTimeout(this.timer);
            this.timer = null;
        }
    },
}));

// Komponen modal konfirmasi hapus global (dipicu melalui event 'open-modal-hapus')
Alpine.data('uiaModalHapus', (defaults = {}) => ({
    open: false,
    action: defaults.action || '',
    title: defaults.title || 'Konfirmasi Hapus Data',
    message: defaults.message || 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
    itemName: defaults.itemName || '',
    buttonText: defaults.buttonText || 'Ya, Hapus',
    showModal(detail = {}) {
        this.action = detail.action || this.action;
        this.title = detail.title || defaults.title || 'Konfirmasi Hapus Data';
        this.message = detail.message || defaults.message || 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.';
        this.itemName = detail.itemName || '';
        this.buttonText = detail.buttonText || defaults.buttonText || 'Ya, Hapus';
        this.open = true;
    },
    close() {
        this.open = false;
    },
}));

// Komponen pratinjau gambar instan (maks. 2 MB: JPG/PNG/WEBP)
Alpine.data('uiaImagePreview', ({ initialUrl = '', maxMb = 2 } = {}) => ({
    initialUrl,
    previewUrl: initialUrl,
    objectUrl: null,
    fileName: '',
    error: '',
    maxMb,
    allowedTypes: ['image/jpeg', 'image/png', 'image/webp'],
    onFileChange(event) {
        this.error = '';
        const file = event.target.files && event.target.files[0];
        if (!file) {
            this.resetSelection(false);
            return;
        }

        if (!this.allowedTypes.includes(file.type)) {
            this.error = 'Format berkas tidak didukung. Gunakan gambar JPG, PNG, atau WEBP.';
            event.target.value = '';
            this.resetSelection(false);
            return;
        }

        if (file.size > this.maxMb * 1024 * 1024) {
            this.error = `Ukuran berkas melebihi batas maksimal ${this.maxMb} MB.`;
            event.target.value = '';
            this.resetSelection(false);
            return;
        }

        if (this.objectUrl) {
            URL.revokeObjectURL(this.objectUrl);
        }

        this.objectUrl = URL.createObjectURL(file);
        this.previewUrl = this.objectUrl;
        this.fileName = file.name;
    },
    resetSelection(clearInput = true) {
        if (this.objectUrl) {
            URL.revokeObjectURL(this.objectUrl);
            this.objectUrl = null;
        }
        this.previewUrl = this.initialUrl;
        this.fileName = '';
        if (clearInput && this.$refs.input) {
            this.$refs.input.value = '';
            this.error = '';
        }
    },
    destroy() {
        if (this.objectUrl) {
            URL.revokeObjectURL(this.objectUrl);
        }
    },
}));

// Komponen sakelar toggle aktif/nonaktif
Alpine.data('uiaToggle', ({ checked = false, autoSubmit = false } = {}) => ({
    checked: Boolean(checked),
    autoSubmit: Boolean(autoSubmit),
    toggle() {
        this.checked = !this.checked;
        this.$dispatch('uia-toggle-changed', { checked: this.checked });
        if (this.autoSubmit) {
            this.$nextTick(() => {
                const form = this.$el.closest('form');
                if (form) {
                    form.submit();
                }
            });
        }
    },
}));

// Komponen hero slider otomatis (berhenti saat hover)
Alpine.data('uiaHeroSlider', (total = 1, intervalMs = 6000) => ({
    active: 0,
    total: Number(total) || 1,
    intervalMs: Number(intervalMs) || 6000,
    timer: null,
    paused: false,
    init() {
        if (this.total > 1) {
            this.start();
        }
    },
    start() {
        this.stop();
        this.timer = window.setInterval(() => {
            if (!this.paused) {
                this.next();
            }
        }, this.intervalMs);
    },
    stop() {
        if (this.timer) {
            window.clearInterval(this.timer);
            this.timer = null;
        }
    },
    next() {
        this.active = (this.active + 1) % this.total;
    },
    prev() {
        this.active = (this.active - 1 + this.total) % this.total;
    },
    goTo(index) {
        this.active = index;
    },
    destroy() {
        this.stop();
    },
}));

// Komponen kalender bulanan interaktif yang memuat data JSON dari /agenda/events
Alpine.data('uiaAgendaCalendar', ({
    eventsUrl = '/agenda/events',
    initialYear = 2026,
    initialMonth = 12,
    initialSelected = '2026-12-28',
    filters = {},
} = {}) => ({
    eventsUrl,
    year: Number(initialYear),
    month: Number(initialMonth), // 1 - 12
    selectedDate: initialSelected,
    todayDate: '2026-12-26',
    filters: {
        q: filters.q || '',
        jenis: filters.jenis || '',
        kategori: filters.kategori || '',
        status: filters.status || '',
    },
    events: [],
    loading: false,
    error: '',
    monthNames: [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ],
    shortMonths: [
        'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ],
    init() {
        const now = new Date();
        const pad = (n) => String(n).padStart(2, '0');
        // Gunakan tanggal perangkat bila tahun sesuai rentang portal, jika tidak pertahankan default demo
        if (now.getFullYear() === 2026 && now.getMonth() === 11) {
            this.todayDate = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`;
        }
        this.fetchEvents();
    },
    get monthTitle() {
        return `${this.monthNames[this.month - 1]} ${this.year}`;
    },
    get selectedDateLabel() {
        if (!this.selectedDate) return 'Pilih Tanggal';
        const [y, m, d] = this.selectedDate.split('-').map(Number);
        return `${String(d).padStart(2, '0')} ${this.shortMonths[m - 1]} ${y}`;
    },
    get cells() {
        const firstDay = new Date(this.year, this.month - 1, 1);
        // Konversi Minggu=0..Sabtu=6 menjadi Senin=0..Minggu=6
        const startOffset = (firstDay.getDay() + 6) % 7;
        const daysInMonth = new Date(this.year, this.month, 0).getDate();
        const daysInPrev = new Date(this.year, this.month - 1, 0).getDate();
        const pad = (n) => String(n).padStart(2, '0');
        const list = [];

        for (let i = startOffset - 1; i >= 0; i--) {
            const d = daysInPrev - i;
            const prevDate = new Date(this.year, this.month - 2, d);
            const iso = `${prevDate.getFullYear()}-${pad(prevDate.getMonth() + 1)}-${pad(d)}`;
            list.push({ day: d, iso, inMonth: false });
        }

        for (let d = 1; d <= daysInMonth; d++) {
            const iso = `${this.year}-${pad(this.month)}-${pad(d)}`;
            list.push({ day: d, iso, inMonth: true });
        }

        const remainder = list.length % 7;
        const trailing = remainder === 0 ? 0 : 7 - remainder;
        for (let d = 1; d <= trailing; d++) {
            const nextDate = new Date(this.year, this.month, d);
            const iso = `${nextDate.getFullYear()}-${pad(nextDate.getMonth() + 1)}-${pad(d)}`;
            list.push({ day: d, iso, inMonth: false });
        }

        return list;
    },
    get selectedEvents() {
        return this.eventsFor(this.selectedDate);
    },
    eventsFor(iso) {
        return this.events.filter((e) => e.tanggal === iso);
    },
    dotColor(event) {
        const k = (event.kategori || event.jenis || '').toLowerCase();
        if (k.includes('seminar') || k.includes('jadwal')) return 'bg-accent';
        if (k.includes('kampus')) return 'bg-teal-badge';
        return 'bg-primary';
    },
    badgeClass(event) {
        const k = (event.kategori || '').toLowerCase();
        if (k.includes('seminar')) return 'bg-soft-gold text-on-soft-gold border-accent/40';
        if (k.includes('kampus')) return 'bg-teal-badge text-on-teal-badge border-teal-badge';
        return 'bg-soft-emerald text-on-soft-emerald border-primary/15';
    },
    async fetchEvents() {
        this.loading = true;
        this.error = '';
        try {
            const params = new URLSearchParams({
                year: String(this.year),
                month: String(this.month),
            });
            if (this.filters.q) params.set('q', this.filters.q);
            if (this.filters.jenis) params.set('jenis', this.filters.jenis);
            if (this.filters.kategori) params.set('kategori', this.filters.kategori);
            if (this.filters.status) params.set('status', this.filters.status);

            const res = await fetch(`${this.eventsUrl}?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });
            if (!res.ok) throw new Error('Gagal memuat jadwal agenda');
            const data = await res.json();
            this.events = Array.isArray(data.events) ? data.events : [];

            // Jika tanggal terpilih tidak berada di bulan aktif, pilih tanggal pertama yang memiliki agenda
            if (!this.selectedDate.startsWith(`${this.year}-${String(this.month).padStart(2, '0')}`)) {
                if (this.events.length > 0) {
                    this.selectedDate = this.events[0].tanggal;
                } else {
                    this.selectedDate = `${this.year}-${String(this.month).padStart(2, '0')}-01`;
                }
            }
        } catch (err) {
            this.error = 'Tidak dapat memuat data kalender saat ini. Silakan coba lagi.';
        } finally {
            this.loading = false;
        }
    },
    prevMonth() {
        if (this.month === 1) {
            this.month = 12;
            this.year -= 1;
        } else {
            this.month -= 1;
        }
        this.fetchEvents();
    },
    nextMonth() {
        if (this.month === 12) {
            this.month = 1;
            this.year += 1;
        } else {
            this.month += 1;
        }
        this.fetchEvents();
    },
    goToday() {
        const [y, m] = this.todayDate.split('-').map(Number);
        this.year = y;
        this.month = m;
        this.selectedDate = this.todayDate;
        this.fetchEvents();
    },
    selectDate(cell) {
        this.selectedDate = cell.iso;
        if (!cell.inMonth) {
            const [y, m] = cell.iso.split('-').map(Number);
            this.year = y;
            this.month = m;
            this.fetchEvents();
        }
    },
}));

Alpine.start();
