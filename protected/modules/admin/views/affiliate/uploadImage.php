<?php 
    $this->menu = array(
        array('label' => Yii::app()->name),
        array('label' => 'Create Affiliate', 'url'=>array('create')),
        array('label' => 'Manage Affiliate', 'url'=>array('admin')),
        array('label' => 'View Affiliate', 'url'=>array('view', 'id' => $model->id)),
        array('label' => 'Update Affiliate', 'url'=>array('update', 'id' => $model->id)),
    ); 
     
    $this->breadcrumbs = array(
        'Affiliate' => array('admin'),
        'Upload Image',
    ); 
?>

<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'banner-form',
	'enableAjaxValidation'=>false,
	'htmlOptions'=>array(
		'enctype'=>'multipart/form-data',
	),
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>
	
	<div class="row">
		<?php echo $form->labelEx($model, 'file'); ?>
		<?php echo CHtml::activeFileField($model, 'file', array('size'=>30,'maxlength'=>255)); ?>
		<?php echo $form->error($model, 'file'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'is_inactive'); ?>
		<?php echo $form->dropDownList($model,'is_inactive', array(ActiveRecord::ACTIVE => ActiveRecord::ACTIVE_LITERAL, ActiveRecord::INACTIVE => ActiveRecord::INACTIVE_LITERAL)); ?>
		<?php echo $form->error($model, 'is_inactive'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton('Upload'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->