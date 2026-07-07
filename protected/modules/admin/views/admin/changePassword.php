<?php
$this->breadcrumbs = array(
	'View Admins'=>array('view', 'id'=>$model->id),
	'Change Password'
);

$this->menu = array(
	array('label'=>'Create Admin', 'url'=>array('create')),
	array('label'=>'View Admin', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Change Password', 'url'=>array('changePassword', 'id'=>$model->id)),
	array('label'=>'Manage Admin', 'url'=>array('admin')),
);
?>

<h1>Change Password Admin - <?php echo $model->id; ?></h1>

<div class="line"></div>

<div class="form">
	
	<?php echo CHtml::beginForm(); ?>

		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'current_password'); ?>
			<?php echo CHtml::activePasswordField($model, 'current_password', array('size' => 32, 'maxlength' => 32)); ?>
			<?php echo CHtml::error($model, 'current_password'); ?>
		</div>

		<div class="row">
			<?php echo CHtml::activelabelEx($model, 'new_password'); ?>
			<?php echo CHtml::activePasswordField($model, 'new_password', array('size' => 32, 'maxlength' => 32)); ?>
			<?php echo CHtml::error($model, 'new_password'); ?>
		</div>

		<div class="row">
			<?php echo CHtml::activelabelEx($model, 'confirm_password'); ?>
			<?php echo CHtml::activePasswordField($model, 'confirm_password', array('size' => 32, 'maxlength' => 32)); ?>
			<?php echo CHtml::error($model, 'confirm_password'); ?>
		</div>

		<div class="row submit">
			<?php echo CHtml::submitButton('Change'); ?>
		</div>

    <?php echo CHtml::endForm(); ?>
	
</div><!-- form -->
