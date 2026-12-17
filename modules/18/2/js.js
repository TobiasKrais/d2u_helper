document.addEventListener('DOMContentLoaded', function () {
	document.querySelectorAll('[data-faq]').forEach(function (faq) {
		var tags = Array.from(faq.querySelectorAll('[data-faq-tag]'));
		var items = Array.from(faq.querySelectorAll('[data-faq-item]'));
		if (tags.length === 0 || items.length === 0) return;

		tags.forEach(function (tag) {
			tag.addEventListener('click', function () {
				var selected = tag.getAttribute('aria-pressed') === 'true';
				tags.forEach(function (other) { other.setAttribute('aria-pressed', 'false'); });
				tag.setAttribute('aria-pressed', selected ? 'false' : 'true');
				var activeTag = selected ? '' : tag.getAttribute('data-faq-tag');

				items.forEach(function (item) {
					var itemTags = [];
					try {
						itemTags = JSON.parse(item.getAttribute('data-faq-item-tags') || '[]');
					} catch (error) {
						itemTags = [];
					}
					item.hidden = activeTag !== '' && itemTags.indexOf(activeTag) === -1;
				});
			});
		});
	});
});
