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
		<div  class="logo"><?php echo CHtml::image(Yii::app()->request->getBaseUrl(true).'/images/memo-logo.jpg'); ?></div> 
		<div <?php if (!$isPdf): ?> class="right_header" <?php endif; ?>>
<!--			<div <?php //if (!$isPdf): ?> class="right_header" <?php //else: ?> style="height:auto;padding-top: 30px; margin-left:300px; width:60%; margin-top:10px" <?php //endif; ?>>-->
			<div class="title">NATASHINE Cleaning Services</div>
			<div class="desc">
				<div>Mailing add: 187 Dawn St. Greystanes, NSW 2145</div>
				<div class="text-desc">Mobile: 0411825288</div>
				<div class="text-desc">Email : <?php echo CHtml::label('cendra@c3n-natashine.com.au', '', array('class'=>'email')); ?></div>
				<div class="text-desc">ABN : 36570330950</div>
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
									<td><?php echo CHtml::encode($invoice->getCodeNumber(InvoiceHeader::CN_CONSTANT)); ?></td>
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
									<td><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($invoice, 'date')))); ?></td>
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
			<div class="divtablecell hcolumn1">
				<div class="divtable">
					<div class="divtablerow">
						<div class="divtablecell info hcolumn1header">
							<table style="width: 450px;">
								<tr>
									<td style="width: 80px;">Name</td>
									<td style="width: 10px;">:</td>
									<td style="width: auto;"><?php echo CHtml::encode($invoice->name); ?></td>
								</tr>
								<tr>
									<td style="width: 80px;">Address</td>
									<td style="width: 10px;">:</td>
									<td><?php echo CHtml::encode($invoice->address); ?></td>
								</tr>
								<tr>
									<td style="width: 80px;">Postcode</td>
									<td style="width: 10px;">:</td>
									<td><?php echo CHtml::encode($invoice->zip_code); ?></td>
								</tr>
                                <tr>
                                    <td style="width: 80px;">Phone</td>
                                    <td style="width: 10px;">:</td>
                                    <td><?php echo CHtml::encode($invoice->phone); ?></td>
                                </tr>
                                <tr>
                                    <td style="width: 80px;">Mobile</td>
                                    <td style="width: 10px;">:</td>
                                    <td><?php echo CHtml::encode($invoice->mobile); ?></td>
                                </tr>
							</table>
						</div>
					</div>
				</div>
			</div>
		
			<div class="divtablecell hcolumn2">
				<div class="divtable">
					<table style="width: 350px;">
						<tr>
							<td>Natashine – for the clean that shines!<br/></td>
						</tr>
						<tr>
							<td style="text-align: justify;">
								We provide a total cleaning solution - a one stop shop
								covering all aspects of cleaning needs for residential,
								commercial, windows, carpets and fabric protection
								We provide immaculate service including free quotes,
								attention to detail, multi level insurance, highly trained
								cleaners and environmentally safe products.
							</td>
						</tr>
					</table>
				</div>
			</div>
		</div>
	</div>
	
	<div id="clear"></div>
	
	<table class="memo">
		<tr id="theader">
			<th>Services Provided</th>
			<th>Amount</th>
		</tr>
		<?php foreach ($invoice->invoiceDetails as $i => $detail): ?>
			<tr class="titems">
<!--				<td style="text-align: left"><?php //echo CHtml::encode(CHtml::value($detail, 'service.name')); ?></td>-->
				<td style="border-bottom: 2px solid; text-align: left; width: 80%"><?php echo CHtml::encode(CHtml::value($detail, 'memo')); ?></td>			
				<td style="border-bottom: 2px solid; text-align: right; width: 20%">
					<?php if ($detail->amount > 0.00): ?>
						AU$ <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'amount'))); ?>
					<?php endif; ?>
				</td>
			</tr>
		<?php endforeach; ?>
		<?php for ($j = 5, $i = $i % $j + 1; $j > $i; $j--): ?>
			<tr class="titems">
				<td>&nbsp;</td>
				<td>&nbsp;</td>
			</tr>
		<?php endfor; ?>
		<tr>
			<td style="border-top: 0px solid; border-left: 1px solid; border-right: 1px solid; font-weight: bold; text-align: right">Sub Total :</td>
			<td style="border-top: 0px solid; border-left: 1px solid; border-right: 1px solid; text-align: right; font-weight: bold">AU$ <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $invoice->subTotal)); ?></td>
		</tr>
		<tr>
			<td style="border-top: 2px solid; border-left: 1px solid; border-right: 1px solid; font-weight: bold; text-align: right">GST :</td>
			<td style="border-top: 2px solid; border-left: 1px solid; border-right: 1px solid; text-align: right; font-weight: bold">AU$ <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $invoice->calculatedTax)); ?></td>
		</tr>
		<tr>
			<td style="border-top: 2px solid; border-left: 1px solid; border-right: 1px solid; font-weight: bold; text-align: right">Total (including GST) :</td>
			<td style="border-top: 2px solid; border-left: 1px solid; border-right: 1px solid; text-align: right; font-weight: bold">AU$ <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $invoice->grandTotal)); ?></td>
		</tr>
	</table>
	
	<div id="text-bottom-invoice-1">
		“If you can’t see our job you can’t see the result”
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
								<td><?php echo CHtml::encode(CHtml::value($invoice, 'bank.bank')); ?></td>
							</tr>
							<tr>
								<td style="width: 150px;">Account Name</td>
								<td style="width: 10px;">:</td>
								<td><?php echo CHtml::encode(CHtml::value($invoice, 'bank.name')); ?></td>
							</tr>
							<tr>
								<td style="width: 150px;">BSB</td>
								<td style="width: 10px;">:</td>
								<td><?php echo CHtml::encode(CHtml::value($invoice, 'bank.bsb')); ?></td>
							</tr>
							<tr>
								<td style="width: 150px;">ACC No</td>
								<td style="width: 10px;">:</td>
								<td><?php echo CHtml::encode(CHtml::value($invoice, 'bank.number')); ?></td>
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
                            <?php echo CHtml::encode(CHtml::value($invoice, 'note')); ?>
<!--							The Payment is due for 30 days.
							Please include the invoice number
							on your bank transfer.-->
						</td>
					</tr>
				</table>
			</div>
		</div>
	</div>
</div>
