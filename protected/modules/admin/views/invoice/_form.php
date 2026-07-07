<div class="form">

	<?php echo CHtml::beginForm(); ?>
		<div class="container">
			<div class="span-12">
				<div class="row">
					<?php echo CHtml::label('Invoice #', false); ?>
					<?php echo CHtml::encode($invoice->header->getCodeNumber(InvoiceHeader::CN_CONSTANT)); ?>
				</div>
				<div class="clear"></div>
				<div class="row">
					<?php echo CHtml::label('Date', false); ?>
					<?php
					$this->widget('zii.widgets.jui.CJuiDatePicker', array(
						'model' => $invoice->header,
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
					<?php echo CHtml::error($invoice->header, 'date'); ?>
				</div>
				
				<div class="row">
					 <?php echo CHtml::label('Name', ''); ?>
					 <?php echo CHtml::activeTextField($invoice->header, 'name', array('maxlength' => 60, 'style' => 'width: 60%')); ?>
					 <?php echo CHtml::error($invoice->header, 'reference'); ?>
				</div>
				
				<div class="row">
					 <?php echo CHtml::label('Email', ''); ?>
					 <?php echo CHtml::activeTextField($invoice->header, 'email', array('maxlength' => 60, 'style' => 'width: 60%')); ?>
					 <?php echo CHtml::error($invoice->header, 'email'); ?>
				</div>
				
				<div class="row">
					 <?php echo CHtml::label('Phone', ''); ?>
					 <?php echo CHtml::activeTextField($invoice->header, 'phone'); ?>
					 <?php echo CHtml::error($invoice->header, 'phone'); ?>
				</div>
				
				<div class="row">
					 <?php echo CHtml::label('Mobile Phone', ''); ?>
					 <?php echo CHtml::activeTextField($invoice->header, 'mobile'); ?>
					 <?php echo CHtml::error($invoice->header, 'mobile'); ?>
				</div>
				<div class="row">
					<?php echo CHtml::label('Bank', false); ?>
					<?php echo CHtml::activeDropDownList($invoice->header, 'bank_id', CHtml::listData(Bank::model()->findAll(), 'id', 'info'), array('empty' => '-- Choose Bank --')); ?>
					<?php echo CHtml::error($invoice->header, 'bank_id'); ?>
				</div>
                
				<div class="row">
					 <?php echo CHtml::label('Zip Code', ''); ?>
					 <?php echo CHtml::activeTextField($invoice->header, 'zip_code'); ?>
					 <?php echo CHtml::error($invoice->header, 'zip_code'); ?>
				</div>
				
				<?php if (!$invoice->header->isNewRecord): ?>
					<div class="row">
						<?php echo CHtml::label('Payment Status', false); ?>
						<?php echo CHtml::activeDropDownList($invoice->header, 'is_paid', array(InvoiceHeader::UNPAID_LITERAL , InvoiceHeader::PAID_LITERAL), array('empty' => '-- Select Payment Status --')); ?>
						<?php echo CHtml::error($invoice->header, 'is_paid'); ?>
					</div>
				<?php endif; ?>
				
			</div>
			
			<div class="span-12 last">
				<div class="row">
					 <?php echo CHtml::label('Address', ''); ?>
					 <?php echo CHtml::activeTextArea($invoice->header, 'address', array('cols' => '30', 'rows' => '3')); ?>
					 <?php echo CHtml::error($invoice->header, 'address'); ?>
				</div>
				
				<div class="row">
					 <?php echo CHtml::label('Note', ''); ?>
					 <?php echo CHtml::activeTextArea($invoice->header, 'note', array('cols' => '30', 'rows' => '3')); ?>
					 <?php echo CHtml::error($invoice->header, 'note'); ?>
				</div>
			</div>
		</div>
	
		<hr />

<!--		<div class="row">
			<?php //echo CHtml::button('Find Service', array('id'=>'SearchButton', 'name'=>'Search', 'onclick'=>'$("#service-dialog").dialog("open"); return false;', 'onkeypress'=>'if (event.keyCode == 13) { $("#service-dialog").dialog("open"); return false; }')); ?>
			<?php //echo CHtml::hiddenField('ServiceId'); ?>
		</div>-->
		<div class="row buttons">
			<?php echo CHtml::button('Tambah Service', array(
				'onclick'=>CHtml::ajax(array(
					'type'=>'POST',
					'url'=>CController::createUrl('ajaxHtmlAddDetail', array('id'=>$invoice->header->id)),
					'update'=>'#detail_div',
				)),
			)); ?>
        </div>

		<div id="detail_div">
			<?php $this->renderPartial('_detail', array('invoice'=>$invoice, 'error'=>$error)); ?>
		</div>
			
		<div class="row buttons">
			<?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
			<?php echo CHtml::submitButton('Cancel', array('name' => 'Cancel', 'confirm' => 'Are you sure you want to cancel?')); ?>
		</div>

	<?php echo CHtml::endForm(); ?>

</div><!-- form -->

<div>
	<?php
		$this->beginWidget('zii.widgets.jui.CJuiDialog', array(
			'id' => 'service-dialog',
			// additional javascript options for the dialog plugin
			'options' => array(
				'title' => 'Service',
				'autoOpen' => false,
				'width' => 'auto',
				'modal' => true,
			),
		));
	?>

	<?php
		$this->widget('zii.widgets.grid.CGridView', array(
			'id' => 'accountt-grid',
			'dataProvider' => $service->search(),
			'filter' => $service,
			'selectionChanged' => 'js:function(id) {
				$("#ServiceId").val($.fn.yiiGridView.getSelection(id));
				$("#service-dialog").dialog("close");
				$.ajax({
					type: "POST",
					url: "' . CController::createUrl('ajaxHtmlAddService', array('id' => $invoice->header->id)) . '",
					data: $("form").serialize(),
					success: function(html) {
						$("#detail_div").html(html);
					},
				});
			}',
			'columns' => array(
				'name',
				array(
					'name' => 'service_category_id',
					'filter' => CHtml::listData(ServiceCategory::model()->findAll(), 'id', 'name'),
					'value' => '$data->serviceCategory->name',
				),
			),
		));
	?>

	<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
</div>

