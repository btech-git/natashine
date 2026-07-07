<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'home-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>
	
	<div class="row">
		<?php echo CHtml::activelabel($model, 'description_top'); ?><br/><br/>
		<?php $this->widget('ext.cleditor.ECLEditor', array('model'=>$model, 'attribute'=>'description_top', 'options' => array('width' => 650, 'height' => 300))); ?>
		<?php echo CHtml::error($model, 'description_top'); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::activelabel($model, 'description_lower'); ?><br/><br/>
		<?php $this->widget('ext.cleditor.ECLEditor', array('model'=>$model, 'attribute'=>'description_lower', 'options' => array('width' => 650, 'height' => 300))); ?>
		<?php echo CHtml::error($model, 'description_lower'); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::activelabel($model, 'what'); ?><br/><br/>
		<?php $this->widget('ext.cleditor.ECLEditor', array('model'=>$model, 'attribute'=>'what', 'options' => array('width' => 650, 'height' => 300))); ?>
		<?php echo CHtml::error($model, 'what'); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::activelabel($model, 'why'); ?><br/><br/>
		<?php $this->widget('ext.cleditor.ECLEditor', array('model'=>$model, 'attribute'=>'why', 'options' => array('width' => 650, 'height' => 300))); ?>
		<?php echo CHtml::error($model, 'why'); ?>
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