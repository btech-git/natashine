<div class="form">

	<?php echo CHtml::beginForm(); ?>
		<div class="container">
			<div class="span-12">
				<div class="row">
					<?php echo CHtml::label('Invoice #', false); ?>
					<?php echo CHtml::encode($invoiceFood->header->getCodeNumber(InvoiceFoodHeader::CN_CONSTANT)); ?>
				</div>
				<div class="clear"></div>
				<div class="row">
					<?php echo CHtml::label('Date', false); ?>
					<?php
					$this->widget('zii.widgets.jui.CJuiDatePicker', array(
						'model' => $invoiceFood->header,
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
					<?php echo CHtml::error($invoiceFood->header, 'date'); ?>
				</div>
				
				<div class="row">
					 <?php echo CHtml::label('Name', ''); ?>
					 <?php echo CHtml::activeTextField($invoiceFood->header, 'name', array('maxlength' => 60, 'style' => 'width: 60%')); ?>
					 <?php echo CHtml::error($invoiceFood->header, 'reference'); ?>
				</div>
				
				<div class="row">
					 <?php echo CHtml::label('Email', ''); ?>
					 <?php echo CHtml::activeTextField($invoiceFood->header, 'email', array('maxlength' => 60, 'style' => 'width: 60%')); ?>
					 <?php echo CHtml::error($invoiceFood->header, 'email'); ?>
				</div>
				
				<div class="row">
					 <?php echo CHtml::label('Note', ''); ?>
					 <?php echo CHtml::activeTextArea($invoiceFood->header, 'note', array('cols' => 30, 'rows' => 3)); ?>
					 <?php echo CHtml::error($invoiceFood->header, 'note'); ?>
				</div>
				
			</div>
			
			<div class="span-12 last">
                
				<div class="row">
					 <?php echo CHtml::label('Phone', ''); ?>
					 <?php echo CHtml::activeTextField($invoiceFood->header, 'phone'); ?>
					 <?php echo CHtml::error($invoiceFood->header, 'phone'); ?>
				</div>
				
				<div class="row">
					 <?php echo CHtml::label('Mobile Phone', ''); ?>
					 <?php echo CHtml::activeTextField($invoiceFood->header, 'mobile'); ?>
					 <?php echo CHtml::error($invoiceFood->header, 'mobile'); ?>
				</div>
				<div class="row">
					<?php echo CHtml::label('Bank', false); ?>
					<?php echo CHtml::activeDropDownList($invoiceFood->header, 'bank_id', CHtml::listData(Bank::model()->findAll(), 'id', 'info'), array('empty' => '-- Choose Bank --')); ?>
					<?php echo CHtml::error($invoiceFood->header, 'bank_id'); ?>
				</div>
				<div class="row">
					 <?php echo CHtml::label('Address', ''); ?>
					 <?php echo CHtml::activeTextArea($invoiceFood->header, 'address', array('cols' => 30, 'rows' => 3)); ?>
					 <?php echo CHtml::error($invoiceFood->header, 'address'); ?>
				</div>
				
				<div class="row">
					 <?php echo CHtml::label('Zip Code', ''); ?>
					 <?php echo CHtml::activeTextField($invoiceFood->header, 'zip_code'); ?>
					 <?php echo CHtml::error($invoiceFood->header, 'zip_code'); ?>
				</div>
                
				<?php if (!$invoiceFood->header->isNewRecord): ?>
					<div class="row">
						<?php echo CHtml::label('Payment Status', false); ?>
						<?php echo CHtml::activeDropDownList($invoiceFood->header, 'is_paid', array(InvoiceHeader::UNPAID_LITERAL , InvoiceHeader::PAID_LITERAL), array('empty' => '-- Select Payment Status --')); ?>
						<?php echo CHtml::error($invoiceFood->header, 'is_paid'); ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	
		<hr />

		<div class="row buttons">
			<?php echo CHtml::button('Tambah Item', array(
				'onclick'=>CHtml::ajax(array(
					'type'=>'POST',
					'url'=>CController::createUrl('ajaxHtmlAddDetail', array('id'=>$invoiceFood->header->id)),
					'update'=>'#detail_div',
				)),
			)); ?>
        </div>

		<div id="detail_div">
			<?php $this->renderPartial('_detail', array('invoiceFood'=>$invoiceFood)); ?>
		</div>
			
		<div class="row buttons">
			<?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
			<?php echo CHtml::submitButton('Cancel', array('name' => 'Cancel', 'confirm' => 'Are you sure you want to cancel?')); ?>
		</div>

	<?php echo CHtml::endForm(); ?>

</div><!-- form -->
