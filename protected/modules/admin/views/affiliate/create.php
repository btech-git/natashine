<?php
$this->breadcrumbs = array(
	'Affiliates'=>array('admin'),
	'Create',
);

$this->menu = array(
	array('label'=>'Manage Affiliate', 'url'=>array('admin')),
);
?>

<h1>Create Affiliate</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>