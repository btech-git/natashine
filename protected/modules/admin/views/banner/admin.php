<?php
$this->breadcrumbs = array(
	'Banners'=>array('admin'),
	'Manage',
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('banner-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Banners</h1>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'banner-grid',
	'dataProvider'=>$model->search(),
	'pager' => array('cssFile' => Yii::app()->baseUrl . '/css/main.css'),
	'cssFile' => Yii::app()->baseUrl . '/css/main.css',
	'columns'=>array(
		'name',
		array(
			'header' => 'Image', 
			'type' => 'raw', 
			'value' => 'CHtml::image(Yii::app()->baseUrl."/images/public/banner/".$data->filenameImage,"",array("style"=>"width:50%; text-align:center; height:100px;"))'
		),
		array(
			'name'=>'is_inactive',
			'header' => 'Status',
			'filter'=>false,
			'value'=>'$data->status',
		),
		array(
			'class'=>'CButtonColumn',
			'template'=>'{view},{update}',
		),
	),
)); ?>
