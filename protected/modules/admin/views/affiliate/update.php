<?php
$this->breadcrumbs = array(
	'Affiliates'=>array('admin'),
	'Update',
);

$this->menu = array(
	array('label'=>'Create Affiliate', 'url'=>array('create')),
	array('label'=>'View Affiliate', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage Affiliate', 'url'=>array('admin')),
);
?>

<h1>Update Affiliate <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>