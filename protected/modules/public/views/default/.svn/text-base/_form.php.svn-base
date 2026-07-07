<?php
$linkScript = '';
foreach ($specificationPackages as $specificationPackage)
{
	$linkScript .= '$("#check_'.$specificationPackage->id.'").click(function(){ checkSpecs(true, specs['.$specificationPackage->id.']); return false; });';
	$linkScript .= '$("#uncheck_'.$specificationPackage->id.'").click(function(){ checkSpecs(false, specs['.$specificationPackage->id.']); return false; });';
}

Yii::app()->clientScript->registerScript('specifications', '
	$("#'.CHtml::activeId($model, 'home_clean_id').'").change(function() {
		if ($("input[type=\'radio\']:checked", this).val() == 4)
			$("#specs").show();
		else
			$("#specs").hide();
	});
	
	var specs = ' . $this->getSpecsJson($specificationPackages) . ';
		
	function checkSpecs(check, ids)
	{
		if (check)
		{
			for (var i = 0; i < ids.length; i++)
			{
				$("#Booking_specs_" + ids[i]).attr("checked", true);
			}
		}
		else
		{
			for (var i = 0; i < ids.length; i++)
			{
				$("#Booking_specs_" + ids[i]).removeAttr("checked");
			}
		}
	}
	
	' . $linkScript . '
');
?>
<div class="form">
	<?php echo CHtml::beginForm(); ?>
	<table width="650" border="0">
		<tr>
			<td colspan="2">
				<div class="row">
					<p class="note"><strong>Home Cleaning Service Package  <span class="required">*</span></strong> </p>
					<?php echo CHtml::error($model, 'home_clean_id'); ?>
					<?php echo CHtml::activeRadioButtonList($model, 'home_clean_id', CHtml::listData(HomeClean::model()->findAll(), 'id', 'name'),array('separator'=>';<br/>', 'labelOptions'=>array('style'=>'display:inline')));?>
				</div>
			</td>
		</tr>
		<tr id="specs" style="display: none">
			<td colspan="4">
				<div class="row">
					<fieldset style="width: 100%">
						<legend>
							<span style="font-weight: bold; text-transform: uppercase">Specifications</span>
						</legend>
							Please 'tick/√' on the services that suit you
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
			</td>
		</tr>
	</table>
	<table width="650" border="0">
		<tr>
			<td colspan="2">
				<div class="row">
					<p class="note"><strong>Frequency of cleaning  <span class="required">*</span></strong> </p>
					<?php echo CHtml::error($model, 'membership_id'); ?>
					<?php echo CHtml::activeRadioButtonList($model, 'membership_id', CHtml::listData(Membership::model()->findAll(), 'id', 'name'), array(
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
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<div class="row">
					<p class="note"><strong>Carpet Clean Requirement  <span class="required">*</span></strong> </p>
					<?php echo CHtml::error($model, 'carpet_clean'); ?>
					<?php echo CHtml::activeRadioButtonList($model, 'carpet_clean',
							array(  0 => 'Yes',
									1 => 'No', ),
							array('separator'=>'<br/>', 'labelOptions'=>array('style'=>'display:inline')));?>
				</div>
			</td>
		</tr>
		<tr>
			<td>
				<div class="row">
					<p class="note"><strong>No. of bedrooms  <span class="required">*</span></strong> </p>
					<?php echo CHtml::activeDropDownList($model, 'bedroom_quantity', array(  0 =>'Choose Bedroom size' ,1 => '1', 2 => '2', 3 => '3', 4 => '4', 5 => '5+')); ?>
					<?php echo CHtml::error($model, 'bedroom_quantity'); ?>
				</div>
			</td>
			<td>
				<div class="row">
					<p class="note"><strong>No. of bathrooms  <span class="required">*</span></strong> </p>
					<?php echo CHtml::activeDropDownList($model, 'bathroom_quantity', array(  0 =>'Choose Bathroom size', 1 => '1', 2 => '2', 3 => '3', 4 => '4+')); ?>
					<?php echo CHtml::error($model, 'bathroom_quantity'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="2"><p class="note">Personal Details  : </p></td>
		</tr>
		<tr>
			<td>
				<div class="row">
					<?php echo CHtml::activeLabelEx($model, 'first_name'); ?>
				</div>
			</td>
			<td>
				<div class="row">
					<?php echo CHtml::activeTextField($model, 'first_name'); ?>
					<?php echo CHtml::error($model, 'first_name'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td>
				<div class="row">
					<?php echo CHtml::activeLabelEx($model, 'last_name'); ?>
				</div>
			</td>
			<td>
				<div class="row">
					<?php echo CHtml::activeTextField($model, 'last_name'); ?>
					<?php echo CHtml::error($model, 'last_name'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td>
				<div class="row">
					<?php echo CHtml::activeLabelEx($model, 'gender'); ?>
				</div>
			</td>
			<td>
				<div class="row">
					<?php echo CHtml::activeRadioButtonList($model, 'gender',
						array(  0 => 'Male',
								1 => 'Female', ),
						array('separator'=>'&nbsp;&nbsp;', 'labelOptions'=>array('style'=>'display:inline')));
					?>
					<?php echo CHtml::error($model, 'gender'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td>
				<div class="row">
					<?php echo CHtml::activeLabelEx($model, 'address'); ?>
				</div>
			</td>
			<td>
				<div class="row">
					<?php echo CHtml::activeTextArea($model, 'address', array('rows'=>6, 'cols'=>10,'class'=>'text-area-1')); ?>
					<?php echo CHtml::error($model, 'address'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td>
				<div class="row">
					<?php echo CHtml::activeLabelEx($model, 'city'); ?>
				</div>
			</td>
			<td>
				<div class="row">
					<?php echo CHtml::activeTextField($model, 'city'); ?>
					<?php echo CHtml::error($model, 'city'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td>
				<div class="row">
					<?php echo CHtml::activeLabelEx($model, 'state'); ?>
				</div>
			</td>
			<td>
				<div class="row">
					<?php echo CHtml::activeTextField($model, 'state'); ?>
					<?php echo CHtml::error($model, 'state'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td>
				<div class="row">
					<?php echo CHtml::activeLabelEx($model, 'post_code'); ?>
				</div>
			</td>
			<td>
				<div class="row">
					<?php echo CHtml::activeTextField($model, 'post_code'); ?>
					<?php echo CHtml::error($model, 'post_code'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td><div class="row"><?php echo CHtml::activeLabelEx($model, 'country_id'); ?></div></td>
			<td>
				<div class="row">
					<?php echo CHtml::activeDropDownList($model, 'country_id', CHtml::listData(Country::model()->findAll(), 'id', 'name')); ?>
					<?php echo CHtml::error($model, 'country_id'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td>
				<div class="row">
					<?php echo CHtml::Label('Home Telephone No.', false); ?>
				</div>
			</td>
			<td>
				<div class="row">
					<?php echo CHtml::activeTextField($model, 'home_phone'); ?>
					<?php echo CHtml::error($model, 'home_phone'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td>
				<div class="row">
					<?php echo CHtml::Label('Mobile No.', false); ?>
				</div>
			</td>
			<td>
				<div class="row">
					<?php echo CHtml::activeTextField($model, 'mobile_phone'); ?>
					<?php echo CHtml::error($model, 'mobile_phone'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td>
				<div class="row">
					<?php echo CHtml::activeLabelEx($model, 'email'); ?>
				</div>
			</td>
			<td>
				<div class="row">
					<?php echo CHtml::activeTextField($model, 'email'); ?>
					<?php echo CHtml::error($model, 'email'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td><div class="row"><?php echo CHtml::activeLabelEx($model, 'contact_method'); ?></div></td>
			<td><?php echo CHtml::activeRadioButtonList($model, 'contact_method',
					array(  0 => 'Telephone',
							1 => 'Email', 
							2 => 'SMS'),
					array('separator'=>' ', 'labelOptions'=>array('style'=>'display:inline'), 
				));
				?>
				<?php echo CHtml::error($model, 'contact_method'); ?>
			</td>
		</tr>
		<tr>
			<td colspan="2"><?php echo CHtml::CheckBox('Agreement');?>&nbsp;&nbsp;I have read, understood and agree to 
				<?php echo CHtml::link('the terms & conditions', array('default/termsconditions')); ?> of service
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<div class="row buttons">
					<?php echo CHtml::submitButton('Submit', array('class'=>'button-1')); ?>
				</div>
			</td>
		</tr>
	</table>
</div>

<?php echo CHtml::endForm(); ?>
</div><!-- form -->
