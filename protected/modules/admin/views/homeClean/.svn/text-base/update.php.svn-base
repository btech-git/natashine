<?php
$this->breadcrumbs = array(
	'Home Cleans'=>array('admin'),
	$model->name=>array('view', 'id'=>$model->id),
	'Update',
);

$this->menu = array(
	array('label'=>'Create Home Clean', 'url'=>array('create')),
	array('label'=>'View Home Clean', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage Home Clean', 'url'=>array('admin')),
);
?>

<h1>Update Home Clean <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>