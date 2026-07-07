<div>
	Dear <i><?php echo CHtml::encode(CHtml::value($quotation->header, 'name')); ?> / <?php echo CHtml::encode(CHtml::value($quotation->header, 'company')); ?></i><br/>
	<?php echo CHtml::encode(CHtml::value($quotation->header, 'address')); ?><br/>
	<?php echo CHtml::encode(CHtml::value($quotation->header, 'zip_code')); ?><br/><br/>
	<strong>We would like to thank you for using  <a href="http://c3n-natashine.com.au">c3n-natashine.com.au</a> service.</strong><br/><br/>
	Your quotation statement for number <?php echo CHtml::encode($quotation->header->getCodeNumber(InvoiceHeader::CN_CONSTANT)); ?> 
	with quotation date <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($quotation->header, 'date')))); ?> 
	is at the nominal of <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $quotation->grandTotal)); ?> and due date of <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($quotation->header, 'valid_date')))); ?><br/><br/>
    Below is your quotation details
</div>

<table style="width:100%;">
	<tr>
		<td style="width:41%; float:left;"><?php echo CHtml::image(Yii::app()->getBaseUrl(true).'/images/memo-logo-1.jpg', '', array('style'=> 'width:50%')); ?></td>
		<td style="text-align:left;">
			<strong>NATASHINE Cleaning Services</strong><br>
			Mailing add: Broadway Post Office PO BOX 157, Broadway, NSW 2007<br>
			Mobile: 0411825288, 0433063939<br>
			Ph:02 96316663, Fax: 02 98967022<br>
			Email : cendra@c3n-natashine.com.au<br>
		</td>
	</tr>	
</table>

<table style="width: 600px; text-align:left;">
	<tr>
		<td style="width: 400px;"><strong>Quotation</strong></td>
		<td style="width: 200px;"></td>
	</tr>
	<tr>
		<td style="width: 400px;">Quotation No #</td>
		<td style="width: 200px;"><?php echo CHtml::encode($quotation->header->getCodeNumber(QuotationHeader::CN_CONSTANT)); ?></td>
	</tr>
	<tr>
		<td style="width: 400px;">Date</td>
		<td style="width: 200px;"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($quotation->header, 'date')))); ?></td>
	</tr>
	<tr>
		<td style="width: 400px;">&nbsp;</td>
		<td style="width: 200px;"></td>
	</tr>
	<tr>
		<td style="width: 400px;"><strong>To : </strong></td>
		<td style="width: 200px;"></td>
	</tr>
	<tr>
		<td style="width: 400px;">Customer Name</td>
		<td style="width: 200px;"><?php echo CHtml::encode(CHtml::value($quotation->header, 'name')); ?></td>
	</tr>
	<tr>
		<td style="width: 400px;">Company Name</td>
		<td style="width: 200px;"><?php echo CHtml::encode(CHtml::value($quotation->header, 'company')); ?></td>
	</tr>
	<tr>
		<td style="width: 400px;">Address</td>
		<td style="width: 200px;"><?php echo CHtml::encode(CHtml::value($quotation->header, 'address')); ?></td>
	</tr>
	<tr>
		<td style="width: 400px;">Zip Code</td>
		<td style="width: 200px;"><?php echo CHtml::encode(CHtml::value($quotation->header, 'zip_code')); ?></td>
	</tr>
	<tr>
		<td style="width: 400px;">Home Telephone Number</td>
		<td style="width: 200px;"><?php echo CHtml::encode(CHtml::value($quotation->header, 'phone')); ?></td>
	</tr>
	<tr>
		<td style="width: 400px;">Mobile Telephone Number</td>
		<td style="width: 200px;"><?php echo CHtml::encode(CHtml::value($quotation->header, 'mobile')); ?></td>
	</tr>
</table>

<table style="width: 600px; text-align:left;">
	<tr>
		<th style="width: 400px;">Services Provided</th>
		<th style="width: 200px;">Amount</th>
	</tr>
	<?php foreach ($quotation->details as $i => $detail): ?>
		<tr>
			<td><?php echo CHtml::encode(CHtml::value($detail->service, 'name')); ?></td>
			<td><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'amount'))); ?></td>
		</tr>
	<?php endforeach; ?>
	<tr>
		<td colspan="2"><hr></td>
	</tr>
	<tr>
		<td style="text-align:right;">Sub Total &nbsp;&nbsp;&nbsp;</td>
		<td><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $quotation->subTotal)); ?></td>
	</tr>
	<tr>
		<td style="text-align:right;">GST &nbsp;&nbsp;&nbsp;</td>
		<td><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $quotation->calculatedTax)); ?></td>
	</tr>
	<tr>
		<td style="text-align:right;">Total &nbsp;&nbsp;&nbsp;</td>
		<td><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $quotation->grandTotal)); ?></td>
	</tr>	
</table>

<div>
	Should you need more information or assistance, please call us at 041-1825288 / 043-3063939, or email to: cendra@c3n-natashine.com.au.<br/><br/>
    <i>Sincerely, </i>
	<?php echo CHtml::encode(CHtml::value($quotation->header, 'admin.name')); ?>
</div>