import axios from "axios";
import Alpine from "alpinejs";
import { areaChart } from "./charts";
import { createConfirmStore, createToastStore } from "./ui";

window.axios = axios;
window.axios.defaults.headers.common["X-Requested-With"] = "XMLHttpRequest";
window.axios.defaults.headers.common["Accept"] = "application/json";

const csrfToken = document
	.querySelector('meta[name="csrf-token"]')
	?.getAttribute("content");
if (csrfToken) {
	window.axios.defaults.headers.common["X-CSRF-TOKEN"] = csrfToken;
}

/**
 * Store global untuk mode terang / gelap.
 * Kelas `.dark` pada <html> sudah diterapkan lebih awal oleh skrip di head.
 */
Alpine.store("theme", {
	dark: document.documentElement.classList.contains("dark"),

	toggle() {
		this.dark = !this.dark;
		document.documentElement.classList.toggle("dark", this.dark);
		localStorage.setItem("theme", this.dark ? "dark" : "light");
	},
});

Alpine.store("toast", createToastStore());
Alpine.store("confirm", createConfirmStore());
Alpine.data("areaChart", areaChart);

window.Alpine = Alpine;
Alpine.start();
