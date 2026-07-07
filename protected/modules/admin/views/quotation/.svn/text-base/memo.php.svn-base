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
	<div class="memo_page"> 
		<div class="logo"><?php echo CHtml::image(Yii::app()->request->baseUrl.'/images/memo-logo.jpg'); ?></div> 
		<div class="right_header">
			<div class="title">NATASHINE Cleaning Services</div>
			<div class="desc">
				<div class="break">Mailing add: Broadway Post Office PO BOX 157, Broadway, NSW 2007</div>
				<div class="break">Mobile: 0411825288, 0433063939</div>
				<div class="break">Ph:02 96316663, Fax: 02 98967022</div>
				<div class="break">Email : <?php echo CHtml::label('cendra@c3n-natashine.com.au', '', array('class'=>'email')); ?></div>
			</div>
		</div>
	</div>
	
	<div class="border"></div>
	
	<div class="memonote">
		<div class="memonote-header">QUOTATION</div><br/>
		
		<div class="divtable">
			<div class="divtablecell hcolumn1">
				<div class="divtable">
						<div class="divtablerow">
							<div class="divtablecell info hcolumn1header">
								<table style="width: 380px;">
									<tr>
										<td style="width: 150px;">NO</td>
										<td style="width: 10px;">:</td>
										<td><?php echo CHtml::encode($quotation->getCodeNumber(QuotationHeader::CN_CONSTANT)); ?></td>
									</tr>
									<tr>
										<td style="width: 150px;">Date</td>
										<td style="width: 10px;">:</td>
										<td><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($quotation, 'date')))); ?></td>
									</tr>
									<tr>
										<td style="width: 100px;"></td>
										<td style="width: 10px;"></td>
										<td></td>
									</tr>
									<tr>
										<td style="width: 150px;">Customer's Name</td>
										<td style="width: 10px;">:</td>
										<td><?php echo CHtml::encode($quotation->name); ?></td>
									</tr>
									<tr>
										<td style="width: 150px;">Company's Name</td>
										<td style="width: 10px;">:</td>
										<td><?php echo CHtml::encode($quotation->company); ?></td>
									</tr>
									<tr>
										<td style="width: 150px;">Address</td>
										<td style="width: 10px;">:</td>
										<td><?php echo CHtml::encode($quotation->address); ?></td>
									</tr>
									<tr>
										<td style="width: 150px;">Zip Code</td>
										<td style="width: 10px;">:</td>
										<td><?php echo CHtml::encode($quotation->zip_code); ?></td>
									</tr>
									<tr>
										<td style="width: 150px;">Phone</td>
										<td style="width: 10px;">:</td>
										<td><?php echo CHtml::encode($quotation->phone); ?></td>
									</tr>
									<tr>
										<td style="width: 150px;">Mobile</td>
										<td style="width: 10px;">:</td>
										<td><?php echo CHtml::encode($quotation->mobile); ?></td>
									</tr>
								</table>
							</div>
						</div>
					</div>
				</div>
			<div class="divtablecell hcolumn2">
				<div class="divtable">
					<table style="width: 300px;">
						<tr>
							<td style="width: 150px;">Valid until</td>
							<td style="width: 10px;">:</td>
							<td><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($quotation, 'valid_date')))); ?></td>
						</tr>
						<tr>
							<td style="width: 150px;">Prepared By</td>
							<td style="width: 10px;">:</td>
							<td><?php echo CHtml::encode($quotation->admin->name); ?></td>
						</tr>
						<tr>
							<td colspan="3"></td>
						</tr>
						<tr>
							<td colspan="3">Natashine – for the clean that shines!</td>
						</tr>
						<tr>
							<td colspan="3" style="text-align: justify;">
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
<!--			<th>Description</th>-->
			<th>Services Provided</th>
			<th style="width: 20%; text-align: right">Amount</th>
		</tr>
		<?php foreach ($quotation->quotationDetails as $i => $detail): ?>
			<tr class="titems">
<!--				<td style="border-bottom: 2px solid; text-align: left"><?php //echo CHtml::encode(CHtml::value($detail, 'service.name')); ?></td>-->
				<td style="border-bottom: 2px solid; text-align: left; width: 80%"><?php echo CHtml::encode(CHtml::value($detail, 'memo')); ?></td>	
				<td style="border-bottom: 2px solid; text-align: right">
					<?php if ($detail->amount > 0.00): ?>
						<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'amount'))); ?>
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
			<td style="border-top: 0px solid; border-left: 1px solid; border-right: 1px solid; text-align: right; font-weight: bold"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $quotation->subTotal)); ?></td>
		</tr>
		<tr>
			<td style="border-top: 2px solid; border-left: 1px solid; border-right: 1px solid; font-weight: bold; text-align: right">GST :</td>
			<td style="border-top: 2px solid; border-left: 1px solid; border-right: 1px solid; text-align: right; font-weight: bold"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $quotation->calculatedTax)); ?></td>
		</tr>
		<tr>
			<td style="border-top: 2px solid; border-left: 1px solid; border-right: 1px solid; font-weight: bold; text-align: right">Total :</td>
			<td style="border-top: 2px solid; border-left: 1px solid; border-right: 1px solid; text-align: right; font-weight: bold"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $quotation->grandTotal)); ?></td>
		</tr>
	</table>
	<div id="text-bottom-1">“If you can’t see our job you can’t see the result”</div>
	<br/>
	<div id="text-bottom-2" style="">If you have any enquiries please contact our company.<br/>
	Thank You</div>
</div>