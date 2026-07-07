<?php
$this->breadcrumbs = array(
	'Invoice'=>array('index'),
//	$invoiceFood->id=>array('view', 'id'=>$invoiceFood->id),
	'Update',
);

$this->menu = array(
	array('label'=>'Create Invoice', 'url'=>array('create')),
//	array('label'=>'View Invoice', 'url'=>array('view', 'id'=>$invoiceFood->id)),
	array('label'=>'Manage Invoice', 'url'=>array('index')),
);
?>

<h1>Update Invoice <?php //echo $invoiceFood->id; ?></h1>

<?php echo $this->renderPartial('_form', array(
    'invoiceFood' => $invoiceFood,
)); ?>