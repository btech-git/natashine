<?php
$this->breadcrumbs = array(
	'Testimonials'=>array('admin'),
	$model->name,
);

$this->menu = array(
	array('label'=>'Create Testimonial', 'url'=>array('create')),
	array('label'=>'Update Testimonial', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage Testimonial', 'url'=>array('admin')),
);
?>

<h1>View Testimonial #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'name',
		array(
			'name' => 'description',
			'type' => 'raw',
		),
		array(
			'label'=>'Last Edited',
			'value'=>Yii::app()->dateFormatter->formatDateTime($model->updated_time, 'full', null),
		),
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>
