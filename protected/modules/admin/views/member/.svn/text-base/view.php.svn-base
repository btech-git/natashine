<?php
$this->breadcrumbs = array(
	'Members'=>array('admin'),
	$model->id,
);

$this->menu = array(
	array('label'=>'Create Member', 'url'=>array('create')),
	array('label'=>'Update Member', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage Member', 'url'=>array('admin')),
	array('label'=>'Member Referral', 'url'=>array('hierarchy', 'id'=>$model->id)),
);
?>

<h1>View Member #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
//		'updated_time',
		array(
			'label'=>'Identity Number #',
			'value'=>$model->getCodeNumber(),
		),
		'first_name',
		'last_name',
		'address',
		'city',
		'phone',
		'fax',
		'email',
		array(
			'label'=>'Referal',
			'value'=>($model->member !== null) ? $model->member->name : '',
		),
		array(
			'label'=>'Last Edited',
			'value'=>Yii::app()->dateFormatter->formatDateTime($model->updated_time, 'full', null),
		),
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>
