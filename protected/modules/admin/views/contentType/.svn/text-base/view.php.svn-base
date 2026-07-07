<?php
$this->breadcrumbs = array(
	'Content Types'=>array('admin'),
	$model->name,
);

$this->menu = array(
//	array('label'=>'Create ContentType', 'url'=>array('create')),
	array('label'=>'Update ContentType', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage ContentType', 'url'=>array('admin')),
);
?>

<h1>View Content Type #<?php echo $model->id; ?></h1>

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
