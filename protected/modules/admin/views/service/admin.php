<?php
$this->breadcrumbs = array(
	'Services'=>array('create'),
	'Manage',
);

$this->menu = array(
	array('label'=>'Create Service', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('service-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Services</h1>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'service-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'pager' => array('cssFile' => Yii::app()->baseUrl . '/css/main.css'),
	'cssFile' => Yii::app()->baseUrl . '/css/main.css',
	'columns'=>array(
		'name',
		array(
			'name' => 'service_category_id',
			'filter' => CHtml::listData(ServiceCategory::model()->findAll(), 'id', 'name'),
			'value' => '$data->serviceCategory->name',
		),
		array(
			'name'=>'is_inactive',
			'filter'=>array(ActiveRecord::ACTIVE=>ActiveRecord::ACTIVE_LITERAL, ActiveRecord::INACTIVE=>ActiveRecord::INACTIVE_LITERAL),
			'value'=>'$data->status',
		),
		array(
			'class'=>'CButtonColumn',
			'template'=>'{view},{update}',
		),
	),
)); ?>
