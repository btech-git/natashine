<div class="page-content">
	<div class="wrapper">
		<h1 style="color:blue">Change Password</h1>
	</div>
</div>

<div class="line"></div>

<div class="form">
	
	<?php echo CHtml::beginForm(); ?>

		<div class="row">
			<?php echo CHtml::activeLabelEx($member, 'current_password'); ?>
			<?php echo CHtml::activePasswordField($member, 'current_password', array('size' => 32, 'maxlength' => 32)); ?>
			<?php echo CHtml::error($member, 'current_password'); ?>
		</div>

		<div class="row">
			<?php echo CHtml::activelabelEx($member, 'new_password'); ?>
			<?php echo CHtml::activePasswordField($member, 'new_password', array('size' => 32, 'maxlength' => 32)); ?>
			<?php echo CHtml::error($member, 'new_password'); ?>
		</div>

		<div class="row">
			<?php echo CHtml::activelabelEx($member, 'confirm_password'); ?>
			<?php echo CHtml::activePasswordField($member, 'confirm_password', array('size' => 32, 'maxlength' => 32)); ?>
			<?php echo CHtml::error($member, 'confirm_password'); ?>
		</div>

		<div class="row submit">
			<?php echo CHtml::submitButton('Change'); ?>
		</div>

    <?php echo CHtml::endForm(); ?>
	
</div><!-- form -->
