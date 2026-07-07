<div class="block-7">
	<?php $this->beginWidget('CHtmlPurifier');?>
		<span class="wsite-text-2"><?php echo CHtml::value($content, 'description'); ?></span>
	<?php $this->endWidget(); ?>
	<?php if(Yii::app()->user->hasFlash('contact')): ?>

	<div class="flash-success">
		<?php echo Yii::app()->user->getFlash('contact'); ?>
	</div>

	<?php else: ?>
	<div class="form">
	<?php $form=$this->beginWidget('CActiveForm', array(
		'id'=>'contact-form',
		'enableClientValidation'=>true,
		'clientOptions'=>array(
			'validateOnSubmit'=>true,
		),
	)); ?>
	<br/>
	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>
	<table width="500" border="0">
		<tr>
			<td>
				<div class="row">
					<?php echo $form->labelEx($model,'first_name'); ?>
					<?php echo $form->textField($model,'first_name'); ?>
					<?php echo $form->error($model,'first_name'); ?>
				</div>
			</td>
			<td>
				<div class="row">
					<?php echo $form->labelEx($model,'last_name'); ?>
					<?php echo $form->textField($model,'last_name'); ?>
					<?php echo $form->error($model,'last_name'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td>
				<div class="row">
					<?php echo $form->labelEx($model,'email'); ?>
					<?php echo $form->textField($model,'email'); ?>
					<?php echo $form->error($model,'email'); ?>
				</div>
			</td>
			<td>
				<div class="row">
					<?php echo $form->labelEx($model,'subject'); ?>
					<?php echo $form->textField($model,'subject',array('size'=>60,'maxlength'=>128)); ?>
					<?php echo $form->error($model,'subject'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<div class="row">
					<?php echo $form->labelEx($model,'body'); ?>
					<?php echo $form->textArea($model,'body',array('rows'=>6, 'cols'=>50)); ?>
					<?php echo $form->error($model,'body'); ?>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<?php if(CCaptcha::checkRequirements()): ?>
				<div class="row">
					<?php echo $form->labelEx($model,'verifyCode'); ?>
					<div><?php $this->widget('CCaptcha'); ?><?php echo $form->textField($model,'verifyCode'); ?></div>
					<div class="hint">Please enter the letters as they are shown in the image above.<br/>Letters are not case-sensitive.</div>
					<?php echo $form->error($model,'verifyCode'); ?>
				</div>
				<?php endif; ?>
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
	<?php $this->endWidget(); ?>
	</div>		
</div>
<?php endif; ?>


