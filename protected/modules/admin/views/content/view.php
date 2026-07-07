<?php
$this->breadcrumbs = array(
	'Contents'=>array('admin'),
	$model->id,
);

$this->menu = array(
//	array('label'=>'Create Content', 'url'=>array('create')),
	array('label'=>'Update Content', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage Content', 'url'=>array('admin')),
);
?>

<h1>View Content #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		array(
			'label'=>'Content Type',
			'value'=>$model->contentType->name,
        ),
		array(
			'name'=>'description',
			'value'=>$model->description,
			'type'=>'raw',
        ),
		array(
			'label' => 'Image', 
            'type'=>'raw',
            'value'=>html_entity_decode(CHtml::image(Yii::app()->baseUrl. '/images/public/content/' . $model->filenameImage, '', array('style'=>'width:50%;'))),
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
