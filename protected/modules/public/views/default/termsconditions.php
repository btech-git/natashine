<div class="block-8">
	<?php foreach ($content as $terms): ?>
		<?php $this->beginWidget('CHtmlPurifier');?>
			<?php echo CHtml::image(Yii::app()->request->baseUrl.'/images/public/content/'.$terms->filenameImage, '', array('width'=>956, 'height'=>300)); ?><br/><br/>
			<span class="wsite-text-2"><?php echo CHtml::value($terms, 'description'); ?></span>
		<?php $this->endWidget(); ?>
	<?php endforeach; ?>
	<br/>
</div>