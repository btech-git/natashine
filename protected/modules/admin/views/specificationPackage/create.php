<?php
$this->breadcrumbs = array(
	'Specification Packages'=>array('admin'),
	'Create',
);

$this->menu = array(
	array('label'=>'Manage Specification Package', 'url'=>array('admin')),
);
?>

<h1>Create Specification Package</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>