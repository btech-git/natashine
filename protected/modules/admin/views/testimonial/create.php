<?php
$this->breadcrumbs = array(
	'Testimonials'=>array('admin'),
	'Create',
);

$this->menu = array(
	array('label'=>'Manage Testimonial', 'url'=>array('admin')),
);
?>

<h1>Create Testimonial</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>