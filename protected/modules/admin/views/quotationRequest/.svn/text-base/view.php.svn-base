<?php
$this->breadcrumbs = array(
	'Quotation Requests'=>array('admin'),
	$model->id,
);

$this->menu = array(
	array('label'=>'Create QuotationRequest', 'url'=>array('create')),
	array('label'=>'Update QuotationRequest', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage QuotationRequest', 'url'=>array('admin')),
);
?>

<h1>View QuotationRequest #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		array(
			'label'=>'Date',
			'value'=>Yii::app()->dateFormatter->format("d MMMM yyyy", $model->date),
		),
		'first_name',
		'last_name',
		'address_1',
		'address_2',
		'city',
		'state',
		'zip_code',
		'country',
		'phone_number',
		'email',
		'comment',
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>
