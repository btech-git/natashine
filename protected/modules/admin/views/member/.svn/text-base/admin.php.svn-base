<?php
$this->breadcrumbs = array(
	'Members'=>array('create'),
	'Manage',
);

$this->menu = array(
	array('label'=>'Create Member', 'url'=>array('create')),
	array('label'=>'Save To Excel', 'url'=>array('', 'SaveExcel' => 1)),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('member-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Members</h1>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'member-grid',
	'dataProvider'=>$dataProvider,
	'filter'=>$model,
	'pager' => array('cssFile' => Yii::app()->baseUrl . '/css/main.css'),
	'cssFile' => Yii::app()->baseUrl . '/css/main.css',
	'columns'=>array(
		array(
			'name' => 'cn_ordinal',
			'header' => 'Identity Number #',
			'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($model, 'cn_year', array('maxLength' => 4, 'size' => 4)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::activeTextField($model, 'cn_ordinal', array('maxLength' => 4, 'size' => 4)) . '</div>',
			'value' => '$data->getCodeNumber(Member::CN_CONSTANT)',
			'htmlOptions' => array('style' => 'width: 120px'),
		),
		'first_name',
		'last_name',
		'phone',
		'email',
		array(
			'name'=>'is_inactive',
			'filter'=>array(ActiveRecord::ACTIVE=>ActiveRecord::ACTIVE_LITERAL, ActiveRecord::INACTIVE=>ActiveRecord::INACTIVE_LITERAL),
			'value'=>'$data->status',
		),
		array(
			'class'=>'CButtonColumn',
			'template'=>'{view},{update},{delete}',
		),
	),
)); ?>
