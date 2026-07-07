
<div class="form">
    <?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'member-form',
	'enableClientValidation'=>true,
	'clientOptions'=>array(
		'validateOnSubmit'=>true,
	),
)); ?>

    <div class="page-content">
        <div class="wrapper">
            <p class="title">Member Login</p>
        </div>
    </div>

    <div class="line"></div>
	
	<br/>
	
	<div class="page-content">
		<?php echo $form->labelEx($member, 'username'); ?>
		<?php echo $form->textField($member, 'username', array('size' => 30, 'maxlength' => 60)); ?>
		<?php echo $form->error($member, 'username'); ?>
	</div>

	<div class="page-content">
		<?php echo $form->labelEx($member, 'password'); ?>
		<?php echo $form->passwordField($member, 'password', array('size' => 30, 'maxlength' => 60)); ?>
		<?php echo $form->error($member, 'password'); ?>
	</div>

	<div class="page-content" style="font-size: 11px; font-style: italic; padding-bottom: 10px;">
		<?php echo CHtml::link('Forgot Password?', array('member/forgot')); ?> 
	</div>
	<div class="page-content">
		<?php echo CHtml::submitButton('Login'); ?>
	</div>
    <?php $this->endWidget(); ?>
</div><!-- form -->

<div class="page-content">
    Not a Member? Please <?php echo CHtml::link('register here', array('member/register')); ?> 
</div>
<br/>

