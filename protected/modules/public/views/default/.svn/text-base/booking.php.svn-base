<div class="block-7">
	<?php foreach ($content as $booking): ?>
		<?php $this->beginWidget('CHtmlPurifier');?>
			<span class="wsite-text-2"><?php echo CHtml::value($booking, 'description'); ?></span>
		<?php $this->endWidget(); ?>
	<?php endforeach; ?>
	<br/>
	<?php echo $this->renderPartial('_form', array('model'=>$model, 'message'=> $message, 'specificationPackages' => $specificationPackages,)); ?>
</div>