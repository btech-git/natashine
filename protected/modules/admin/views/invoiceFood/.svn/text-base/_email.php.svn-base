<div>
	Dear <i><?php echo CHtml::encode(CHtml::value($invoiceFood, 'name')); ?></i><br/>
	<?php echo CHtml::encode(CHtml::value($invoiceFood, 'address')); ?><br/>
	<?php echo CHtml::encode(CHtml::value($invoiceFood, 'zip_code')); ?><br/><br/>
	<strong>We would like to thank you for using  <a href="http://c3n-natashine.com.au">c3n-natashine.com.au</a> service.</strong><br/><br/>
	Your invoice statement for number <?php echo CHtml::encode($invoiceFood->getCodeNumber(InvoiceHeader::CN_CONSTANT)); ?> 
	with invoice date <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($invoiceFood, 'date')))); ?> 
	is at the nominal of <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $invoiceFood->grandTotal)); ?><br/><br/>
    Below is your invoice details
</div>

<table style="width:100%;">
	<tr>
		<td style="width:20%; float:left;">
            <?php echo CHtml::image(Yii::app()->getBaseUrl(true).'/images/bakerrin_logo.jpg', '', array('style'=> 'width:100px')); ?>
        </td>
		<td style="width:20%; float:left;">
            <?php echo CHtml::image(Yii::app()->getBaseUrl(true).'/images/tempeku_logo.jpg', '', array('style'=> 'width:100px')); ?>
        </td>
		<td style="text-align:left;">
			<strong>NATASHINE Food Pty Ltd</strong><br />
			Mailing address: 187 Dawn St, Greystanes NSW 2145<br />
			Mobile: 0411825288, 0405450638<br />
			Ph:02 9896 1453<br>
			Email : natashinefood@gmail.com<br />
            ACN: 620270519<br />
		</td>
	</tr>	
</table>

<table style="width: 600px; text-align:left;">
	<tr>
		<td style="width: 400px;"><strong>Invoice</strong></td>
		<td style="width: 200px;"></td>
	</tr>
	<tr>
		<td style="width: 400px;">No </td>
		<td style="width: 200px;"><?php echo CHtml::encode($invoiceFood->getCodeNumber(InvoiceFoodHeader::CN_CONSTANT)); ?></td>
	</tr>
	<tr>
		<td style="width: 400px;">Date</td>
		<td style="width: 200px;"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($invoiceFood, 'date')))); ?></td>
	</tr>
	<tr>
		<td style="width: 400px;">&nbsp;</td>
		<td style="width: 200px;"></td>
	</tr>
	<tr>
		<td style="width: 400px;"><strong>Bill To : </strong></td>
		<td style="width: 200px;"></td>
	</tr>
	<tr>
		<td style="width: 400px;">Name</td>
		<td style="width: 200px;"><?php echo CHtml::encode(CHtml::value($invoiceFood, 'name')); ?></td>
	</tr>
	<tr>
		<td style="width: 400px;">Address</td>
		<td style="width: 200px;"><?php echo CHtml::encode(CHtml::value($invoiceFood, 'address')); ?></td>
	</tr>
	<tr>
		<td style="width: 400px;">PostCode</td>
		<td style="width: 200px;"><?php echo CHtml::encode(CHtml::value($invoiceFood, 'zip_code')); ?></td>
	</tr>
	<tr>
		<td style="width: 400px;">Phone</td>
		<td style="width: 200px;"><?php echo CHtml::encode(CHtml::value($invoiceFood, 'phone')); ?></td>
	</tr>
	<tr>
		<td style="width: 400px;">Mobile Phone</td>
		<td style="width: 200px;"><?php echo CHtml::encode(CHtml::value($invoiceFood, 'mobile')); ?></td>
	</tr>
	<tr>
		<td style="width: 400px;">Note</td>
		<td style="width: 200px;"><?php echo CHtml::encode(CHtml::value($invoiceFood, 'note')); ?></td>
	</tr>
</table>

<table style="width: 600px; text-align:left;">
	<tr>
		<th>Item Name</th>
		<th style="width: 10%;">Quantity</th>
		<th style="width: 15%;">Unit Price</th>
		<th style="width: 15%;">Total</th>
	</tr>
	<?php foreach ($invoiceFood->invoiceFoodDetails as $i => $detail): ?>
		<tr>
			<td><?php echo CHtml::encode(CHtml::value($detail, 'item_name')); ?></td>
			<td><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?></td>
			<td><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.0000', CHtml::value($detail, 'unit_price'))); ?></td>
			<td><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.0000', CHtml::value($detail, 'total'))); ?></td>
		</tr>
	<?php endforeach; ?>
	<tr>
		<td style="text-align:right;">Sub Total &nbsp;&nbsp;&nbsp;</td>
		<td style="text-align:right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.0000', $invoiceFood->subTotal)); ?></td>
	</tr>
	<tr>
		<td style="text-align:right;">GST &nbsp;&nbsp;&nbsp;</td>
		<td style="text-align:right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.0000', $invoiceFood->calculatedTax)); ?></td>
	</tr>
	<tr>
		<td style="text-align:right;">Shipping &nbsp;&nbsp;&nbsp;</td>
		<td style="text-align:right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.0000', $invoiceFood->shipping_fee)); ?></td>
	</tr>
	<tr>
		<td style="text-align:right;">Total &nbsp;&nbsp;&nbsp;</td>
		<td style="text-align:right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $invoiceFood->grandTotal)); ?></td>
	</tr>	
</table>

<div>
	Should you need more information or assistance, please call us at 041-1825288 / 040-5450638, or email to: natashinefood@gmail.com<br/><br/>
    <i>Sincerely, </i>
	<?php echo CHtml::encode(CHtml::value($invoiceFood, 'admin.name')); ?>
</div>