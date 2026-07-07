<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'quotation-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo CHtml::label('Tanggal', false); ?>
		<?php
		$this->widget('zii.widgets.jui.CJuiDatePicker', array(
			'model' => $model,
			'attribute' => 'date',
			// additional javascript options for the date picker plugin
			'options' => array(
				'dateFormat' => 'yy-mm-dd',
			),
			'htmlOptions' => array(
				'readonly' => true,
			),
		));
		?>
		<?php echo CHtml::error($model, 'date'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'first_name'); ?>
		<?php echo $form->textField($model, 'first_name', array('size'=>20, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'first_name'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'last_name'); ?>
		<?php echo $form->textField($model, 'last_name', array('size'=>20, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'last_name'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'address_1'); ?>
		<?php echo $form->textArea($model, 'address_1', array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model, 'address_1'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'address_2'); ?>
		<?php echo $form->textArea($model, 'address_2', array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model, 'address_2'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'city'); ?>
		<?php echo $form->textField($model, 'city', array('size'=>20, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'city'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'state'); ?>
		<?php echo $form->textField($model, 'state', array('size'=>20, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'state'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'zip_code'); ?>
		<?php echo $form->textField($model, 'zip_code'); ?>
		<?php echo $form->error($model, 'zip_code'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'country'); ?>
		<?php echo $form->textField($model, 'country', array('size'=>20, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'country'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'phone_number'); ?>
		<?php echo $form->textField($model, 'phone_number', array('size'=>20, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'phone_number'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'email'); ?>
		<?php echo $form->textField($model, 'email', array('size'=>20, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'email'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'comment'); ?>
		<?php echo $form->textArea($model, 'comment', array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model, 'comment'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'is_inactive'); ?>
		<?php echo $form->dropDownList($model,'is_inactive', array(ActiveRecord::ACTIVE => ActiveRecord::ACTIVE_LITERAL, ActiveRecord::INACTIVE => ActiveRecord::INACTIVE_LITERAL)); ?>
		<?php echo $form->error($model, 'is_inactive'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->