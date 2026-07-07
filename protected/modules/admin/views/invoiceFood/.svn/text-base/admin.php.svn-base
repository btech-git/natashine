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

<h1>Manage Invoices</h1>

<div class="link">
	<?php echo CHtml::link('Create', array('create')); ?>
	<?php echo CHtml::link('Detail List', array('index')); ?>
</div>

<?php echo CHtml::beginForm(); ?>
	<div class="jumpToPage">
		<?php echo 'Jump To Page: '. CHtml::textField('page'); ?>
		<?php echo CHtml::submitButton('Go'); ?>
	</div>
<?php echo CHtml::endForm(); ?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'invoice-grid',
	'dataProvider'=>$modelDataProvider,
	'filter'=>$model,
	'selectionChanged'=>'js:function(id) {
		window.location.href = "' . CController::createUrl('update', array('id' => '')) . '" + $.fn.yiiGridView.getSelection(id);
	}',
	'pager' => array('cssFile' => Yii::app()->baseUrl . '/css/main.css'),
	'cssFile' => Yii::app()->baseUrl . '/css/main.css',
	'columns' => array(
		array(
			'name' => 'cn_ordinal',
			'header' => 'Invoice #',
			'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($model, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp;&nbsp;&nbsp; /' . InvoiceFoodHeader::CN_CONSTANT . '/ &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::activeTextField($model, 'cn_month', array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp;&nbsp;&nbsp; / &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::activeTextField($model, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
			'value' => '$data->getCodeNumber(InvoiceFoodHeader::CN_CONSTANT)',
			'htmlOptions' => array('style' => 'width: 300px'),
		),
		array(
			'header' => 'Date',
			'name' => 'date',
            'filter' => false,
			'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)',
			'htmlOptions' => array('style' => 'width: 150px'),
		),
		array(
			'header' => 'Customer',
			'name' => 'name',
			'value' => '$data->name',
			'htmlOptions' => array('style' => 'width: 230px'),
		),
		array(
			'name' => 'is_paid',
			'header' => 'Payment',
			'filter' => array(InvoiceHeader::PAID => InvoiceHeader::PAID_LITERAL, InvoiceHeader::UNPAID => InvoiceHeader::UNPAID_LITERAL),
			'value' => '$data->statusInvoice',
			'htmlOptions' => array('style' => 'width: 100px'),
		),
//		array(
//			'name' => 'is_inactive',
//			'header' => 'Status',
//			'filter' => array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive'),
//			'value' => '$data->status',
//			'htmlOptions' => array('style' => 'width: 100px'),
//		),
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
