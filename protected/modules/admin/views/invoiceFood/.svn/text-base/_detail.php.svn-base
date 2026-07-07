<table style="border: 1px solid">
	<tr style="background-color: skyblue;">
		<th style="text-align: center">Item Name</th>
		<th style="text-align: center; width: 10%">Quantity</th>
		<th style="text-align: center; width: 15%">Unit Price</th>
		<th style="text-align: center; width: 15%">Total</th>
		<th style="text-align: center; width: 5%"></th>
	</tr>
    <?php foreach ($invoiceFood->details as $i => $detail): ?>
        <tr style="background-color: azure">
			<td style="text-align: center">
				<?php echo CHtml::activeTextField($detail, "[$i]item_name", array('size' => 30, 'maxLength' => 100)); ?>
				<?php echo CHtml::error($detail, 'item_name'); ?>
			</td>
            <td style="text-align: center">
                <?php echo CHtml::activeTextField($detail, "[$i]quantity", array('maxLength' => 10, 'size' => 5,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $invoiceFood->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#total_' . $i . '").html(data.total);
                            $("#sub_total").html(data.subTotal);
                            $("#tax").html(data.tax);
                            $("#grand_total").html(data.grandTotal);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::activeTextField($detail, "[$i]unit_price", array('maxLength' => 18, 'size' => 10,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $invoiceFood->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#total_' . $i . '").html(data.total);
                            $("#sub_total").html(data.subTotal);
                            $("#tax").html(data.tax);
                            $("#grand_total").html(data.grandTotal);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($detail, 'unit_price'); ?>
            </td>
            <td style="text-align: right">
                <span id="total_<?php echo $i; ?>">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.0000', $detail->total)); ?>
                </span>
            </td>
            <td>
                <?php if ($detail->isNewRecord): ?>
                    <?php echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveDetail', array('id' => $invoiceFood->header->id, 'index' => $i)),
                            'update' => '#detail_div',
                        )),
                    )); ?>
                <?php else: ?>
                    <?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <tr style="background-color: aquamarine">
        <td colspan="3" style="text-align: right">Sub Total:</td>
        <td style="text-align: right">
            <span id="sub_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.0000', $invoiceFood->subTotal)); ?>
            </span>
        </td>
        <td></td>
    </tr>
    <tr style="background-color: aquamarine">
        <td colspan="3" style="text-align: right">
            GST
            <?php echo CHtml::activeTextField($invoiceFood->header, 'tax', array('maxLength' => 5, 'style' => 'width: 40px',
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonGrandTotal', array('id' => $invoiceFood->header->id)),
                    'success' => 'function(data) {
                        $("#tax").html(data.tax);
                        $("#grand_total").html(data.grandTotal);
                    }',
                )),
            )); ?>%
        </td>
        <td style="text-align: right">
            <span id="tax">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.0000', $invoiceFood->calculatedTax)); ?>
            </span>
        </td>
		<td></td>
    </tr>
    <tr style="background-color: aquamarine">
        <td colspan="3" style="text-align: right">Shipping:</td>
        <td style="text-align: right">
                <?php echo CHtml::activeTextField($invoiceFood->header, 'shipping_fee', array('maxLength' => 5, 'style' => 'width: 60px',
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonGrandTotal', array('id' => $invoiceFood->header->id)),
                    'success' => 'function(data) {
                        $("#grand_total").html(data.grandTotal);
                    }',
                )),
				)); ?>
				<?php echo CHtml::error($invoiceFood->header, 'shipping_fee'); ?>
        </td>
        <td></td>
    </tr>
    <tr style="background-color: aquamarine">
        <td colspan="3"s style="text-align: right; font-weight: bold">Grand Total:</td>
        <td style="text-align: right; font-weight: bold">
            <span id="grand_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $invoiceFood->grandTotal)); ?>
            </span>
        </td>
        <td></td>
    </tr>
</table>
