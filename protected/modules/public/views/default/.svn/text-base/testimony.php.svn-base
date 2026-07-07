<div class="block-7">
	<?php $this->beginWidget('CHtmlPurifier'); ?>
		<span class="wsite-text-2"><?php echo CHtml::value($content, 'description'); ?></span>
	<?php $this->endWidget(); ?>
	<br/>
	<?php
		$this->widget('zii.widgets.CListView', array(
			'dataProvider' => $testimonialProvider,
			'itemView' => '_viewTestimony',
			'template' => '{items}{pager}',
		));
	?>
</div>