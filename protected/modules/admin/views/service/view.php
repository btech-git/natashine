<?php
$this->breadcrumbs = array(
	'Services'=>array('admin'),
	$model->name,
);

$this->menu = array(
	array('label'=>'Create Service', 'url'=>array('create')),
	array('label'=>'Update Service', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage Service', 'url'=>array('admin')),
	array('label' => 'View Image', 'url' => array('serviceImage/viewImage', 'serviceId' => $model->id)),
);
?>

<h1>View Service #<?php echo $model->id; ?></h1>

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
			'name' => 'description_sub',
			'type' => 'raw',
		),
		array(
			'label'=>'Service Category',
			'value'=>$model->serviceCategory->name,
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

<div style="padding: 10px;">
		<h4>Images</h4>
		<hr/>
		<?php
			$this->widget('zii.widgets.CListView', array(
				'dataProvider' => $imagesDataProvider,
				'itemView' => '_viewImage',
				'pagerCssClass' => 'pager clear',
			));
		?>
	</div>
