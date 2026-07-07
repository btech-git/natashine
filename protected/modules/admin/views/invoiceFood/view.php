<?php
$this->breadcrumbs = array(
	'Invoice'=>array('index'),
	$invoiceFoodHeader->id,
);
?>

<h1>View Invoice # <?php echo $invoiceFoodHeader->id; ?></h1>

<?php if(Yii::app()->user->hasFlash('email')): ?>

<div class="flash-success">
	<?php echo Yii::app()->user->getFlash('email'); ?>
</div>

<?php endif; ?>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$invoiceFoodHeader,
	'attributes'=>array(
		array(
			'label'=>'Invoice #',
			'value'=>$invoiceFoodHeader->getCodeNumber(InvoiceFoodHeader::CN_CONSTANT),
		),
		array(
			'label'=>'Date',
			'value'=>Yii::app()->dateFormatter->format("d MMMM yyyy", $invoiceFoodHeader->date),
		),
		array(
			'label'=>'Name',
			'value'=>$invoiceFoodHeader->name,
		),
		array(
			'label'=>'Address',
			'value'=>$invoiceFoodHeader->address,
		),
		array(
			'label'=>'Zip Code',
			'value'=>$invoiceFoodHeader->zip_code,
		),
		array(
			'label'=>'Phone',
			'value'=>$invoiceFoodHeader->phone,
		),
		'email',
		array(
			'label'=>'Mobile Phone',
			'value'=>$invoiceFoodHeader->mobile,
		),
		array(
			'label'=>'Bank',
			'value'=>$invoiceFoodHeader->bank->info,
		),
		array(
			'label'=>'Note',
			'value'=>$invoiceFoodHeader->note,
		),
	),
)); ?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'expense-detail-grid',
	'dataProvider'=>new CArrayDataProvider($invoiceFoodHeader->invoiceFoodDetails),
	'pager' => array('cssFile' => Yii::app()->baseUrl . '/css/main.css'),
	'cssFile' => Yii::app()->baseUrl . '/css/main.css',
	'columns'=>array(
		array(
			'header'=>'Item Name',
			'value'=>'$data->item_name',
		),
		array(
			'header'=>'Quantity',
			'value'=>'number_format($data->quantity, 0)',
			'htmlOptions'=>array(
				'style'=>'text-align: center',
			),
		),
		array(
			'header'=>'Unit Price',
			'value'=>'number_format($data->unit_price, 4)',
			'htmlOptions'=>array(
				'style'=>'text-align: right',
			),
		),
		array(
			'header'=>'Total',
			'value'=>'number_format($data->total, 4)',
			'htmlOptions'=>array(
				'style'=>'text-align: right',
			),
		),
		
	),
)); ?>

<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
	<?php echo CHtml::link('Manage', array('index')); ?>
	<?php echo CHtml::link('Print', array('memo', 'id'=>$invoiceFoodHeader->id), array('target'=>'_blank')); ?>
	<?php echo CHtml::link('Send Email', array('email', 'id'=>$invoiceFoodHeader->id)); ?>
	<?php //echo CHtml::link('Show Pdf', array('pdf', 'id'=>$invoiceFoodHeader->id)); ?>
</div>