<?php
$this->breadcrumbs = array(
	'Contents'=>array('admin'),
	$model->id,
);

$this->menu = array(
//	array('label'=>'Create Content', 'url'=>array('create')),
	array('label'=>'Update Content', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage Content', 'url'=>array('admin')),
);
?>

<h1>Upload Image #<?php echo $model->contentType->name; ?></h1>

<div class="form">

	<?php $form = $this->beginWidget('CActiveForm', array(
		'id'=>'content-form',
		'enableAjaxValidation'=>false,
		'htmlOptions'=>array(
			'enctype'=>'multipart/form-data',
		),
	)); ?>


	<div class="row">
		<?php echo $form->labelEx($model, 'Upload Image'); ?>
		<?php echo CHtml::activeFileField($model, 'file', array('size'=>30,'maxlength'=>255)); ?>
		<?php echo $form->error($model, 'file'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->