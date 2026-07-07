<?php
$this->breadcrumbs = array(
	'Service Categories'=>array('admin'),
	$model->name,
);

$this->menu = array(
	array('label'=>'Create Service Category', 'url'=>array('create')),
	array('label'=>'Update Service Category', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage Service Category', 'url'=>array('admin')),
);
?>

<h1>View Service Category #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'updated_time',
		'name',
		array(
			'name' => 'description',
			'type' => 'raw',
		),
		'filenameImage',
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>
<div style="text-align: center"><?php echo CHtml::image(Yii::app()->request->baseUrl . '/images/' . CHtml::encode(CHtml::value($model, 'filenameImage')), CHtml::encode(CHtml::value($model, 'filenameImage')), array('style'=>'width: 200px; height: 200px')); ?></div>