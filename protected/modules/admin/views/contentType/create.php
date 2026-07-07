<?php
$this->breadcrumbs = array(
	'Content Types'=>array('admin'),
	'Create',
);

$this->menu = array(
	array('label'=>'Manage ContentType', 'url'=>array('admin')),
);
?>

<h1>Create Content Type</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>