const FLASH_TOAST_KEY = "app_toast";

/**
 * Store global untuk notifikasi Toast (mendukung flash lintas halaman via sessionStorage).
 */
export function createToastStore() {
	return {
		items: [],
		nextId: 1,

		init() {
			const raw = sessionStorage.getItem(FLASH_TOAST_KEY);
			if (!raw) return;

			sessionStorage.removeItem(FLASH_TOAST_KEY);
			try {
				const payload = JSON.parse(raw);
				if (payload && (payload.title || payload.message)) {
					setTimeout(() => this.show(payload), 120);
				}
			} catch (_) {
				// Abaikan payload rusak
			}
		},

		show({ type = "info", title = "", message = "", duration = 4500 } = {}) {
			const id = this.nextId++;
			const toast = { id, type, title, message, duration, visible: false };
			this.items.push(toast);

			requestAnimationFrame(() => {
				const found = this.items.find((item) => item.id === id);
				if (found) found.visible = true;
			});

			if (duration > 0) {
				setTimeout(() => this.dismiss(id), duration);
			}

			return id;
		},

		success(title, message = "", duration = 4500) {
			return this.show({ type: "success", title, message, duration });
		},

		error(title, message = "", duration = 5000) {
			return this.show({ type: "error", title, message, duration });
		},

		warning(title, message = "", duration = 4500) {
			return this.show({ type: "warning", title, message, duration });
		},

		info(title, message = "", duration = 4500) {
			return this.show({ type: "info", title, message, duration });
		},

		flash({ type = "success", title = "", message = "", duration = 4500 } = {}) {
			sessionStorage.setItem(
				FLASH_TOAST_KEY,
				JSON.stringify({ type, title, message, duration }),
			);
		},

		dismiss(id) {
			const found = this.items.find((item) => item.id === id);
			if (!found) return;

			found.visible = false;
			setTimeout(() => {
				this.items = this.items.filter((item) => item.id !== id);
			}, 250);
		},
	};
}

/**
 * Store global untuk modal konfirmasi bergaya SweetAlert2.
 */
export function createConfirmStore() {
	return {
		open: false,
		loading: false,
		type: "warning",
		title: "",
		message: "",
		confirmText: "Ya, Lanjutkan",
		cancelText: "Batal",
		onConfirm: null,

		ask({
			type = "warning",
			title = "Konfirmasi",
			message = "Apakah Anda yakin ingin melanjutkan tindakan ini?",
			confirmText = "Ya, Lanjutkan",
			cancelText = "Batal",
			onConfirm = null,
		} = {}) {
			this.type = type;
			this.title = title;
			this.message = message;
			this.confirmText = confirmText;
			this.cancelText = cancelText;
			this.onConfirm = onConfirm;
			this.loading = false;
			this.open = true;
		},

		cancel() {
			if (this.loading) return;
			this.open = false;
		},

		async proceed() {
			if (this.loading) return;

			if (typeof this.onConfirm !== "function") {
				this.open = false;
				return;
			}

			this.loading = true;
			try {
				await this.onConfirm();
				this.open = false;
			} catch (_) {
				// Error ditangani oleh callback onConfirm (mis. tampilkan toast error)
			} finally {
				this.loading = false;
			}
		},
	};
}
