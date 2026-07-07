<?php
$this->breadcrumbs = array(
	'Banners'=>array('admin'),
	$model->name,
);

$this->menu = array(
	array('label'=>'Update Banner', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage Banner', 'url'=>array('admin')),
);
?>

<h1>View Banner #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'name',
		 array(
			'label' => 'Image', 
            'type'=>'raw',
            'value'=>html_entity_decode(CHtml::image(Yii::app()->baseUrl. '/images/public/banner/' . $model->filenameImage, '', array('style'=>'width:50%;'))),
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
