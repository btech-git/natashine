<?php
$this->breadcrumbs = array(
	'Content'=>array('admin'),
	'View'
);

$this->menu = array(
	array('label'=>'Update Content', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage Content', 'url'=>array('admin')),
);
?>

<h1>View Content</h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		array(
			'name' => 'description_top',
			'type' => 'raw',
		),
		array(
			'name' => 'description_lower',
			'type' => 'raw',
		),
		array(
			'name' => 'what',
			'type' => 'raw',
		),
		array(
			'name' => 'why',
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
