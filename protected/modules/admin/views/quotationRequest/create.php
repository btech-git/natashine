<?php
$this->breadcrumbs = array(
	'Quotation Requests'=>array('admin'),
	'Create',
);

$this->menu = array(
	array('label'=>'Manage Quotation Request', 'url'=>array('admin')),
);
?>

<h1>Create QuotationRequest</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>