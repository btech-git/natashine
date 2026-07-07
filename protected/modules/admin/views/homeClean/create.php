<?php
$this->breadcrumbs = array(
	'Home Cleans'=>array('admin'),
	'Create',
);

$this->menu = array(
	array('label'=>'Manage Home Clean', 'url'=>array('admin')),
);
?>

<h1>Create Home Clean</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>