<?php
$this->breadcrumbs = array(
	'Quotations'=>array('admin'),
	$quotationHeader->id,
);
?>

<h1>View Quotation # <?php echo $quotationHeader->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
		'data'=>$quotationHeader,
		'attributes'=>array(
			array(
				'label'=>'Quoatation #',
				'value'=>$quotationHeader->getCodeNumber(QuotationHeader::CN_CONSTANT),
			),
			array(
				'label'=>'Date',
				'value'=>Yii::app()->dateFormatter->format("d MMMM yyyy", $quotationHeader->date),
			),
			array(
				'label'=>'Valid Date',
				'value'=>Yii::app()->dateFormatter->format("d MMMM yyyy", $quotationHeader->valid_date),
			),
			array(
				'label'=>'Name',
				'value'=>$quotationHeader->name,
			),
			array(
				'label'=>'Company Name',
				'value'=>$quotationHeader->company,
			),
			array(
				'label'=>'Address',
				'value'=>$quotationHeader->address,
			),
			array(
				'label'=>'Zip Code',
				'value'=>$quotationHeader->zip_code,
			),
			array(
				'label'=>'Phone',
				'value'=>$quotationHeader->phone,
			),
			array(
				'label'=>'Mobile Phone',
				'value'=>$quotationHeader->mobile,
			),
		),
	)); ?>

	<?php $this->widget('zii.widgets.grid.CGridView', array(
		'id'=>'expense-detail-grid',
		'dataProvider'=>new CArrayDataProvider($quotationHeader->quotationDetails),
		'pager' => array('cssFile' => Yii::app()->baseUrl . '/css/main.css'),
		'cssFile' => Yii::app()->baseUrl . '/css/main.css',
		'columns'=>array(
//			array(
//				'header'=>'Service',
//				'value'=>'$data->service->name',
//			),
//			array(
//				'header'=>'Category',
//				'value'=>'$data->service->serviceCategory->name',
//			),
			array(
			'header'=>'Services Provided',
			'value'=>'$data->memo',
			),
			array(
				'header'=>'Jumlah',
				'value'=>'number_format($data->amount, 2)',
				'htmlOptions'=>array(
					'style'=>'text-align: right',
				),
			),
		),
	)); ?>

	<div id="link">
		<?php echo CHtml::link('Create', array('create')); ?>
		<?php echo CHtml::link('Manage', array('admin')); ?>
		<?php echo CHtml::link('Print', array('memo', 'id'=>$quotationHeader->id), array('target'=>'_blank')); ?>
	</div>