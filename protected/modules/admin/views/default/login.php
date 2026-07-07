<div id="container">
	<?php $form=$this->beginWidget('CActiveForm', array(
		'id'=>'login-form',
		'enableClientValidation'=>true,
		'clientOptions'=>array(
			'validateOnSubmit'=>true,
		),
	)); ?>
						
		<h1>C3N-Natashine</h1>
		<?php echo CHtml::link(CHtml::image(Yii::app()->request->baseUrl.'/images/logo.jpg', 'logo', array('id'=>'logo','width'=>'115px')), array('default/index')); ?>
		
		<div id="input">
			<?php echo $form->labelEx($admin,'username'); ?>
			<?php echo $form->textField($admin,'username'); ?>
			<?php echo $form->error($admin,'username'); ?>
		</div>
		<div id="input">
			<?php echo $form->labelEx($admin,'password'); ?>
			<?php echo $form->passwordField($admin,'password'); ?>
			<?php echo $form->error($admin,'password'); ?>
		</div>	
		<div id="checkbox">
			<?php echo $form->checkBox($admin,'rememberMe'); ?>
			<?php echo $form->label($admin,'rememberMe'); ?>
		</div>
			<?php echo CHtml::submitButton('Login'); ?>

	<?php $this->endWidget(); ?>
</div>