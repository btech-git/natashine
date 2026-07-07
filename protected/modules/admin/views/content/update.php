<?php
$this->breadcrumbs = array(
	'Contents'=>array('admin'),
	'Update',
);

$this->menu = array(
//	array('label'=>'Create Content', 'url'=>array('create')),
	array('label'=>'View Content', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage Content', 'url'=>array('admin')),
	array('label'=>'Upload Image', 'url'=>array('uploadImage', 'id'=>$model->id)),
);
?>

<h1>Update Content <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>