<?php
$this->breadcrumbs = array(
	'Service Categories'=>array('create'),
	'Manage',
);

$this->menu = array(
	array('label'=>'Create Service Category', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('service-category-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Service Categories</h1>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'service-category-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'pager' => array('cssFile' => Yii::app()->baseUrl . '/css/main.css'),
	'cssFile' => Yii::app()->baseUrl . '/css/main.css',
	'columns'=>array(
		'name',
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
