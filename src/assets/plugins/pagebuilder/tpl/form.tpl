<link rel="stylesheet" href="../assets/plugins/pagebuilder/styles/styles.css?<?= $version ?>">
<script src="../assets/plugins/pagebuilder/js/jquery-ui.min.js"></script>
<script src="../assets/plugins/pagebuilder/js/interaction.js?<?= $version ?>"></script>

<?php
$formid = md5(rand());
$adminlang = isset($adminlang) && is_array($adminlang) ? $adminlang : [];
if (empty($adminlang['dp_dayNames']) && isset($GLOBALS['_lang']) && is_array($GLOBALS['_lang'])) {
    $adminlang = $GLOBALS['_lang'];
}
$pickerDayNames = !empty($adminlang['dp_dayNames']) && strpos($adminlang['dp_dayNames'], '[') === 0
    ? $adminlang['dp_dayNames']
    : "['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday']";
$pickerMonthNames = !empty($adminlang['dp_monthNames']) && strpos($adminlang['dp_monthNames'], '[') === 0
    ? $adminlang['dp_monthNames']
    : "['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']";
$pickerStartDay = isset($adminlang['dp_startDay']) && $adminlang['dp_startDay'] !== ''
    ? (int) $adminlang['dp_startDay']
    : 1;
?>

<div class="content-blocks-configs" data-formid="<?= $formid ?>">
	<?php foreach ($configs as $filename => $config): ?> 
		<?= $this->renderTpl('tpl/block.tpl', [ 
			'configs' => $configs, 
			'block'   => ['config' => $filename],
			'addType' => [],
		]) ?> 
	<?php endforeach; ?>
</div>

<?php $names = []; ?>

<?php foreach ($containers as $name => $container): ?>
	<?= $this->renderTpl('tpl/container.tpl', [
		'name'      => $name,
		'container' => $container,
		'formid'    => $formid,
		'blocks'    => array_filter($blocks, function($block) use ($container) {
            return in_array($block['config'], $container['sections']);
        }),
		'configs'   => array_filter($configs, function($key) use ($container) {
            return in_array($key, $container['sections']);
        }, ARRAY_FILTER_USE_KEY),
	]) ?>

	<?php $names[] = '#PB_' . $name; ?>
<?php endforeach; ?>

<?php foreach ($this->themes as $theme): ?> 
	<?= $theme ?> 
<?php endforeach; ?> 

<script>
	jQuery( function() {
		initcontentblocks( {
			containers: jQuery('<?= implode(', ', $names) ?>'), 
			values: <?= json_encode( $block, JSON_UNESCAPED_UNICODE ) ?>, 
			config: <?= json_encode( $configs, JSON_UNESCAPED_UNICODE ) ?>,
			lang: <?= json_encode( $l, JSON_UNESCAPED_UNICODE ) ?>,
			browser: "<?= $browseurl ?>",
			thumbsDir: "<?= $thumbsDir ?>",
			picker: {
				yearOffset: <?= $picker['yearOffset'] ?>,
				format: '<?= $picker['format'] ?>',
				dayNames: <?= $pickerDayNames ?>,
				monthNames: <?= $pickerMonthNames ?>,
				startDay: <?= $pickerStartDay ?>,
			}
		} );
	} );
</script>