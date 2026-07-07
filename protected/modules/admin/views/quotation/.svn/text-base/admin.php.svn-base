<?php
$this->breadcrumbs = array(
	'Quotations'=>array('create'),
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

<h1>Manage Quotations</h1>


<div class="link">
	<?php echo CHtml::link('Create', array('create')); ?>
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
	'selectionChanged'=>'js:function(id) {
		window.location.href = "' . CController::createUrl('update', array('id' => '')) . '" + $.fn.yiiGridView.getSelection(id);
	}',
	'columns' => array(
		array(
			'name' => 'cn_ordinal',
			'header' => 'Pembelian #',
			'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($model, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp;&nbsp;&nbsp; /' . QuotationHeader::CN_CONSTANT . '/ &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::textField('CnMonth', $cnMonth, array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp;&nbsp; / &nbsp;&nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::activeTextField($model, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
			'value' => '$data->getCodeNumber(QuotationHeader::CN_CONSTANT)',
			'htmlOptions' => array('style' => 'width: 200px'),
		),
		'name',
		array(
			'header' => 'Tanggal',
			'name' => 'date',
			'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)'
		),
		array(
			'header' => 'Tanggal',
			'name' => 'date',
			'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->valid_date)'
		),
		array(
			'name' => 'is_inactive',
			'filter' => array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive'),
			'value' => '$data->status',
		),
		array(
			'class' => 'CButtonColumn',
			'template' => '{view}{update}{delete}',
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
	)
)); ?>
