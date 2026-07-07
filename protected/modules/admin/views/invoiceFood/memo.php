<?php
	Yii::app()->clientScript->registerScript('memo', '
		$("#header").addClass("hide");
		$("#mainmenu").addClass("hide");
		$(".breadcrumbs").addClass("hide");
		$("#footer").addClass("hide");
	');
	Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/memo.css');
	Yii::app()->clientScript->registerCss('memo', '
		.hcolumn1 { width: 50% }
		.hcolumn2 { width: 40% }

		.hcolumn1header { width: 50% }
		.hcolumn1value { width: 50% }
		.hcolumn2header { width: 50% }
		.hcolumn2value { width: 50% }

		.sig1 { width: 25% }
		.sig2 { width: 50% }
		.sig3 { width: 25% }
	');
?>



<div id="detail_div">
	<div <?php if (!$isPdf): ?> class="memo_page" <?php endif; ?>>
		<div <?php if (!$isPdf): ?> class="center_header" <?php endif; ?>>
<!--			<div <?php //if (!$isPdf): ?> class="right_header" <?php //else: ?> style="height:auto;padding-top: 30px; margin-left:300px; width:60%; margin-top:10px" <?php //endif; ?>>-->
			<div class="title">NATASHINE FOOD PTY LTD</div>
			<div class="desc">
				<div>Mailing add: 187 Dawn St, Greystanes NSW 2145</div>
				<div class="text-desc">Mobile: 0411825288, 0405450638</div>
				<div class="text-desc">Email : <?php echo CHtml::label('natashinefood@gmail.com', '', array('class'=>'email')); ?></div>
				<div class="text-desc">ACN: 620270519</div>
			</div>
		</div>
	</div>

	<div class="border"></div>
	
	<div class="memonote">
		<div class="memonote-header">INVOICE</div>
		
		<div class="divtable">
			<div class="divtablecell hcolumn1">
				<div class="divtable">
					<div class="divtablerow">
						<div class="divtablecell info hcolumn1header">
							<table style="width: 300px;">
								<tr>
									<td style="width: 80px;">NO</td>
									<td style="width: 10px;">:</td>
									<td><?php echo CHtml::encode($invoiceFood->getCodeNumber(InvoiceFoodHeader::CN_CONSTANT)); ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>
		
			<div class="divtablecell hcolumn2">
				<div class="divtable">
					<div class="divtablerow">
						<div class="divtablecell info hcolumn1header">
							<table style="width: 350px;">
								<tr>
									<td style="width: 50px;">Date</td>
									<td style="width: 10px;">:</td>
									<td><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($invoiceFood, 'date')))); ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
		<br/><br/>
		
		<div class="memonote-header">Bill To</div>
		
		<div class="divtable">
            <table style="width: 95%">
                <tr>
                    <td style="width: 80px;">Name</td>
                    <td style="width: 10px;">:</td>
                    <td style="width: auto;"><?php echo CHtml::encode($invoiceFood->name); ?></td>
                    <td style="width: 25%" rowspan="6">
                        <?php echo CHtml::image(Yii::app()->request->getBaseUrl(true).'/images/bakerrin_logo.jpg', 'Logo Image', array('width' => '200px')); ?>
                    </td>
                    <td style="width: 25%" rowspan="6">
                        <?php echo CHtml::image(Yii::app()->request->getBaseUrl(true).'/images/tempeku_logo.jpg', 'Logo Image', array('width' => '200px')); ?>
                    </td>
                </tr>
                <tr>
                    <td style="width: 80px;">Address</td>
                    <td style="width: 10px;">:</td>
                    <td><?php echo CHtml::encode($invoiceFood->address); ?></td>
                </tr>
                <tr>
                    <td style="width: 80px;">Postcode</td>
                    <td style="width: 10px;">:</td>
                    <td><?php echo CHtml::encode($invoiceFood->zip_code); ?></td>
                </tr>
                <tr>
                    <td style="width: 80px;">Phone</td>
                    <td style="width: 10px;">:</td>
                    <td><?php echo CHtml::encode($invoiceFood->phone); ?></td>
                </tr>
                <tr>
                    <td style="width: 80px;">Mobile</td>
                    <td style="width: 10px;">:</td>
                    <td><?php echo CHtml::encode($invoiceFood->mobile); ?></td>
                </tr>
                <tr>
                    <td style="width: 80px;">Email</td>
                    <td style="width: 10px;">:</td>
                    <td><?php echo CHtml::encode($invoiceFood->email); ?></td>
                </tr>
            </table>
        </div>
	</div>
	
	<div id="clear"></div>
	
	<table class="memo">
		<tr id="theader">
			<th>Item Name</th>
			<th>Quantity</th>
			<th>Unit Price</th>
			<th>Total</th>
		</tr>
		<?php foreach ($invoiceFood->invoiceFoodDetails as $i => $detail): ?>
			<tr class="titems">
				<td style="border-bottom: 2px solid; text-align: left">
                    <?php echo CHtml::encode(CHtml::value($detail, 'item_name')); ?>
                </td>		
				<td style="border-bottom: 2px solid; text-align: center; width: 10%">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?>
				</td>		
				<td style="border-bottom: 2px solid; text-align: right; width: 15%">
                    AU$ <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.0000', CHtml::value($detail, 'unit_price'))); ?>
				</td>		
				<td style="border-bottom: 2px solid; text-align: right; width: 15%">
                    AU$ <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.0000', CHtml::value($detail, 'total'))); ?>
				</td>
			</tr>
		<?php endforeach; ?>
		<?php for ($j = 5, $i = $i % $j + 1; $j > $i; $j--): ?>
			<tr class="titems">
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
			</tr>
		<?php endfor; ?>
		<tr>
			<td style="border-top: 2px solid; border-left: 1px solid; border-right: 1px solid; font-weight: bold; text-align: right" colspan="3">Sub Total :</td>
			<td style="border-top: 2px solid; border-left: 1px solid; border-right: 1px solid; text-align: right; font-weight: bold">
                AU$ <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.0000', $invoiceFood->subTotal)); ?>
            </td>
		</tr>
		<tr>
			<td style="border-top: 2px solid; border-left: 1px solid; border-right: 1px solid; font-weight: bold; text-align: right" colspan="3">GST :</td>
			<td style="border-top: 2px solid; border-left: 1px solid; border-right: 1px solid; text-align: right; font-weight: bold">
                AU$ <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.0000', $invoiceFood->calculatedTax)); ?>
            </td>
		</tr>
		<tr>
			<td style="border-top: 2px solid; border-left: 1px solid; border-right: 1px solid; font-weight: bold; text-align: right" colspan="3">Shipping :</td>
			<td style="border-top: 2px solid; border-left: 1px solid; border-right: 1px solid; text-align: right; font-weight: bold">
                AU$ <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.0000', $invoiceFood->shipping_fee)); ?>
            </td>
		</tr>
		<tr>
			<td style="border-top: 2px solid; border-left: 1px solid; border-right: 1px solid; font-weight: bold; text-align: right" colspan="3">Total (including GST) :</td>
			<td style="border-top: 2px solid; border-left: 1px solid; border-right: 1px solid; text-align: right; font-weight: bold">
                AU$ <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $invoiceFood->grandTotal)); ?>
            </td>
		</tr>
	</table>
	
	<div id="text-bottom-invoice-1">
		“Tempe and Vegan Cake - for the love of traditionally fermented soybeans and vegan cakes.”
	</div>
	
	<br/>
	
	<div class="divtable">
		<div class="divtablecell hcolumn1">
			<div class="divtable">
				<div class="divtablerow">
					<div class="divtablecell info hcolumn1header">
						<table style="width: 420px;">
							<tr>
								<td style="width: 150px;">Bank Details</td>
								<td style="width: 10px;">:</td>
								<td><?php echo CHtml::encode(CHtml::value($invoiceFood, 'bank.bank')); ?></td>
							</tr>
							<tr>
								<td style="width: 150px;">Account Name</td>
								<td style="width: 10px;">:</td>
								<td><?php echo CHtml::encode(CHtml::value($invoiceFood, 'bank.name')); ?></td>
							</tr>
							<tr>
								<td style="width: 150px;">BSB</td>
								<td style="width: 10px;">:</td>
								<td><?php echo CHtml::encode(CHtml::value($invoiceFood, 'bank.bsb')); ?></td>
							</tr>
							<tr>
								<td style="width: 150px;">ACC No</td>
								<td style="width: 10px;">:</td>
								<td><?php echo CHtml::encode(CHtml::value($invoiceFood, 'bank.number')); ?></td>
							</tr>
						</table>
					</div>
				</div>
			</div>
		</div>

		<div class="divtablecell hcolumn2">
			<div class="divtable">
				<table style="width: 250px;">
					<tr>
						<td>Note : </td>
					</tr>
					<tr>
						<td style="text-align: justify;">
							<?php echo CHtml::encode(CHtml::value($invoiceFood, 'note')); ?>
						</td>
					</tr>
				</table>
			</div>
		</div>
	</div>
</div>