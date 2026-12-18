/**
 * Komponen grafik ringan berbasis SVG (tanpa library tambahan).
 *
 * Penggunaan di Blade:
 *   <div x-data="areaChart({ datasets: { '7h': { labels: [...], values: [...] } }, active: '7h' })">
 */
export function areaChart({ datasets, active, width = 720, height = 260, padding = 24 }) {
	return {
		datasets,
		active,
		width,
		height,
		padding,
		hoverIndex: null,

		get current() {
			return this.datasets[this.active];
		},

		get max() {
			return Math.max(...this.current.values) * 1.15;
		},

		get points() {
			const values = this.current.values;
			const stepX = (this.width - this.padding * 2) / (values.length - 1);
			const usableHeight = this.height - this.padding * 2;

			return values.map((value, index) => ({
				x: this.padding + index * stepX,
				y: this.padding + usableHeight - (value / this.max) * usableHeight,
				value,
				label: this.current.labels[index],
			}));
		},

		get linePath() {
			const points = this.points;

			return points.reduce((path, point, index) => {
				if (index === 0) {
					return `M${point.x},${point.y}`;
				}

				const previous = points[index - 1];
				const controlX = (previous.x + point.x) / 2;

				return `${path} C${controlX},${previous.y} ${controlX},${point.y} ${point.x},${point.y}`;
			}, "");
		},

		get areaPath() {
			const points = this.points;
			const bottom = this.height - this.padding;

			return `${this.linePath} L${points.at(-1).x},${bottom} L${points[0].x},${bottom} Z`;
		},

		get hovered() {
			return this.hoverIndex === null ? null : this.points[this.hoverIndex];
		},

		track(event) {
			const bounds = event.currentTarget.getBoundingClientRect();
			const relativeX = ((event.clientX - bounds.left) / bounds.width) * this.width;
			const stepX = (this.width - this.padding * 2) / (this.points.length - 1);
			const index = Math.round((relativeX - this.padding) / stepX);

			this.hoverIndex = Math.min(Math.max(index, 0), this.points.length - 1);
		},

		format(value) {
			return new Intl.NumberFormat("id-ID").format(value);
		},
	};
}
