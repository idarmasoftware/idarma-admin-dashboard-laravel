import axios from "axios";
import Alpine from "alpinejs";

window.axios = axios;
window.axios.defaults.headers.common["X-Requested-With"] = "XMLHttpRequest";

const csrfToken = document
	.querySelector('meta[name="csrf-token"]')
	?.getAttribute("content");
if (csrfToken) {
	window.axios.defaults.headers.common["X-CSRF-TOKEN"] = csrfToken;
}

window.Alpine = Alpine;
Alpine.start();
