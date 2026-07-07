<?php
$this->breadcrumbs = array(
	'Content'=>array('admin'),
	'Update',
);

$this->menu = array(
//	array('label'=>'Create Home', 'url'=>array('create')),
	array('label'=>'View Home', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage Home', 'url'=>array('admin')),
);
?>

<h1>Update Content <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>