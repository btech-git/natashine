
<?php //if ($error === true && count($quotation->details) === 0): ?>
<!--	<p style="color: red">Please insert at least one data within details to save the transaction.</p>-->
<?php //endif; ?>

<table style="border: 1px solid">
	<tr style="background-color: skyblue;">
<!--		<th style="text-align: center">Service Name</th>
		<th style="text-align: center">Category</th>-->
		<th style="text-align: center">Services Provided</th>
		<th style="text-align: center">Amount</th>
		<th style="text-align: center"></th>
	</tr>
    <?php foreach ($quotation->details as $i => $detail): ?>
        <tr style="background-color: azure">
<!--            <td style="width: 20%; text-align: center;">
                <?php //echo CHtml::activeHiddenField($detail, "[$i]service_id"); ?>
                <?php //echo CHtml::encode(CHtml::value($detail, 'service.name')); ?>
            </td>
            <td style="text-align: center; width: 15%">
                <?php //echo CHtml::encode(CHtml::value($detail, 'service.serviceCategory.name')); ?>
            </td>-->
			<td style="text-align: center">
				<?php echo CHtml::activeTextField($detail, "[$i]memo", array('style' => 'width: 100%')); ?>
				<?php echo CHtml::error($detail, 'memo'); ?>
			</td>
            <td style="text-align: center; width: 10%">
                <?php
                echo CHtml::activeTextField($detail, "[$i]amount", array('maxLength' => 15,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $quotation->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#amount_' . $i . '").html(data.amount);
                            $("#sub_total").html(data.subTotal);
                            $("#tax").html(data.tax);
                            $("#grand_total").html(data.grandTotal);
                        }',
                    )),
                ));
                ?>
                <?php echo CHtml::error($detail, 'amount'); ?>
            </td>
            <td style="width: 5%">
                <?php if ($detail->isNewRecord): ?>
                    <?php echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveDetail', array('id' => $quotation->header->id, 'index' => $i)),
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
        <td style="text-align: right">Sub Total:</td>
        <td style="text-align: right">
            <span id="sub_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $quotation->subTotal)); ?>
            </span>
        </td>
		<td></td>
    </tr>
    <tr style="background-color: aquamarine">
        <td style="text-align: right">
            Tax
            <?php
            echo CHtml::activeTextField($quotation->header, 'tax', array('maxlength' => 5, 'style' => 'width: 40px',
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonTaxTotal', array('id' => $quotation->header->id)),
                    'success' => 'function(data) {
                        $("#tax").html(data.tax);
                        $("#grand_total").html(data.grandTotal);
                    }',
                )),
            ));
            ?>
            <?php echo '%'; ?>
        </td>
        <td style="text-align: right">
            <span id="tax">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $quotation->calculatedTax)); ?>
            </span>
        </td>
		<td></td>
    </tr>
    <tr style="background-color: aquamarine">
        <td style="text-align: right; font-weight: bold">Grand Total:</td>
        <td style="text-align: right; font-weight: bold">
            <span id="grand_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $quotation->grandTotal)); ?>
            </span>
        </td>
		<td></td>
    </tr>
</table>
