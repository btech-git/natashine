<?php
$this->breadcrumbs = array(
	'Invoice'=>array('index'),
	$invoiceHeader->id,
);
?>

<h1>View Invoice # <?php echo $invoiceHeader->id; ?></h1>

<?php if(Yii::app()->user->hasFlash('email')): ?>

<div class="flash-success">
	<?php echo Yii::app()->user->getFlash('email'); ?>
</div>

<?php endif; ?>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$invoiceHeader,
	'attributes'=>array(
		array(
			'label'=>'Invoice #',
			'value'=>$invoiceHeader->getCodeNumber(InvoiceHeader::CN_CONSTANT),
		),
		array(
			'label'=>'Date',
			'value'=>Yii::app()->dateFormatter->format("d MMMM yyyy", $invoiceHeader->date),
		),
		array(
			'label'=>'Name',
			'value'=>$invoiceHeader->name,
		),
		array(
			'label'=>'Address',
			'value'=>$invoiceHeader->address,
		),
		array(
			'label'=>'Zip Code',
			'value'=>$invoiceHeader->zip_code,
		),
		array(
			'label'=>'Phone',
			'value'=>$invoiceHeader->phone,
		),
		'email',
		array(
			'label'=>'Mobile Phone',
			'value'=>$invoiceHeader->mobile,
		),
		array(
			'label'=>'Bank',
			'value'=>$invoiceHeader->bank->info,
		),
		array(
			'label'=>'Note',
			'value'=>$invoiceHeader->note,
		),
		array(
			'label'=>'Payment Status',
			'value'=>$invoiceHeader->statusInvoice,
		),
	),
)); ?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'expense-detail-grid',
	'dataProvider'=>new CArrayDataProvider($invoiceHeader->invoiceDetails),
	'pager' => array('cssFile' => Yii::app()->baseUrl . '/css/main.css'),
	'cssFile' => Yii::app()->baseUrl . '/css/main.css',
	'columns'=>array(
		array(
			'header'=>'Services Provided',
			'value'=>'$data->memo',
		),
		array(
			'header'=>'Amount',
			'value'=>'number_format($data->amount, 2)',
			'htmlOptions'=>array(
				'style'=>'text-align: right',
			),
		),
		
	),
)); ?>

<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
	<?php echo CHtml::link('Manage', array('index')); ?>
	<?php echo CHtml::link('Print', array('memo', 'id'=>$invoiceHeader->id), array('target'=>'_blank')); ?>
	<?php echo CHtml::link('Send Email', array('email', 'id'=>$invoiceHeader->id)); ?>
	<?php echo CHtml::link('Show Pdf', array('pdf', 'id'=>$invoiceHeader->id)); ?>
</div>