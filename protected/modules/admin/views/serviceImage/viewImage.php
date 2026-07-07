<?php
$this->breadcrumbs = array(
	'Services'=>array('service/admin'),
	'Upload Image',
);

$this->menu = array(
	array('label'=>'Manage Service', 'url'=>array('service/admin')),
	array('label' => 'Upload Service Image', 'url' => array('serviceImage/create', 'serviceId' => $service->id)),
);
?>
<?php echo CHtml::beginForm(); ?>

<?php foreach ($serviceImages as $i => $serviceImage) : ?>
    <div style="display: inline-block; width: 33%; padding-right: 0px;">

        <?php echo CHtml::image(Yii::app()->request->baseUrl . '/images/service/' . CHtml::value($serviceImage, 'filename'), '', array('style'=>'width:80%;')); ?><br/><br/>

        <?php echo CHtml::activeDropDownList($serviceImage, "[$i]is_inactive", array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
    </div>
<?php endforeach; ?>

<div style="display: table-row;">
	<br/>
    <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
</div>
<?php echo CHtml::endForm(); ?>