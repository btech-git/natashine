<div class="form">
	
	<?php echo CHtml::beginForm(); ?>
	
	<div class="row">
		<?php echo CHtml::label('Employee', false); ?>
		<?php echo CHtml::encode(CHtml::value($model, 'employee.name')); ?>
	</div>
	<div class="clear"></div>

	<div class="row">
		<?php echo CHtml::label('Date', false); ?>
		<?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", $model->date)); ?>
	</div>
	<div class="clear"></div>
	
	<div class="row">
		<?php echo CHtml::label('Prev Check In', false); ?>
		<?php echo CHtml::encode(CHtml::value($model->previous_record, 'check_in')); ?>
	</div>
	<div class="clear"></div>

	<div class="row">
		<?php echo CHtml::label('Check In', false); ?>
		<?php echo CHtml::activeDropDownList($model, 'check_in_hour', $this->timeRange(0, 23)); ?>:
		<?php echo CHtml::activeDropDownList($model, 'check_in_minute', $this->timeRange(0, 59)); ?>:
		<?php echo CHtml::activeDropDownList($model, 'check_in_second', $this->timeRange(0, 59)); ?>
		<?php echo CHtml::error($model, 'check_in'); ?>
	</div>

	<div class="row">
		<?php echo CHtml::label('Check Out', false); ?>
		<?php echo CHtml::activeDropDownList($model, 'check_out_hour', $this->timeRange(0, 23)); ?>:
		<?php echo CHtml::activeDropDownList($model, 'check_out_minute', $this->timeRange(0, 59)); ?>:
		<?php echo CHtml::activeDropDownList($model, 'check_out_second', $this->timeRange(0, 59)); ?>
		<?php echo CHtml::error($model, 'check_out'); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('Next Check Out', false); ?>
		<?php echo CHtml::encode(CHtml::value($model->next_record, 'check_out')); ?>
	</div>
	<div class="clear"></div>

	<div class="row">
		<?php echo CHtml::label('Activity', false); ?>
		<?php echo CHtml::activeDropDownList($model, 'activity_status', array(1 => 'WORK', 2 => 'TRIP', 3 => 'BREAK', 4 => 'STOP')); ?>
		<?php echo CHtml::error($model, 'activity_status'); ?>
	</div>

	<div class="row">
		<?php echo CHtml::label('Status', false); ?>
		<?php echo CHtml::activeDropDownList($model, 'is_inactive', array(ActiveRecord::ACTIVE => ActiveRecord::ACTIVE_LITERAL, ActiveRecord::INACTIVE => ActiveRecord::INACTIVE_LITERAL)); ?>
		<?php echo CHtml::error($model, 'is_inactive'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

	<?php echo CHtml::endForm(); ?>

</div><!-- form -->