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

Alpine.start();
