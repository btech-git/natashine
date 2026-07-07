<?php
$this->breadcrumbs = array(
	'Service Categories'=>array('admin'),
	'Create',
);

$this->menu = array(
	array('label'=>'Manage Service Category', 'url'=>array('admin')),
);
?>

<h1>Create Service Category</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>