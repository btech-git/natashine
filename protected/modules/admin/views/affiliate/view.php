<?php
$this->breadcrumbs = array(
	'Affiliates'=>array('create'),
	'View'
);

$this->menu = array(
	array('label'=>'Create Affiliate', 'url'=>array('create')),
	array('label'=>'Update Affiliate', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage Affiliate', 'url'=>array('admin')),
	array('label'=>'Upload Image', 'url'=>array('uploadImage', 'id'=>$model->id)),
);
?>

<h1>View Affiliate #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'name',
		array(
			'label' => 'Image', 
			'type'=>'raw',
			'value'=>html_entity_decode(CHtml::image(Yii::app()->baseUrl. '/images/public/affiliate/' . $model->filename, '', array('width'=>341,'height'=>232))),
		),
		'hyperlink',
		array(
			'label'=>'Edited By',
			'value'=>$model->admin->name,
		),
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>
