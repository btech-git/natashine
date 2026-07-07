<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'member-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>
	
	<div class="row">
		<?php echo $form->labelEx($model, 'Identity Number #'); ?>&nbsp;
		<?php echo CHtml::encode($model->getCodeNumber()); ?>
	</div>
	<br/>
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
	
	<?php if ($model->isNewRecord): ?>
	
		<div class="row">
			<?php echo $form->labelEx($model, 'username'); ?>
			<?php echo $form->textField($model, 'username', array('size'=>20, 'maxlength'=>60)); ?>
			<?php echo $form->error($model, 'username'); ?>
		</div>
	
		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'new_password'); ?>
			<?php echo CHtml::activePasswordField($model, 'new_password', array('size' => 32, 'maxlength' => 32)); ?>
			<?php echo CHtml::error($model, 'new_password'); ?>
		</div>

		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'confirm_password'); ?>
			<?php echo CHtml::activePasswordField($model, 'confirm_password', array('size' => 32, 'maxlength' => 32)); ?>
			<?php echo CHtml::error($model, 'confirm_password'); ?>
		</div>
	
	<?php endif; ?>
	<br/>
	<div class="row">
		<?php echo $form->labelEx($model, 'address'); ?>
		<?php echo $form->textArea($model, 'address', array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model, 'address'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'city'); ?>
		<?php echo $form->textField($model, 'city', array('size'=>20, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'city'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'phone'); ?>
		<?php echo $form->textField($model, 'phone', array('size'=>20, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'phone'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'fax'); ?>
		<?php echo $form->textField($model, 'fax', array('size'=>20, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'fax'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'email'); ?>
		<?php echo $form->textField($model, 'email', array('size'=>20, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'email'); ?>
	</div>

<!--	<div class="row">
		<?php //echo $form->labelEx($model, 'activation_number'); ?>
		<?php //echo $form->textField($model, 'activation_number', array('size'=>20, 'maxlength'=>60)); ?>
		<?php //echo $form->error($model, 'activation_number'); ?>
	</div>-->

	<div class="row">
		<?php echo $form->labelEx($model, 'member_id'); ?>
		<?php echo CHtml::activeDropDownList($model, 'member_id', CHtml::listData(Member::model()->findAll(), 'id', 'first_name'), array('empty' => '-- Top Referrence --')); ?>
		<?php echo $form->error($model, 'member_id'); ?>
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