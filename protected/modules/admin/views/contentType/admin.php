<?php
$this->breadcrumbs = array(
	'Content Types'=>array('admin'),
	'Manage',
);
//
//$this->menu = array(
//	array('label'=>'Create ContentType', 'url'=>array('create')),
//);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('content-type-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Content Types</h1>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'content-type-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'pager' => array('cssFile' => Yii::app()->baseUrl . '/css/main.css'),
	'cssFile' => Yii::app()->baseUrl . '/css/main.css',
	'columns'=>array(
		'name',
		array(
			'name'=>'is_inactive',
			'header'=>'Status',
			'filter'=>array(ActiveRecord::ACTIVE=>ActiveRecord::ACTIVE_LITERAL, ActiveRecord::INACTIVE=>ActiveRecord::INACTIVE_LITERAL),
			'value'=>'$data->status',
		),
		array(
			'class'=>'CButtonColumn',
			'template'=>'{view},{update}',
		),
	),
)); ?>
