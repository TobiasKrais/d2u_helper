<?php
$article_options = [];
$article_sql = rex_sql::factory();
$article_result = $article_sql->setQuery(
    'SELECT id, name, path FROM '. rex::getTablePrefix() .'article WHERE clang_id = '. rex_clang::getCurrentId() .' ORDER BY path, id'
);
for ($i = 0; $i < $article_result->getRows(); ++$i) {
    $path = trim((string) $article_result->getValue('path'), '|');
    $level = '' === $path ? 0 : count(explode('|', $path));
    $article_options[] = [
        'id' => (int) $article_result->getValue('id'),
        'name' => str_repeat('— ', $level) . (string) $article_result->getValue('name'),
    ];
    $article_result->next();
}
?>

<div class="row">
	<div class="col-xs-4">
		Einheitliche CSS Klasse für alle Boxen:
	</div>
	<div class="col-xs-8">
		<input type="text" size="100" name="REX_INPUT_VALUE[2]" value="REX_VALUE[2]" class="form-control" placeholder="z. B. mein-boxname"/>
	</div>
</div>
<div class="row">
	<div class="col-xs-12">&nbsp;</div>
</div>

<div class="row">
	<div class="col-xs-4">
		Position der Überschrift:
	</div>
	<div class="col-xs-8">
		<select name="REX_INPUT_VALUE[3]" class="form-control">
			<option value="above"<?= 'REX_VALUE[3]' === 'below' ? '' : ' selected="selected"' ?>>Oberhalb des Bildes</option>
			<option value="below"<?= 'REX_VALUE[3]' === 'below' ? ' selected="selected"' : '' ?>>Unterhalb des Bildes</option>
		</select>
	</div>
</div>
<div class="row">
	<div class="col-xs-12">&nbsp;</div>
</div>

<div class="row">
	<div class="col-xs-4">
		Boxen pro Zeile:
	</div>
	<div class="col-xs-8">
		<select name="REX_INPUT_VALUE[4]" class="form-control">
		<?php
		foreach ([2 => '2 Boxen', 3 => '3 Boxen', 4 => '4 Boxen'] as $key => $label) {
			$selected = (int) 'REX_VALUE[4]' === $key || (0 === (int) 'REX_VALUE[4]' && 3 === $key);
			echo '<option value="'. $key .'"'. ($selected ? ' selected="selected"' : '') .'>'. $label .'</option>';
		}
		?>
		</select>
	</div>
</div>
<div class="row">
	<div class="col-xs-12">&nbsp;</div>
</div>

<textarea name="REX_INPUT_VALUE[1]" id="d2u_mod_10_5_json" style="display:none"><?= rex_escape((string) 'REX_VALUE[1]') ?></textarea>

<div id="d2u_mod_10_5_boxes"></div>
<p>
	<button type="button" class="btn btn-default" id="d2u_mod_10_5_add_box">Box hinzufügen</button>
</p>
<p class="help-block">
	Bild bitte über Medienpool-Button auswählen. Button-Link wird über Redaxo-Artikel gesetzt.
</p>

<script>
	(function() {
		var hiddenInput = document.getElementById('d2u_mod_10_5_json');
		var container = document.getElementById('d2u_mod_10_5_boxes');
		var addButton = document.getElementById('d2u_mod_10_5_add_box');
		var editorForm = hiddenInput.closest('form');
		var articleOptions = <?= json_encode($article_options, JSON_UNESCAPED_UNICODE) ?>;
		var currentClang = <?= (int) rex_clang::getCurrentId() ?>;
		var mediaTypes = '&args[types]=jpg,jpeg,png,webp,gif,svg';
		var mediaCounter = 0;
		var linkCounter = 0;
		var articleMap = {};
		articleOptions.forEach(function(optionData) {
			articleMap[String(optionData.id)] = optionData.name + ' [' + String(optionData.id) + ']';
		});

		function createInputRow(labelText, inputElement) {
			var row = document.createElement('div');
			row.className = 'row';

			var labelCol = document.createElement('div');
			labelCol.className = 'col-xs-3';
			labelCol.textContent = labelText;

			var inputCol = document.createElement('div');
			inputCol.className = 'col-xs-9';
			inputCol.appendChild(inputElement);

			row.appendChild(labelCol);
			row.appendChild(inputCol);

			return row;
		}

		function createSpacer() {
			var spacer = document.createElement('div');
			spacer.className = 'row';
			spacer.innerHTML = '<div class="col-xs-12">&nbsp;</div>';
			return spacer;
		}

		function createMediaWidget(initialValue) {
			mediaCounter += 1;
			var fieldId = 'd2u_mod_10_5_media_' + String(mediaCounter);

			var inputGroup = document.createElement('div');
			inputGroup.className = 'input-group';

			var mediaInput = document.createElement('input');
			mediaInput.type = 'text';
			mediaInput.className = 'form-control d2u-mod-10-5-image';
			mediaInput.value = initialValue || '';
			mediaInput.id = 'REX_MEDIA_' + fieldId;
			mediaInput.readOnly = true;

			var buttonWrapper = document.createElement('span');
			buttonWrapper.className = 'input-group-btn';

			var openButton = document.createElement('a');
			openButton.href = '#';
			openButton.className = 'btn btn-popup';
			openButton.title = 'Mediapool öffnen';
			openButton.innerHTML = '<i class="rex-icon rex-icon-open-mediapool"></i>';
			openButton.addEventListener('click', function(event) {
				event.preventDefault();
				openREXMedia(fieldId, mediaTypes);
			});

			var deleteButton = document.createElement('a');
			deleteButton.href = '#';
			deleteButton.className = 'btn btn-popup';
			deleteButton.title = 'Medienauswahl löschen';
			deleteButton.innerHTML = '<i class="rex-icon rex-icon-delete-media"></i>';
			deleteButton.addEventListener('click', function(event) {
				event.preventDefault();
				deleteREXMedia(fieldId);
				saveJson();
			});

			var viewButton = document.createElement('a');
			viewButton.href = '#';
			viewButton.className = 'btn btn-popup';
			viewButton.title = 'Medium ansehen';
			viewButton.innerHTML = '<i class="rex-icon rex-icon-view-media"></i>';
			viewButton.addEventListener('click', function(event) {
				event.preventDefault();
				viewREXMedia(fieldId, mediaTypes);
			});

			buttonWrapper.appendChild(openButton);
			buttonWrapper.appendChild(deleteButton);
			buttonWrapper.appendChild(viewButton);

			inputGroup.appendChild(mediaInput);
			inputGroup.appendChild(buttonWrapper);

			return inputGroup;
		}

		function createLinkWidget(initialArticleId) {
			linkCounter += 1;
			var fieldId = 'd2u_mod_10_5_link_' + String(linkCounter);
			var articleId = parseInt(initialArticleId, 10) || 0;

			var inputGroup = document.createElement('div');
			inputGroup.className = 'input-group';

			var nameInput = document.createElement('input');
			nameInput.type = 'text';
			nameInput.className = 'form-control';
			nameInput.id = 'REX_LINK_' + fieldId + '_NAME';
			nameInput.readOnly = true;
			nameInput.value = articleId > 0 && articleMap[String(articleId)] ? articleMap[String(articleId)] : '';

			var hiddenInput = document.createElement('input');
			hiddenInput.type = 'hidden';
			hiddenInput.className = 'd2u-mod-10-5-button-article-id';
			hiddenInput.id = 'REX_LINK_' + fieldId;
			hiddenInput.value = String(articleId);

			var buttonWrapper = document.createElement('span');
			buttonWrapper.className = 'input-group-btn';

			var openButton = document.createElement('a');
			openButton.href = '#';
			openButton.className = 'btn btn-popup';
			openButton.title = 'Linkmap öffnen';
			openButton.innerHTML = '<i class="rex-icon rex-icon-open-linkmap"></i>';
			openButton.addEventListener('click', function(event) {
				event.preventDefault();
				openLinkMap('REX_LINK_' + fieldId, '&category_id=' + hiddenInput.value + '&clang=' + String(currentClang));
			});

			var deleteButton = document.createElement('a');
			deleteButton.href = '#';
			deleteButton.className = 'btn btn-popup';
			deleteButton.title = 'Link löschen';
			deleteButton.innerHTML = '<i class="rex-icon rex-icon-delete-link"></i>';
			deleteButton.addEventListener('click', function(event) {
				event.preventDefault();
				deleteREXLink(fieldId);
				saveJson();
			});

			buttonWrapper.appendChild(openButton);
			buttonWrapper.appendChild(deleteButton);

			inputGroup.appendChild(nameInput);
			inputGroup.appendChild(hiddenInput);
			inputGroup.appendChild(buttonWrapper);

			return inputGroup;
		}

		function createBoxElement(data) {
			var box = document.createElement('div');
			box.className = 'panel panel-default';
			box.style.marginBottom = '1em';

			var panelBody = document.createElement('div');
			panelBody.className = 'panel-body';

			var headingInput = document.createElement('input');
			headingInput.type = 'text';
			headingInput.className = 'form-control d2u-mod-10-5-heading';
			headingInput.value = data.heading || '';

			var imageInput = createMediaWidget(data.image || '');

			var textInput = document.createElement('textarea');
			textInput.className = 'form-control d2u-mod-10-5-text';
			textInput.rows = 6;
			textInput.value = data.text || '';

			var buttonTextInput = document.createElement('input');
			buttonTextInput.type = 'text';
			buttonTextInput.className = 'form-control d2u-mod-10-5-button-text';
			buttonTextInput.value = data.button_text || '';

			var buttonArticleSelect = createLinkWidget(data.button_article_id || 0);

			var removeRow = document.createElement('div');
			removeRow.className = 'row';
			var removeCol = document.createElement('div');
			removeCol.className = 'col-xs-12';
			var removeButton = document.createElement('button');
			removeButton.type = 'button';
			removeButton.className = 'btn btn-danger btn-xs';
			removeButton.textContent = 'Box löschen';
			removeButton.addEventListener('click', function() {
				box.remove();
				saveJson();
			});
			removeCol.appendChild(removeButton);
			removeRow.appendChild(removeCol);

			panelBody.appendChild(createInputRow('Überschrift:', headingInput));
			panelBody.appendChild(createSpacer());
			panelBody.appendChild(createInputRow('Bild (Medienpool):', imageInput));
			panelBody.appendChild(createSpacer());
			panelBody.appendChild(createInputRow('Freitext:', textInput));
			panelBody.appendChild(createSpacer());
			panelBody.appendChild(createInputRow('Button Text:', buttonTextInput));
			panelBody.appendChild(createSpacer());
			panelBody.appendChild(createInputRow('Button Artikel:', buttonArticleSelect));
			panelBody.appendChild(createSpacer());
			panelBody.appendChild(removeRow);

			box.appendChild(panelBody);

			box.addEventListener('input', saveJson);
			return box;
		}

		function readBoxesFromDom() {
			var boxElements = container.querySelectorAll('.panel');
			var result = [];

			boxElements.forEach(function(boxElement) {
				result.push({
					heading: boxElement.querySelector('.d2u-mod-10-5-heading').value || '',
					image: boxElement.querySelector('.d2u-mod-10-5-image').value || '',
					text: boxElement.querySelector('.d2u-mod-10-5-text').value || '',
					button_text: boxElement.querySelector('.d2u-mod-10-5-button-text').value || '',
					button_article_id: parseInt(boxElement.querySelector('.d2u-mod-10-5-button-article-id').value, 10) || 0
				});
			});

			return result;
		}

		function saveJson() {
			hiddenInput.value = JSON.stringify(readBoxesFromDom());
		}

		function addBox(data) {
			container.appendChild(createBoxElement(data || {}));
			saveJson();
		}

		function init() {
			var initialData = [];
			var rawInitialData = hiddenInput.value;
			if (rawInitialData) {
				var textarea = document.createElement('textarea');
				textarea.innerHTML = rawInitialData;
				rawInitialData = textarea.value;
				try {
					var parsed = JSON.parse(rawInitialData);
					if (Array.isArray(parsed)) {
						initialData = parsed;
					}
				} catch (error) {
					initialData = [];
				}
			}

			if (initialData.length === 0) {
				addBox({});
				return;
			}

			initialData.forEach(function(item) {
				addBox(item);
			});
			saveJson();
		}

		addButton.addEventListener('click', function() {
			addBox({});
		});

		if (editorForm) {
			editorForm.addEventListener('submit', function() {
				saveJson();
			});
			editorForm.addEventListener('pointerdown', function(event) {
				if (event.target.closest('button, input[type="submit"], a.btn-primary')) {
					saveJson();
				}
			}, true);
			editorForm.addEventListener('click', function(event) {
				if (event.target.closest('button, input[type="submit"], a.btn-primary')) {
					saveJson();
				}
			}, true);
		}

		init();

		container.addEventListener('input', saveJson);
		container.addEventListener('change', saveJson);
		window.addEventListener('beforeunload', saveJson);
		window.setInterval(saveJson, 500);
	})();
</script>
