<div class="view">
	<b><?php echo CHtml::encode('Invoice #'); ?>:</b>
	<?php echo CHtml::encode($data->getCodeNumber(InvoiceFoodHeader::CN_CONSTANT)); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('date')); ?>:</b>
	<?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($data, 'date')))); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('name')); ?>:</b>
	<?php echo CHtml::encode($data->name); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('address')); ?>:</b>
	<?php echo CHtml::encode($data->address); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('zip_code')); ?>:</b>
	<?php echo CHtml::encode($data->zip_code); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('phone')); ?>:</b>
	<?php echo CHtml::encode($data->phone); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('mobile')); ?>:</b>
	<?php echo CHtml::encode($data->mobile); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('note')); ?>:</b>
	<?php echo CHtml::encode($data->note); ?>
	<br />
</div>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'invoice-detail-grid',
	'dataProvider'=>new CArrayDataProvider($data->invoiceFoodDetails),
	'pager' => array('cssFile' => Yii::app()->baseUrl . '/css/main.css'),
	'cssFile' => Yii::app()->baseUrl . '/css/main.css',
	'columns'=>array(
		array(
			'header'=>'Item Name',
			'value'=>'$data->item_name',
		),
		array(
			'header'=>'Quantity',
			'value'=>'number_format($data->quantity, 0)',
			'htmlOptions'=>array(
				'style'=>'text-align: center',
			),
		),
		array(
			'header'=>'Unit Price',
			'value'=>'number_format($data->unit_price, 4)',
			'htmlOptions'=>array(
				'style'=>'text-align: right',
			),
		),
		array(
			'header'=>'Total',
			'value'=>'number_format($data->total, 4)',
			'htmlOptions'=>array(
				'style'=>'text-align: right',
			),
		),		
	),
)); ?>

<div id="link">
	<?php echo CHtml::link('Update', array('update', 'id' => $data->id), array('target'=>'_blank')); ?>
	<?php if ((int)$data->is_paid === 0): ?>
		<?php echo CHtml::htmlButton('Paid', array('type' => 'submit', 'name' => 'InvoiceFoodHeaderId', 'value' => $data->id, 'confirm' => 'Are you sure you want to save?')); ?>
	<?php endif; ?>
</div>