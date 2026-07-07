<?php
$this->breadcrumbs = array(
	'Home Cleans'=>array('admin'),
	$model->name,
);

$this->menu = array(
	array('label'=>'Create Home Clean', 'url'=>array('create')),
	array('label'=>'Update Home Clean', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage Home Clean', 'url'=>array('admin')),
);
?>

<h1>View Home Clean #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'name',
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>
