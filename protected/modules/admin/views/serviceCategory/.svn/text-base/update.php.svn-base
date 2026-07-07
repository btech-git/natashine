<?php
$this->breadcrumbs = array(
	'Service Categories'=>array('admin'),
	$model->name=>array('view', 'id'=>$model->id),
	'Update',
);

$this->menu = array(
	array('label'=>'Create Service Category', 'url'=>array('create')),
	array('label'=>'View Service Category', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage Service Category', 'url'=>array('admin')),
	array('label'=>'Upload Image', 'url'=>array('uploadImage', 'id'=>$model->id)),
);
?>

<h1>Update Service Category <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>