<?php
$this->breadcrumbs = array(
	'Quotation Requests'=>array('create'),
	'Manage',
);

//$this->menu = array(
//	array('label'=>'Create Quotation Request', 'url'=>array('create')),
//);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('quotation-request-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Quotation Requests</h1>
<div class="link">
	<?php echo CHtml::link('Create', array('create'), array('class'=>'button')); ?>
</div>

<?php echo CHtml::beginForm(); ?>
	<div class="jumpToPage">
		<?php echo 'Jump To Page: '. CHtml::textField('page'); ?>
		<?php echo CHtml::submitButton('Go'); ?>
	</div>
<?php echo CHtml::endForm(); ?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'quotation-grid',
	'dataProvider'=>$modelDataProvider,
	'filter'=>$model,
	'pager' => array('cssFile' => Yii::app()->baseUrl . '/css/main.css'),
	'cssFile' => Yii::app()->baseUrl . '/css/main.css',
	'columns'=>array(
		array(
			'header' => 'Tanggal',
			'name' => 'date',
			'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)'
		),
		'first_name',
		'last_name',
		/*
		'city',
		'state',
		'zip_code',
		'country',
		'phone_number',
		'email',
		'comment',
		'is_inactive',
		*/
		array(
			'name'=>'is_inactive',
			'filter'=>array(ActiveRecord::ACTIVE=>ActiveRecord::ACTIVE_LITERAL, ActiveRecord::INACTIVE=>ActiveRecord::INACTIVE_LITERAL),
			'value'=>'$data->status',
		),
		array(
			'class'=>'CButtonColumn',
			'template'=>'{view},{update},{delete}',
			'buttons'=>array(
				'update' => array(
					'options' => array(  
						'target' => '_blank'
					),
				),
				'view' => array(
					'options' => array(  
						'target' => '_blank'
					),
				),
			),
		),
	),
)); ?>
