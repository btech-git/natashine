<?php
$linkScript = '';
foreach ($specificationPackages as $specificationPackage)
{
	$linkScript .= '$("#check_'.$specificationPackage->id.'").click(function(){ checkSpecs(true, specs['.$specificationPackage->id.']); return false; });';
	$linkScript .= '$("#uncheck_'.$specificationPackage->id.'").click(function(){ checkSpecs(false, specs['.$specificationPackage->id.']); return false; });';
}

Yii::app()->clientScript->registerScript('specifications', '
	var specs = ' . $this->getSpecsJson($specificationPackages) . ';
		
	function checkSpecs(check, ids)
	{
		if (check)
		{
			for (var i = 0; i < ids.length; i++)
			{
				$("#Service_specs_" + ids[i]).attr("checked", true);
			}
		}
		else
		{
			for (var i = 0; i < ids.length; i++)
			{
				$("#Service_specs_" + ids[i]).removeAttr("checked");
			}
		}
	}
	
	' . $linkScript . '
');
?>

<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'service-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>
	
	<div class="row">
		<?php echo $form->labelEx($model, 'service_category_id'); ?>
		<?php echo CHtml::activeDropDownList($model, 'service_category_id', CHtml::listData(ServiceCategory::model()->findAll(), 'id', 'name')); ?>
		<?php echo $form->error($model, 'service_category_id'); ?>
	</div>
	
	<div class="row">
		<?php echo $form->labelEx($model, 'name'); ?>
		<?php echo $form->textField($model, 'name', array('size'=>20, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'name'); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('Description', false); ?><br/><br/>
		<?php $this->widget('ext.cleditor.ECLEditor', array('model'=>$model, 'attribute'=>'description', 'options' => array('width' => 650, 'height' => 300))); ?>
		<?php echo CHtml::error($model, 'description'); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('Description', false); ?><br/><br/>
		<?php $this->widget('ext.cleditor.ECLEditor', array('model'=>$model, 'attribute'=>'description_sub', 'options' => array('width' => 650, 'height' => 300))); ?>
		<?php echo CHtml::error($model, 'description_sub'); ?>
	</div>
	
	<div class="row">
        <fieldset style="width: 100%">
            <legend>
				<span style="font-weight: bold; text-transform: uppercase">Specifications</span>
			</legend>
            <?php foreach ($specificationPackages as $specificationPackage): ?>
				<div style="width: 49%; display: inline-block; font-weight: bold">
					<?php echo $specificationPackage->name; ?>
				</div>
				<div style="width: 49%; display: inline-block; text-align: right">
					<?php echo CHtml::link('Check All', '#', array('id' => 'check_' . $specificationPackage->id)); ?>
					<?php echo CHtml::link('Uncheck All', '#', array('id' => 'uncheck_' . $specificationPackage->id)); ?>
				</div>
				<hr />
				<?php foreach ($specificationPackage->specifications as $specification): ?>
					<div style="width: 49%; display: inline-block; vertical-align: top">
						<div style="display: table-cell; padding-right: 4px"><?php echo CHtml::activeCheckBox($model, "specs[$specification->id]"); ?></div>
						<div style="display: table-cell; padding-left: 4px"><?php echo CHtml::label(CHtml::encode($specification->name), CHtml::activeId($model, "specs[$specification->id]"), array('style' => 'display: inline')); ?></div>
					</div>
				<?php endforeach; ?>
				<br /><br />
			<?php endforeach; ?>
        </fieldset>
    </div>

	<div class="row">
		<?php echo $form->labelEx($model, 'is_inactive'); ?>
		<?php echo $form->dropDownList($model,'is_inactive', array(ActiveRecord::ACTIVE => ActiveRecord::ACTIVE_LITERAL, ActiveRecord::INACTIVE => ActiveRecord::INACTIVE_LITERAL)); ?>
		<?php echo $form->error($model, 'is_inactive'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->