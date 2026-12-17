<div class="row">
	<div class="col-xs-4">
		Bild:
	</div>
	<div class="col-xs-8">
		REX_MEDIA[id="1" types="jpg,jpeg,png,webp" widget="1"]
	</div>
</div>
<div class="row">
	<div class="col-xs-12">&nbsp;</div>
</div>
<div class="row">
	<div class="col-xs-4">
		Blockposition:
	</div>
	<div class="col-xs-8">
		<select name="REX_INPUT_VALUE[4]" class="form-control">
			<option value="left"<?= 'REX_VALUE[4]' === 'right' ? '' : ' selected="selected"' /** @phpstan-ignore-line */ ?>>Links</option>
			<option value="right"<?= 'REX_VALUE[4]' === 'right' ? ' selected="selected"' : '' /** @phpstan-ignore-line */ ?>>Rechts</option>
		</select>
	</div>
</div>
<div class="row">
	<div class="col-xs-12">&nbsp;</div>
</div>
<div class="row">
	<div class="col-xs-4">
		Blockbreite auf großen Geräten:
	</div>
	<div class="col-xs-8">
		<select name="REX_INPUT_VALUE[5]" class="form-control">
		<?php
            $values = [4 => '4 von 12 Spalten', 5 => '5 von 12 Spalten', 6 => '6 von 12 Spalten', 7 => '7 von 12 Spalten', 8 => '8 von 12 Spalten'];
            foreach ($values as $key => $value) {
                echo '<option value="'. $key .'" ';

                if ((int) 'REX_VALUE[5]' === $key || (0 === (int) 'REX_VALUE[5]' && 5 === $key)) { /** @phpstan-ignore-line */
                    echo 'selected="selected" ';
                }
                echo '>'. $value .'</option>';
            }
        ?>
		</select>
	</div>
</div>
<div class="row">
	<div class="col-xs-12"><div style="border-top: 1px darkgrey solid; margin: 1em 0;"></div></div>
</div>
<div class="row">
	<div class="col-xs-4">
		Überschrift:
	</div>
	<div class="col-xs-6">
		<input type="text" size="50" name="REX_INPUT_VALUE[1]" value="REX_VALUE[1]" class="form-control"/>
	</div>
	<div class="col-xs-2">
		<select name="REX_INPUT_VALUE[2]" class="form-control">
		<?php
            foreach (['h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $value) {
                echo '<option value="'. $value .'" ';

                if ('REX_VALUE[2]' === $value || ('REX_VALUE[2]' === '' && 'h2' === $value)) { /** @phpstan-ignore-line */
                    echo 'selected="selected" ';
                }
                echo '>'. $value .'</option>';
            }
        ?>
		</select>
	</div>
</div>
<div class="row">
	<div class="col-xs-12">&nbsp;</div>
</div>
<div class="row">
	<div class="col-xs-12">
		<textarea name="REX_INPUT_VALUE[3]" class="form-control <?= \TobiasKrais\D2UHelper\BackendHelper::getWYSIWYGEditorClass() ?>" style="height: 280px">REX_VALUE[3]</textarea>
	</div>
</div>
<div class="row">
	<div class="col-xs-12"><div style="border-top: 1px darkgrey solid; margin: 1em 0;"></div></div>
</div>
<div class="row">
	<div class="col-xs-4">
		Button Text:
	</div>
	<div class="col-xs-8">
		<input type="text" size="250" name="REX_INPUT_VALUE[6]" value="REX_VALUE[6]" class="form-control"/>
	</div>
</div>
<div class="row">
	<div class="col-xs-12">&nbsp;</div>
</div>
<div class="row">
	<div class="col-xs-4">
		Link zu ...
	</div>
	<div class="col-xs-8">
		<?php
            $select_link = new rex_select();
            $select_link->setName('REX_INPUT_VALUE[7]');
            $select_link->setSize(1);
            $select_link->setAttribute('class', 'form-control');
            $select_link->setAttribute('id', 'selector');

            $select_link->addOption('ohne Link', 'without');
            $select_link->addOption('Redaxo Artikel', 'article');
            $select_link->addOption('Externer Link', 'link');
            $select_link->addOption('Datei aus Medienpool', 'media');

            $select_link->setSelected('REX_VALUE[7]');

            $select_link->show();
        ?>
	</div>
</div>
<div class="row">
	<div class="col-xs-12">&nbsp;</div>
</div>
<div class="row" id="article">
	<div class="col-xs-4">
		Redaxo Artikel
	</div>
	<div class="col-xs-8">
		REX_LINK[id="1" widget="1"]
	</div>
</div>
<div class="row" id="link">
	<div class="col-xs-4">
		Link URL:
	</div>
	<div class="col-xs-8">
		<input type="text" size="250" name="REX_INPUT_VALUE[8]" value="REX_VALUE[8]" class="form-control"/>
	</div>
</div>
<div class="row" id="media">
	<div class="col-xs-4">
		Datei aus Medienpool
	</div>
	<div class="col-xs-8">
		REX_MEDIA[id="2" widget="2"]
	</div>
</div>
<script>
	function changeType() {
		if($('#selector').val() === "article") {
			$('#article').show();
			$('#link').hide();
			$('#media').hide();
		}
		else if($('#selector').val() === "link") {
			$('#article').hide();
			$('#link').show();
			$('#media').hide();
		}
		else if($('#selector').val() === "media") {
			$('#article').hide();
			$('#link').hide();
			$('#media').show();
		}
		else {
			$('#article').hide();
			$('#link').hide();
			$('#media').hide();
		}
	}

	// On init
	changeType();

	// On change
	$('#selector').on('change', function() {
		changeType();
	});
</script>
