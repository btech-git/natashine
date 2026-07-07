<div class="form">

	<?php echo CHtml::beginForm(); ?>
		<?php echo CHtml::errorSummary($quotation->header); ?>
		<div class="container">
			<div class="span-12">
				<div class="row">
					<?php echo CHtml::label('Quotation #', false); ?>
					<?php echo CHtml::encode($quotation->header->getCodeNumber(QuotationHeader::CN_CONSTANT)); ?>
				</div>
				
				<div class="clear"></div>
				<div class="row">
					<?php echo CHtml::label('Date', false); ?>
					<?php
					$this->widget('zii.widgets.jui.CJuiDatePicker', array(
						'model' => $quotation->header,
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
					<?php echo CHtml::error($quotation->header, 'date'); ?>
				</div>
				<div class="row">
					<?php echo CHtml::label('Valid Date', false); ?>
					<?php
					$this->widget('zii.widgets.jui.CJuiDatePicker', array(
						'model' => $quotation->header,
						'attribute' => 'valid_date',
						// additional javascript options for the date picker plugin
						'options' => array(
							'dateFormat' => 'yy-mm-dd',
						),
						'htmlOptions' => array(
							'readonly' => true,
						),
					));
					?>
					<?php echo CHtml::error($quotation->header, 'valid_date'); ?>
				</div>
				
				<div class="row">
					 <?php echo CHtml::label('Name', ''); ?>
					 <?php echo CHtml::activeTextField($quotation->header, 'name', array('maxlength' => 60, 'style' => 'width: 60%')); ?>
					 <?php echo CHtml::error($quotation->header, 'reference'); ?>
				</div>
				
				<div class="row">
					 <?php echo CHtml::label('Company', ''); ?>
					 <?php echo CHtml::activeTextField($quotation->header, 'company', array('maxlength' => 60, 'style' => 'width: 60%')); ?>
					 <?php echo CHtml::error($quotation->header, 'company'); ?>
				</div>
				
				<div class="row">
					 <?php echo CHtml::label('Email', ''); ?>
					 <?php echo CHtml::activeTextField($quotation->header, 'email', array('maxlength' => 60, 'style' => 'width: 60%')); ?>
					 <?php echo CHtml::error($quotation->header, 'email'); ?>
				</div>
			</div>
			
			<div class="span-12 last">
				<div class="row">
					 <?php echo CHtml::label('Zip Code', ''); ?>
					 <?php echo CHtml::activeTextField($quotation->header, 'zip_code'); ?>
					 <?php echo CHtml::error($quotation->header, 'zip_code'); ?>
				</div>
				
				<div class="row">
					 <?php echo CHtml::label('Phone', ''); ?>
					 <?php echo CHtml::activeTextField($quotation->header, 'phone'); ?>
					 <?php echo CHtml::error($quotation->header, 'phone'); ?>
				</div>
				
				<div class="row">
					 <?php echo CHtml::label('Mobile Phone', ''); ?>
					 <?php echo CHtml::activeTextField($quotation->header, 'mobile'); ?>
					 <?php echo CHtml::error($quotation->header, 'mobile'); ?>
				</div>
				
				<div class="row">
					 <?php echo CHtml::label('Address', ''); ?>
					 <?php echo CHtml::activeTextArea($quotation->header, 'address', array('cols' => 30, 'rows' => 5)); ?>
					 <?php echo CHtml::error($quotation->header, 'address'); ?>
				</div>
			</div>
		</div>
	
		<hr />

<!--		<div class="row">
			<?php //echo CHtml::button('Find Service', array('id'=>'SearchButton', 'name'=>'Search', 'onclick'=>'$("#service-dialog").dialog("open"); return false;', 'onkeypress'=>'if (event.keyCode == 13) { $("#service-dialog").dialog("open"); return false; }')); ?>
			<?php //echo CHtml::hiddenField('ServiceId'); ?>
		</div>-->
		
		<div class="row buttons">
			<?php echo CHtml::button('Add Service', array(
				'onclick'=>CHtml::ajax(array(
					'type'=>'POST',
					'url'=>CController::createUrl('ajaxHtmlAddDetail', array('id'=>$quotation->header->id)),
					'update'=>'#detail_div',
				)),
			)); ?>
        </div>

		<div id="detail_div">
			<?php $this->renderPartial('_detail', array('quotation'=>$quotation, 'error'=>$error)); ?>
		</div>
			
		<div class="row buttons">
			<?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
			<?php echo CHtml::submitButton('Cancel', array('name' => 'Cancel', 'confirm' => 'Are you sure you want to cancel?')); ?>
		</div>

	<?php echo CHtml::endForm(); ?>

</div><!-- form -->

<div>
	<?php /*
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
					url: "' . CController::createUrl('ajaxHtmlAddService', array('id' => $quotation->header->id)) . '",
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

	<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); */?>
</div>

