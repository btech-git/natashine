<?php
$this->breadcrumbs = array(
	'Content'=>array('admin'),
	'Manage',
);
//
//$this->menu = array(
//	array('label'=>'Create Home', 'url'=>array('create')),
//);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('home-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>
<h1>Manage Content</h1>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'home-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'pager' => array('cssFile' => Yii::app()->baseUrl . '/css/main.css'),
	'cssFile' => Yii::app()->baseUrl . '/css/main.css',
	'columns'=>array(
		array(
			'name' => 'description_top',
			'value' => 'substr($data->description_top, 0, 200) . " ..."',
			'type' => 'raw',
		),
		array(
			'name' => 'description_lower',
			'value' => 'substr($data->description_lower, 0, 200) . " ..."',
			'type' => 'raw',
		),
		array(
			'name' => 'what',
			'value' => 'substr($data->what, 0, 200) . " ..."',
			'type' => 'raw',
		),
		array(
			'name' => 'why',
			'value' => 'substr($data->why, 0, 200) . " ..."',
			'type' => 'raw',
		),
		array(
			'class'=>'CButtonColumn',
			'template'=>'{view},{update}',
			'htmlOptions'=>array('style'=>'width: 50px; vertical-align:top'),

		),
	),
)); ?>