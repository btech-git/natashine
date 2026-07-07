<?php
$this->breadcrumbs = array(
	'Quotations'=>array('admin'),
	'Create',
);
?>

<h1>Create Quotation</h1>

<?php echo $this->renderPartial('_form', array(
		'quotation'=>$quotation,
        'service'=>$service,
        'error'=>$error
	)); ?>