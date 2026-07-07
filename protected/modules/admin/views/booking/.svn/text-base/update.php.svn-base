<?php
$this->breadcrumbs = array(
	'Bookings'=>array('admin'),
	'Update',
);

$this->menu = array(
	array('label'=>'Create Booking', 'url'=>array('create')),
	array('label'=>'View Booking', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage Booking', 'url'=>array('admin')),
);
?>

<h1>Update Booking <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array('model'=>$model, 'specificationPackages' => $specificationPackages)); ?>