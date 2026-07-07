<div style="display: inline-block; width: 24%; vertical-align: top">
	<?php echo CHtml::button('WORK', array('disabled' => $statusList[0],
		'onclick'=>CHtml::ajax(array(
			'type'=>'POST',
			'url'=>CController::createUrl('ajaxHtmlWork'),
			'update'=>'#form_div',
		)),
		'class'=>'color green button',
	)); ?>
</div>
<div style="display: inline-block; width: 24%; vertical-align: top">
	<?php echo CHtml::button('TRIP', array('disabled' => $statusList[1],
		'onclick'=>CHtml::ajax(array(
			'type'=>'POST',
			'url'=>CController::createUrl('ajaxHtmlTrip'),
			'update'=>'#form_div',
		)),
		'class'=>'color yellow button',
	)); ?>
</div>
<div style="display: inline-block; width: 24%; vertical-align: top">
	<?php echo CHtml::button('', array('disabled' => $statusList[2],
		'onclick'=>CHtml::ajax(array(
			'type'=>'POST',
			'url'=>CController::createUrl('ajaxHtmlBreak'),
			'update'=>'#form_div',
		)),
		'class'=>'color blue button',
	)); ?>
</div>
<div style="display: inline-block; width: 24%; vertical-align: top">
	<?php echo CHtml::button('STOP', array('disabled' => $statusList[3],
		'onclick'=>CHtml::ajax(array(
			'type'=>'POST',
			'url'=>CController::createUrl('ajaxHtmlStop'),
			'update'=>'#form_div',
		)),
		'class'=>'color red button',
	)); ?>
</div>