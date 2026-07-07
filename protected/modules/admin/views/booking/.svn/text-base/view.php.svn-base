<?php
$this->breadcrumbs = array(
	'Bookings'=>array('index'),
	$model->id,
);

$this->menu = array(
	array('label'=>'Create Booking', 'url'=>array('create')),
	array('label'=>'Update Booking', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage Booking', 'url'=>array('admin')),
);
?>

<h1>View Booking #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'date',
		array(
			'label'=>'Type',
			'value'=>$model->statusType,
			),
		'requirement',
		array(
			'label'=>'Carpet Clean',
			'value'=>$model->statusCarpetClean,
		),
		'bedroom_quantity',
		'bathroom_quantity',
		'job_start_date',
		'job_start_time',
		'total_hour',
		'first_name',
		'last_name',
		array(
			'label'=>'Gender',
			'value'=>$model->statusGender,
		),
		'address',
		'city',
		'state',
		'post_code',
		'home_phone',
		'mobile_phone',
		'email',
		array(
			'label'=>'Contact Method',
			'value'=>$model->statusContact,
		),
		array(
			'label' => 'Country',
			'value' => $model->country->name,
		),
		array(
			'label' => 'Home Clean',
			'value' => $model->homeClean->name,
		),
		array(
			'label' => 'Membership',
			'value' => $model->membership->info,
		),
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>
<br/>
<div>
	<h2>Specifications</h2>
	<div style="margin-top: 0px;">
		<font color="#993300" face="Courier New" size="3">
			<?php $lastId = 0; ?>
			<?php foreach ($bookingSpecifications as $bookingSpecification): ?>
				<?php $currentId = CHtml::value($bookingSpecification, 'specification.specification_package_id'); ?>
				<?php if ($lastId !== $currentId): ?>
					<div style="font-weight: bold; padding: 5px 0 5px 0; "><?php echo CHtml::value($bookingSpecification, 'specification.specificationPackage.name'); ?></div>
				<?php endif; ?>
					<ul style="width: 30%; display: inline-block; ">	
						<li style="list-style: circle; color: #555;"><?php echo CHtml::value($bookingSpecification, 'specification.name'); ?></li>
					</ul>
				<?php $lastId = $currentId; ?>
			<?php endforeach; ?>
		</font>
	</div>
</div>
