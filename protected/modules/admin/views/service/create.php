<?php
$this->breadcrumbs = array(
	'Services'=>array('admin'),
	'Create',
);

$this->menu = array(
	array('label'=>'Manage Service', 'url'=>array('admin')),
);
?>

<h1>Create Service</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model, 'specificationPackages' => $specificationPackages)); ?>