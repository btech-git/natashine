<?php
$this->breadcrumbs = array(
	'Services'=>array('service/admin'),
	'Upload Image',
);

$this->menu = array(
	array('label'=>'Manage Service', 'url'=>array('service/admin')),
);
?>

<?php echo CHtml::beginForm(array(), 'POST', array('enctype' => 'multipart/form-data')); ?>
<div class="container" style="margin-bottom: 20px;">
    <div class="span-12">
        <div class="row">
            <?php echo CHtml::label('Upload Gambar', false); ?>
            <div class="field">
                <?php
                    $this->widget('CMultiFileUpload', array(
                        'model' => $serviceImage->service,
                        'attribute' => 'files',
                        'accept' => 'jpg|jpeg|png|gif',
                        'denied' => 'Only jpg, jpeg, png and gif are allowed',
                        'max' => 10,
                        'remove' => '[x]',
                        'duplicate' => 'Already Selected',
                    ));
                ?>
                <?php echo CHtml::error($serviceImage->service, 'files'); ?>
            </div>
            <div class="clear"></div>
        </div>
    </div>
</div>

<?php echo CHtml::submitButton('Tambah', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>

<?php echo CHtml::endForm(); ?>
