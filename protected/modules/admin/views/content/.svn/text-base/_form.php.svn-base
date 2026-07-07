<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'content-form',
	'enableAjaxValidation'=>false,
	'htmlOptions'=>array(
		'enctype'=>'multipart/form-data',
	),
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo CHtml::activeLabelEx($model, 'description'); ?><br/><br/>
		<?php $this->widget('ext.cleditor.ECLEditor', array('model'=>$model, 'attribute'=>'description', 'options' => array('width' => 650, 'height' => 300))); ?>
		<?php echo CHtml::error($model, 'description'); ?>
	</div>
	
		
	<div class="row">
		<?php echo CHtml::activeLabelEx($model, 'content_type_id'); ?>
		<?php echo CHtml::activeDropDownList($model, 'content_type_id', CHtml::listData(ContentType::model()->active()->findAll(), 'id', 'name'), array('empty' => '-- Pilih Content --')); ?>
		<?php echo CHtml::error($model, 'content_type_id'); ?>
	</div>
	
	
	<?php if ($model->isNewRecord): ?>
	
		<div class="row">
			<?php echo $form->labelEx($model, 'Upload Image'); ?>
			<?php echo CHtml::activeFileField($model, 'file', array('size'=>30,'maxlength'=>255)); ?>
			<?php echo $form->error($model, 'file'); ?>
		</div>
	
	<?php endif; ?>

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