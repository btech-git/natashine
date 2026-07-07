<?php
$this->breadcrumbs = array(
	'Quotations'=>array('admin'),
	'Update',
);
?>

<h1>Update Quotation </h1>

<?php echo $this->renderPartial('_form', array('quotation'=>$quotation,
            'service'=>$service,
            'error'=>$error)); ?>