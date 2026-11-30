<?php

/** @var Kirby\Cms\Block $block */ ?>

<?php if ($block->blockId()->isNotEmpty()) : ?>
	<p id="<?= $block->blockId()->esc() ?>">
<?php else : ?>
	<p>
<?php endif ?>
	<?= $block->text()->esc() ?>
</p>
