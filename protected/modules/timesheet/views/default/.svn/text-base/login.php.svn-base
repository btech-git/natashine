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
	
	</br></br>

	<div style="text-align: center; font-weight: bold">
		EMPLOYMENT TIME SHEET
	</div>

	</br>
	
	<div id="input">
		<?php echo $form->labelEx($admin,'code'); ?>
		<?php echo $form->passwordField($admin,'code', array('maxLength' => 4)); ?>
		<?php echo $form->error($admin,'code'); ?>
	</div>
	</br></br>
	<div><?php echo CHtml::submitButton('Login'); ?></div>

	<?php $this->endWidget(); ?>
</div>