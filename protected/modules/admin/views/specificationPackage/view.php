<?php
$this->breadcrumbs = array(
	'Specification Packages'=>array('admin'),
	$model->name,
);

$this->menu = array(
	array('label'=>'Create Specification Package', 'url'=>array('create')),
	array('label'=>'Update Specification Package', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage Specification Package', 'url'=>array('admin')),
);
?>

<h1>View Specification Package #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'name',
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>
