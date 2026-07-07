<?php
$this->breadcrumbs = array(
	'Countries'=>array('admin'),
	'Create',
);

$this->menu = array(
	array('label'=>'Manage Country', 'url'=>array('admin')),
);
?>

<h1>Create Country</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>