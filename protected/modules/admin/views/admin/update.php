<?php
$this->breadcrumbs = array(
	'Admins'=>array('admin'),
	'Update',
);

$this->menu = array(
	array('label'=>'Create Admin', 'url'=>array('create')),
	array('label'=>'View Admin', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage Admin', 'url'=>array('admin')),
	array('label'=>'Change Password', 'url'=>array('changePassword', 'id'=>$model->id)),
);
?>

<h1>Update Admin <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>