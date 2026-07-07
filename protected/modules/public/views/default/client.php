<div class="block-7">
	<?php $this->beginWidget('CHtmlPurifier');?>
		<span class="wsite-text-2"><?php echo CHtml::value($content, 'description'); ?></span>
	<?php $this->endWidget(); ?>
</div>

<div>
	Please <?php echo CHtml::link('Log In', array('default/login')); ?> to view your membership page or <?php echo CHtml::link('Sign Up', array('member/register')); ?> to become our member! 
</div>
