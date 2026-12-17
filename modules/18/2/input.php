<div class="row">
	<div class="col-xs-4">Überschrift:</div>
	<div class="col-xs-8">
		<input type="text" name="REX_INPUT_VALUE[1]" value="REX_VALUE[1]" class="form-control">
	</div>
</div>
<div class="row">
	<div class="col-xs-12">&nbsp;</div>
</div>

<textarea name="REX_INPUT_VALUE[2]" id="d2u_mod_18_2_json" style="display:none"><?= rex_escape((string) 'REX_VALUE[2]') ?></textarea>

<div id="d2u_mod_18_2_entries"></div>
<p>
	<button type="button" class="btn btn-primary" id="d2u_mod_18_2_add">FAQ-Eintrag hinzufügen</button>
</p>

<script>
(function () {
	var hidden = document.getElementById('d2u_mod_18_2_json');
	var container = document.getElementById('d2u_mod_18_2_entries');
	var add = document.getElementById('d2u_mod_18_2_add');
	var form = hidden.closest('form');

	function decodeInitial() {
		var value = hidden.value.trim();
		if (value === '') return [];
		try {
			var raw = atob(value);
			var decoded = decodeURIComponent(Array.prototype.map.call(raw, function (char) {
				return '%' + ('00' + char.charCodeAt(0).toString(16)).slice(-2);
			}).join(''));
			var parsed = JSON.parse(decoded);
			return Array.isArray(parsed) ? parsed : [];
		} catch (error) {
			try {
				var fallback = JSON.parse(value);
				return Array.isArray(fallback) ? fallback : [];
			} catch (ignored) {
				return [];
			}
		}
	}

	function encodeEntries(entries) {
		var json = JSON.stringify(entries);
		var bytes = unescape(encodeURIComponent(json));
		var binary = '';
		for (var i = 0; i < bytes.length; i++) binary += bytes.charAt(i);
		hidden.value = btoa(binary);
	}

	function save() {
		var entries = [];
		container.querySelectorAll('.d2u-mod-02-11-entry').forEach(function (entry) {
			var question = entry.querySelector('.d2u-mod-02-11-question').value.trim();
			if (question === '') return;
			var tags = entry.querySelector('.d2u-mod-02-11-tags').value
				.split(',')
				.map(function (tag) { return tag.trim(); })
				.filter(function (tag, index, all) { return tag !== '' && all.indexOf(tag) === index; });
			entries.push({
				q: question,
				a: entry.querySelector('.d2u-mod-02-11-answer').value.trim(),
				tags: tags
			});
		});
		encodeEntries(entries);
	}

	function createEntry(data) {
		var entry = document.createElement('div');
		entry.className = 'panel panel-default d2u-mod-02-11-entry';
		entry.innerHTML =
			'<div class="panel-body">' +
				'<div class="row"><div class="col-xs-4">Frage:</div><div class="col-xs-8"><input type="text" class="form-control d2u-mod-02-11-question"></div></div>' +
				'<div class="row"><div class="col-xs-12">&nbsp;</div></div>' +
				'<div class="row"><div class="col-xs-4">Antwort:</div><div class="col-xs-8"><textarea rows="5" class="form-control d2u-mod-02-11-answer"></textarea></div></div>' +
				'<div class="row"><div class="col-xs-12">&nbsp;</div></div>' +
				'<div class="row"><div class="col-xs-4">Tags (kommagetrennt):</div><div class="col-xs-8"><input type="text" class="form-control d2u-mod-02-11-tags"></div></div>' +
				'<div class="row"><div class="col-xs-12">&nbsp;</div></div>' +
				'<button type="button" class="btn btn-danger btn-xs d2u-mod-02-11-remove">Eintrag löschen</button>' +
			'</div>';
		entry.querySelector('.d2u-mod-02-11-question').value = data.q || '';
		entry.querySelector('.d2u-mod-02-11-answer').value = data.a || '';
		entry.querySelector('.d2u-mod-02-11-tags').value = Array.isArray(data.tags) ? data.tags.join(', ') : '';
		entry.addEventListener('input', save);
		entry.addEventListener('change', save);
		entry.querySelector('.d2u-mod-02-11-remove').addEventListener('click', function () {
			entry.remove();
			save();
		});
		return entry;
	}

	add.addEventListener('click', function () {
		container.appendChild(createEntry({}));
		save();
	});
	if (form) form.addEventListener('submit', save);
	window.addEventListener('beforeunload', save);

	var initial = decodeInitial();
	if (initial.length === 0) {
		container.appendChild(createEntry({}));
	} else {
		initial.forEach(function (item) { container.appendChild(createEntry(item)); });
	}
	save();
})();
</script>
