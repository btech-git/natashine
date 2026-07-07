<div class="block-7">
		<?php $this->beginWidget('CHtmlPurifier');?>
			<span class="wsite-text-2"><?php echo CHtml::value($content, 'description'); ?></span>
		<?php $this->endWidget(); ?>
	<?php echo $this->renderPartial('_formQuote', array('model'=>$model, 'message'=> $message)); ?>
</div>