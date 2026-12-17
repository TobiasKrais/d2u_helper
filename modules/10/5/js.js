document.addEventListener('DOMContentLoaded', function () {
	function equalizeLoesungenHeadings() {
		var headings = Array.from(document.querySelectorAll('.loesungen .d2u_helper_module_10_5_heading'));
		headings.forEach(function (heading) {
			heading.style.minHeight = '';
		});

		var rows = new Map();
		headings.forEach(function (heading) {
			var top = Math.round(heading.getBoundingClientRect().top);
			if (!rows.has(top)) rows.set(top, []);
			rows.get(top).push(heading);
		});

		rows.forEach(function (rowHeadings) {
			var maxHeight = 0;
			rowHeadings.forEach(function (heading) {
				maxHeight = Math.max(maxHeight, heading.offsetHeight);
			});
			rowHeadings.forEach(function (heading) {
				heading.style.minHeight = maxHeight + 'px';
			});
		});
	}

	equalizeLoesungenHeadings();
	window.addEventListener('resize', equalizeLoesungenHeadings);
	window.addEventListener('load', equalizeLoesungenHeadings);
});
