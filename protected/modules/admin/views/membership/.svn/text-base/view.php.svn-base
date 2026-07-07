<?php
$this->breadcrumbs = array(
	'Memberships'=>array('admin'),
	$model->name,
);

$this->menu = array(
	array('label'=>'Create Membership', 'url'=>array('create')),
	array('label'=>'Update Membership', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage Membership', 'url'=>array('admin')),
);
?>

<h1>View Membership #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'updated_time',
		'name',
		'price',
		'week',
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>
