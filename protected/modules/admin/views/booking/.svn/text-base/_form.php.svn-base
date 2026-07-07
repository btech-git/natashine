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
	'id'=>'booking-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>
	<fieldset id="fieldset"><legend>Your Inquiry</legend>
		<div class="row">
			<?php echo CHtml::label('Tanggal', false); ?>
			<?php
			$this->widget('zii.widgets.jui.CJuiDatePicker', array(
				'model' => $model,
				'attribute' => 'date',
				// additional javascript options for the date picker plugin
				'options' => array(
					'dateFormat' => 'yy-mm-dd',
				),
				'htmlOptions' => array(
					'readonly' => true,
				),
			));
			?>
			<?php echo CHtml::error($model, 'date'); ?>
		</div>
	</fieldset>	
	
	<fieldset id="fieldset"><legend>Home Cleaning Requirement</legend>
		<div class="row">
			<?php echo CHtml::label('Home Cleaning Service Package', false); ?>
			<?php echo CHtml::activeRadioButtonList($model, 'home_clean_id', CHtml::listData(HomeClean::model()->findAll(), 'id', 'name'),array('separator'=>'<br/>', 'labelOptions'=>array('style'=>'display:inline')));?>
			<?php echo CHtml::error($model, 'home_clean_id'); ?>
		</div>
		<div class="clear"></div>
		<div class="row">
			<?php echo $form->labelEx($model, 'requirement'); ?>
			<?php echo $form->textArea($model, 'requirement', array('rows'=>6, 'cols'=>60)); ?>
			<?php echo $form->error($model, 'requirement'); ?>
		</div>
		
		<div class="row">
			<?php echo $form->labelEx($model, 'carpet_clean'); ?>
			<?php echo $form->radioButtonList($model, 'carpet_clean',
				array(  0 => 'Yes',
						1 => 'No', ),
				array('separator'=>'<br/>', 'labelOptions'=>array('style'=>'display:inline'), 
			));
			?>
			<?php echo $form->error($model, 'carpet_clean'); ?>
		</div>
	</fieldset>
	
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
	
	<fieldset id="fieldset"><legend>Property Size</legend>
		<div class="row">
			<?php echo $form->labelEx($model, 'bedroom_quantity'); ?>
			<?php echo $form->textField($model, 'bedroom_quantity', array('size'=>3)); ?>
			<?php echo $form->error($model, 'bedroom_quantity'); ?>
		</div>

		<div class="row">
			<?php echo $form->labelEx($model, 'bathroom_quantity'); ?>
			<?php echo $form->textField($model, 'bathroom_quantity', array('size'=>3)); ?>
			<?php echo $form->error($model, 'bathroom_quantity'); ?>
		</div>
	</fieldset>
	<fieldset id="fieldset">
		<legend>Date / Time Schedule</legend>
		<div class="row">
			<?php echo $form->labelEx($model, 'membership_id'); ?>
			<?php echo CHtml::activeRadioButtonList($model, 'membership_id', CHtml::listData(Membership::model()->findAll(), 'id','info'), array(
				'labelOptions'=>array('style'=>'display:inline'),
				'separator'=>'<br/>',
				'onchange'=>CHtml::ajax(array(
					'type'=>'POST',
					'dataType'=>'JSON',
					'url'=>CController::createUrl('ajaxJsonAnnum'),
					'success'=>'function(data) {
						$("#annum").html(data.annum);	
					}',
				)),
			)); ?>
			<?php echo $form->error($model, 'membership_id'); ?>
		</div>
		<div class="clear"></div>

		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'price'); ?>
			<?php echo CHtml::activeTextField($model, 'price', array(
				'onchange'=>CHtml::ajax(array(
					'type'=>'POST',
					'dataType'=>'JSON',
					'url'=>CController::createUrl('ajaxJsonAnnum'),
					'success'=>'function(data) {
						$("#annum").html(data.annum);	
					}',
				)),
			)); ?>
			<?php echo CHtml::error($model, 'price'); ?>
		</div>
			
		<div class="row">
			<?php echo CHtml::label('Annum', ''); ?>
			<span id="annum">
				<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'annum'))); ?>
			</span>
		</div>
		<div class="clear"></div>
		<div class="row">
			<?php echo $form->labelEx($model, 'job_start_time'); ?>
			<?php
				Yii::import('application.extensions.CJuiDateTimePicker.CJuiDateTimePicker');
				$this->widget('CJuiDateTimePicker',array(
				'model'=>$model,
				'attribute'=>'job_start_time',
				'mode'=>'time' ,
				'language'=>'en_us',

				'options'=>array(
					'showAnim'=>'fold',
					'dateFormat'=>'yy-mm-dd',
					//'onkeypress'=>"js:nn()"
				),

				'htmlOptions'=>array(
					'class'=>'text small'
					), 

				));
			?>
			<?php echo $form->error($model, 'job_start_time'); ?>
		</div>
		
		<div class="row">
			<?php echo $form->labelEx($model, 'job_start_date'); ?>
			<?php
			$this->widget('zii.widgets.jui.CJuiDatePicker', array(
				'model' => $model,
				'attribute' => 'job_start_date',
				// additional javascript options for the date picker plugin
				'options' => array(
					'dateFormat' => 'yy-mm-dd',
				),
				'htmlOptions' => array(
					'readonly' => true,
				),
			));
			?>
			<?php echo CHtml::error($model, 'job_start_date'); ?>
		</div>

		<div class="row">
			<?php echo $form->labelEx($model, 'total_hour'); ?>
			<?php echo $form->textField($model, 'total_hour'); ?>
			<?php echo $form->error($model, 'total_hour'); ?>
		</div>
	</fieldset>
	
	<fieldset id="fieldset"><legend>Personal Details</legend>
		<div class="row">
			<?php echo $form->labelEx($model, 'first_name'); ?>
			<?php echo $form->textField($model, 'first_name'); ?>
			<?php echo $form->error($model, 'first_name'); ?>
		</div>

		<div class="row">
			<?php echo $form->labelEx($model, 'last_name'); ?>
			<?php echo $form->textField($model, 'last_name'); ?>
			<?php echo $form->error($model, 'last_name'); ?>
		</div>

		<div class="row">
			<?php echo $form->labelEx($model, 'gender'); ?>
			<?php echo $form->radioButtonList($model, 'gender',
						array(  0 => 'Male',
								1 => 'Female', ),
						array('separator'=>'&nbsp;&nbsp;', 'labelOptions'=>array('style'=>'display:inline'), 
					));
			?>
			<?php echo $form->error($model, 'gender'); ?>
		</div>
	</fieldset>
	<fieldset id="fieldset"><legend>Contact Details</legend>
		<div class="row">
			<?php echo $form->labelEx($model, 'address'); ?>
			<?php echo $form->textArea($model, 'address', array('rows'=>6, 'cols'=>30)); ?>
			<?php echo $form->error($model, 'address'); ?>
		</div>

		<div class="row">
			<?php echo $form->labelEx($model, 'city'); ?>
			<?php echo $form->textField($model, 'city'); ?>
			<?php echo $form->error($model, 'city'); ?>
		</div>

		<div class="row">
			<?php echo $form->labelEx($model, 'state'); ?>
			<?php echo $form->textField($model, 'state'); ?>
			<?php echo $form->error($model, 'state'); ?>
		</div>

		<div class="row">
			<?php echo $form->labelEx($model, 'post_code'); ?>
			<?php echo $form->textField($model, 'post_code'); ?>
			<?php echo $form->error($model, 'post_code'); ?>
		</div>

		<div class="row">
			<?php echo $form->labelEx($model, 'home_phone'); ?>
			<?php echo $form->textField($model, 'home_phone'); ?>
			<?php echo $form->error($model, 'home_phone'); ?>
		</div>

		<div class="row">
			<?php echo $form->labelEx($model, 'mobile_phone'); ?>
			<?php echo $form->textField($model, 'mobile_phone'); ?>
			<?php echo $form->error($model, 'mobile_phone'); ?>
		</div>

		<div class="row">
			<?php echo $form->labelEx($model, 'email'); ?>
			<?php echo $form->textField($model, 'email'); ?>
			<?php echo $form->error($model, 'email'); ?>
		</div>

		<div class="row">
			<?php echo $form->labelEx($model, 'contact_method'); ?>
			<?php echo $form->radioButtonList($model, 'contact_method',
						array(  0 => 'Telephone',
								1 => 'Email', ),
						array('separator'=>' ', 'labelOptions'=>array('style'=>'display:inline'), 
					));
			?>
			<?php echo $form->error($model, 'contact_method'); ?>
		</div>
		<div class="clear"></div>
		<div class="row">
			<?php echo $form->labelEx($model, 'country_id'); ?>
			<?php echo CHtml::activeDropDownList($model, 'country_id', CHtml::listData(Country::model()->findAll(), 'id', 'name')); ?>
			<?php echo $form->error($model, 'country_id'); ?>
		</div>
	</fieldset>
	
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