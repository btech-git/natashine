<?php
$this->breadcrumbs = array(
	'Invoice'=>array('index'),
	'Create',
);
?>

<h1>Create Invoice</h1>

<?php echo $this->renderPartial('_form', array(
		'invoice'=>$invoice,
        'service'=>$service,
        'error'=>$error
	)); ?>