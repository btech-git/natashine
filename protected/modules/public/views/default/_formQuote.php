<div class="form">

	<?php $form = $this->beginWidget('CActiveForm', array(
		'id'=>'quotation-form',
		'enableAjaxValidation'=>false,
	)); ?>
	<table width="500" border="0">
		<tr>
			<td colspan="2">
				<p class="note"><strong>Personal Details  <span class="required">*</span></strong> </p>
			</td>
		</tr>
		<tr>
			<td>
				<div class="row">
					<?php echo $form->textField($model, 'first_name', array('size'=>60, 'maxlength'=>60)); ?>
					<?php echo CHtml::label('First Name', false); ?>
					<?php echo $form->error($model, 'first_name'); ?>
				</div>
			</td>
			<td>
				<div class="row">
					<?php echo $form->textField($model, 'last_name', array('size'=>60, 'maxlength'=>60)); ?>
					<?php echo CHtml::label('Last Name', false); ?>
					<?php echo $form->error($model, 'last_name'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<p class="note">Address  <span class="required">*</span> </p>
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<div class="row">
					<?php echo $form->textArea($model, 'address_1', array('rows'=>1, 'cols'=>50)); ?>
					<?php echo CHtml::label('Line 1', false); ?>
					<?php echo $form->error($model, 'address_1'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<div class="row">
					<?php echo $form->textArea($model, 'address_2', array('rows'=>1, 'cols'=>50)); ?>
					<?php echo CHtml::label('Line 2', false); ?>
					<?php echo $form->error($model, 'address_2'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td>
				<div class="row">
					<?php echo $form->textField($model, 'city', array('size'=>60, 'maxlength'=>60)); ?>
					<?php echo CHtml::label('City', false); ?>
					<?php echo $form->error($model, 'city'); ?>
				</div>
			</td>
			<td>
				<div class="row">
					<?php echo $form->textField($model, 'state', array('size'=>60, 'maxlength'=>60)); ?>
					<?php echo CHtml::label('State', false); ?>
					<?php echo $form->error($model, 'state'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td>
				<div class="row">
					<?php echo $form->textField($model, 'zip_code'); ?>
					<?php echo CHtml::label('Zip Code', false); ?>
					<?php echo $form->error($model, 'zip_code'); ?>
				</div>
			</td>
			<td>
				<div class="row">
					<?php echo $form->textField($model, 'country', array('size'=>60, 'maxlength'=>60)); ?>
					<?php echo CHtml::label('Country', false); ?>
					<?php echo $form->error($model, 'country'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td>
				<div class="row">
					<p class="note">Phone Number  <span class="required">*</span> </p>
					<?php echo $form->textField($model, 'phone_number', array('size'=>60, 'maxlength'=>60)); ?>
					<?php echo $form->error($model, 'phone_number'); ?>
				</div>
			</td>
			<td>
				<div class="row">
					<p class="note">Email  <span class="required">*</span> </p>
					<?php echo $form->textField($model, 'email', array('size'=>60, 'maxlength'=>60)); ?>
					<?php echo $form->error($model, 'email'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<div class="row">
					<p class="note">Comment  <span class="required">*</span> </p>
					<?php echo $form->textArea($model, 'comment', array('rows'=>6, 'cols'=>50)); ?>
					<?php echo $form->error($model, 'comment'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="2">&nbsp;&nbsp;</td>
		</tr>
	</table>
	
	<div class="row buttons">
		<?php echo CHtml::submitButton('Submit', array('class'=>'button-1')); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->