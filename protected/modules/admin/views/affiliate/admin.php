<?php
$this->breadcrumbs = array(
	'Affiliates'=>array('admin'),
	'Manage',
);

$this->menu = array(
	array('label'=>'Create Affiliate', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('affiliate-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Affiliates</h1>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'affiliate-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'pager' => array('cssFile' => Yii::app()->baseUrl . '/css/main.css'),
	'cssFile' => Yii::app()->baseUrl . '/css/main.css',
	'columns'=>array(
		'name',
		array(
			'header' => 'Image',
			'type' => 'raw',
			'value' => 'CHtml::image(Yii::app()->baseUrl."/images/public/affiliate/".$data->filename,"",array("style"=>"width:50%; margin-left:100px;"))',
			'htmlOptions' => array('style' => 'width:50%;')
		),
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
