<div class="block-7">
		<?php $this->beginWidget('CHtmlPurifier'); ?>
		<span class="wsite-text-2"><?php echo CHtml::value($content, 'description'); ?></span>
		<?php $this->endWidget(); ?>
	<div class="clear"></div>
</div>
<div class="block-8">
	<?php foreach ($affiliates as $affiliate): ?>
		<div class="affiliate">
			<p><?php echo CHtml::link(CHtml::value($affiliate, 'name'), '//' . CHtml::value($affiliate, 'hyperlink')); ?></p><br/>
			<?php echo CHtml::link(CHtml::image(Yii::app()->request->baseUrl . '/images/public/affiliate/' . CHtml::value($affiliate, 'filename')), '//' . CHtml::value($affiliate, 'hyperlink')); ?>
		</div>
	<?php endforeach; ?>
</div>
<br/>