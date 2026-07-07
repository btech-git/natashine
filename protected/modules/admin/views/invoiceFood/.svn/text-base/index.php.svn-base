<?php
$this->breadcrumbs = array(
	'Invoice'=>array('create'),
	'Manage',
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('quotation-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Invoice</h1>

<div class="link">
	<?php echo CHtml::link('Create', array('create')); ?>
	<?php echo CHtml::link('Summary', array('admin')); ?>
</div>

<?php echo CHtml::beginForm(); ?>

<?php $this->widget('zii.widgets.CListView', array(
	'dataProvider'=>$dataProvider,
	'pager' => array('cssFile' => Yii::app()->baseUrl . '/css/main.css'),
	'cssFile' => Yii::app()->baseUrl . '/css/main.css',
	'itemView'=>'_view',
)); ?>

<?php echo CHtml::endForm(); ?>