<?php
$this->breadcrumbs = array(
	'Bookings'=>array('create'),
	'Manage',
);
//
//$this->menu = array(
//	array('label'=>'Create Booking', 'url'=>array('create')),
//);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('booking-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>
<h1>Manage Bookings</h1>
<div class="link">
	<?php echo CHtml::link('Create', array('create'), array('class'=>'button')); ?>
</div>

<div style="overflow: auto">
	<?php echo CHtml::beginForm(); ?>
		<div class="jumpToPage">
			<?php echo 'Jump To Page: '. CHtml::textField('page'); ?>
			<?php echo CHtml::submitButton('Go'); ?>
		</div>
	<?php echo CHtml::endForm(); ?>
	
	<?php $this->widget('zii.widgets.grid.CGridView', array(
		'id'=>'booking-grid',
		'dataProvider'=>$modelDataProvider,
		'filter'=>$model,
		'pager' => array('cssFile' => Yii::app()->baseUrl . '/css/main.css'),
		'cssFile' => Yii::app()->baseUrl . '/css/main.css',
		'columns'=>array(
			'first_name',
			'last_name',
			'address',
			'city',
			'mobile_phone',
			array(
				'name'=>'home_clean_id',
				'header'=>'Service Package',
				'value'=>'CHtml::value($data, "homeClean.name")'
			),
			array(
				'name'=>'membership_id',
				'header'=>'Membership name',
				'value'=>'CHtml::value($data, "membership.name")'
			),
			array(
				'name'=>'membership_id',
				'header'=>'Week',
				'value'=>'CHtml::value($data, "membership.week")'
			),
			'price',
			'annum',
			array(
				'name'=>'is_inactive',
				'header' => 'Status',
				'filter'=>array(ActiveRecord::ACTIVE=>ActiveRecord::ACTIVE_LITERAL, ActiveRecord::INACTIVE=>ActiveRecord::INACTIVE_LITERAL),
				'value'=>'$data->status',
			),
			array(
				'class'=>'CButtonColumn',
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
</div>