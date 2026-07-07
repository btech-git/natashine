<div class="form">
	
	<?php echo CHtml::beginForm(); ?>
	<?php echo CHtml::errorSummary($member); ?>
	
    <div class="row">
        <?php echo CHtml::activeLabelEx($member, 'first_name'); ?>
        <?php echo CHtml::activeTextField($member, 'first_name', array('size' => 60, 'maxlength' => 60)); ?>
        <?php echo CHtml::error($member, 'first_name'); ?>
    </div>

    <div class="row">
        <?php echo CHtml::activeLabelEx($member, 'last_name'); ?>
        <?php echo CHtml::activeTextField($member, 'last_name', array('size' => 60, 'maxlength' => 60)); ?>
        <?php echo CHtml::error($member, 'last_name'); ?>
    </div>

	<?php if ($member->isNewRecord): ?>
	
		<div class="row">
			<?php echo CHtml::activeLabelEx($member, 'username'); ?>
			<?php echo CHtml::activeTextField($member, 'username', array('size' => 60, 'maxlength' => 60)); ?>
			<?php echo CHtml::error($member, 'username'); ?>
		</div>

		<div class="row">
			<?php echo CHtml::activeLabelEx($member, 'new_password'); ?>
			<?php echo CHtml::activePasswordField($member, 'new_password', array('size' => 32, 'maxlength' => 32)); ?>
			<?php echo CHtml::error($member, 'new_password'); ?>
		</div>

		<div class="row">
			<?php echo CHtml::activeLabelEx($member, 'confirm_password'); ?>
			<?php echo CHtml::activePasswordField($member, 'confirm_password', array('size' => 32, 'maxlength' => 32)); ?>
			<?php echo CHtml::error($member, 'confirm_password'); ?>
		</div>
	
	<?php endif; ?>

    <div class="row">
        <?php echo CHtml::activeLabelEx($member, 'address'); ?>
        <?php echo CHtml::activeTextArea($member, 'address', array('rows' => 6, 'cols' => 50)); ?>
        <?php echo CHtml::error($member, 'address'); ?>
    </div>

    <div class="row">
        <?php echo CHtml::activeLabelEx($member, 'city'); ?>
        <?php echo CHtml::activeTextField($member, 'city', array('size' => 60, 'maxlength' => 60)); ?>
        <?php echo CHtml::error($member, 'city'); ?>
    </div>

    <div class="row">
        <?php echo CHtml::activeLabelEx($member, 'phone'); ?>
        <?php echo CHtml::activeTextField($member, 'phone', array('size' => 60, 'maxlength' => 60)); ?>
        <?php echo CHtml::error($member, 'phone'); ?>
    </div>

    <div class="row">
        <?php echo CHtml::activeLabelEx($member, 'email'); ?>
        <?php echo CHtml::activeTextField($member, 'email', array('size' => 60, 'maxlength' => 60)); ?>
        <?php echo CHtml::error($member, 'email'); ?>
    </div>

    <div class="row">
        <?php echo CHtml::activeLabelEx($member, 'Referring Member'); ?>
        <?php echo CHtml::activeDropDownList($member, 'member_id', CHtml::listData(Member::model()->findAll(), 'id', 'name'), array('empty' => 'N/A')); ?>
        <?php echo CHtml::error($member, 'member_id'); ?>
    </div>
<div>

</div>
    <div class="row">
        <?php echo CHtml::activeLabelEx($member, 'fax'); ?>
        <?php echo CHtml::activeTextField($member, 'fax', array('size' => 60, 'maxlength' => 60)); ?>
        <?php echo CHtml::error($member, 'fax'); ?>
    </div>
	
	<?php if ($member->isNewRecord): ?>
		<?php if (CCaptcha::checkRequirements()): ?>
			<div class="row">
				<?php echo CHtml::activeLabelEx($member, 'verifyCode'); ?>
				<div>
					<?php $this->widget('CCaptcha', array(
						'buttonLabel' => CHtml::image(Yii::app()->request->baseUrl . '/images/refresh.gif'),
					)); ?>
				</div>
				<div>
					<?php echo CHtml::activeTextField($member, 'verifyCode'); ?>
				</div>
				<div class="hint">
					Please enter the letters as they are shown in the image above.<br/>
					Letters are not case-sensitive.
				</div>
				<?php echo CHtml::error($member, 'verifyCode'); ?>
			</div>
		<?php endif; ?>
	<?php endif; ?>

    <div class="row buttons">
        <?php echo CHtml::submitButton($member->isNewRecord ? 'Register' : 'Change'); ?>
    </div>

    <?php echo CHtml::endForm(); ?>
	
</div><!-- form -->
