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
	<div  class="logo"> <?php echo CHtml::image(Yii::app()->request->getBaseUrl(true).'/images/memo-logo.jpg'); ?></div> 
	<div class="right_header">
		<div class="title">NATASHINE Cleaning Services</div>
		<div class="desc">
			<div>Mailing add: Broadway Post Office PO BOX 157, Broadway, NSW 2007</div>
			<div class="text-desc">Mobile: 0411825288, 0433063939</div>
			<div class="text-desc">Ph:02 96316663, Fax: 02 98967022</div>
			<div class="text-desc">Email : <?php echo CHtml::label('cendra@c3n-natashine.com.au', '', array('class'=>'email')); ?></div>
			<div class="text-desc">ABN : 18089910171</div>
		</div>
	</div>
</div>

<div style="margin-top: 250px" class="border"></div>
		
<div class="memonote-header">RECEIPT</div>
<div style="margin-left: 5px">DATE: <?php echo CHtml::encode($date); ?></div>
<br />
<div class="memonote-header">Ship To</div>
		
<div class="divtable">
	<div class="divtablecell hcolumn1">
		<div class="divtable">
			<div class="divtablerow">
				<div class="divtablecell info hcolumn1header">
					<table style="width: 450px;">
						<tr>
							<td style="width: 80px;">Name</td>
							<td style="width: 10px;">:</td>
							<td style="width: auto;"><?php echo CHtml::encode(CHtml::value($employee, 'name')); ?></td>
						</tr>
						<tr>
							<td style="width: 80px;">Address</td>
							<td style="width: 10px;">:</td>
							<td><?php echo CHtml::encode(CHtml::value($employee, 'address')); ?></td>
						</tr>
						<tr>
							<td style="width: 80px;">Phone</td>
							<td style="width: 10px;">:</td>
							<td><?php echo CHtml::encode(CHtml::value($employee, 'phone')); ?></td>
						</tr>
						<tr>
							<td style="width: 80px;">Mobile</td>
							<td style="width: 10px;">:</td>
							<td><?php echo CHtml::encode(CHtml::value($employee, 'mobile')); ?></td>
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
	
<div id="clear"></div>

<table style="border: 1px solid">
	<tr>
		<th style="border-bottom: 1px solid">Time</th>
		<th style="border-bottom: 1px solid">Total</th>
		<th style="border-bottom: 1px solid">Status</th>
	</tr>
	<?php $sumWorkTime = ''; ?>
	<?php $sumTripTime = ''; ?>
	<?php $sumIdleTime = ''; ?>
	<?php $regularSumTripTime = ''; ?>
	<?php $regularSumIdleTime = ''; ?>
	<?php $extraSumTripTime = ''; ?>
	<?php $extraSumIdleTime = ''; ?>
	<?php foreach ($reviewData as $item): ?>
		<tr>
			<td><?php echo CHtml::encode($item['check_in']); ?></td>
			<td><?php echo CHtml::encode($item['total']); ?></td>
			<td><?php echo CHtml::encode($this->getWorkStatusName($item['activity_status'])); ?></td>
		</tr>

		<?php if ((int)$item['activity_status'] === 1): ?>
			<?php $sumWorkTime = $this->totalTime($sumWorkTime, $item['total']); ?>
		<?php elseif ((int)$item['activity_status'] === 2): ?>
			<?php $sumTripTime = $this->totalTime($sumTripTime, $item['total']); ?>
			<?php $regularSumTripTime = $this->totalTime($regularSumTripTime, $this->tripTimeToRegularTime($item['total'])); ?>
			<?php $extraSumTripTime = $this->totalTime($extraSumTripTime, $this->tripTimeToExtraTime($item['total'])); ?>
		<?php elseif ((int)$item['activity_status'] === 3): ?>
			<?php $sumIdleTime = $this->totalTime($sumIdleTime, $item['total']); ?>
			<?php $regularSumIdleTime = $this->totalTime($regularSumIdleTime, $this->breakTimeToRegularTime($item['total'])); ?>
			<?php $extraSumIdleTime = $this->totalTime($extraSumIdleTime, $this->breakTimeToExtraTime($item['total'])); ?>
		<?php endif; ?>
	<?php endforeach; ?>
</table>

<?php $regularSumTime = $this->totalTime($regularSumTripTime, $regularSumIdleTime); ?>
<?php $extraSumTime = $this->totalTime($extraSumTripTime, $extraSumIdleTime); ?>
<?php //$finalWorkTime = $this->totalTime($regularSumTime, $sumWorkTime); ?>
<?php $finalWorkTime = $this->totalTime($extraSumTime, $sumWorkTime); ?>

<?php $employeeSalary = ($employee === null) ? 0.00 : $employee->salary; ?>

<table style="border: 1px solid">
	<caption style="border: 1px solid; font-weight: bold">SUMMARY</caption>
	<tr>
		<td>Total Work</td>
		<td><?php echo CHtml::encode($sumWorkTime); ?></td>
	</tr>
<!--	<tr>
		<td>Total Trip</td>
		<td><?php //echo CHtml::encode($sumTripTime); ?></td>
	</tr>
	<tr>
		<td>Total Break</td>
		<td><?php //echo CHtml::encode($sumIdleTime); ?></td>
	</tr>
	<tr>
		<td>Regular Trip Time</td>
		<td><?php //echo CHtml::encode($regularSumTripTime); ?></td>
	</tr>
	<tr>
		<td>Regular Break Time</td>
		<td><?php //echo CHtml::encode($regularSumIdleTime); ?></td>
	</tr>-->
	<tr>
		<td>Extra Trip Time</td>
		<td><?php echo CHtml::encode($extraSumTripTime); ?></td>
	</tr>
	<tr>
		<td>Extra Break Time</td>
		<td><?php echo CHtml::encode($extraSumIdleTime); ?></td>
	</tr>
	<tr>
		<td style="font-weight: bold">Final Work Time</td>
		<td style="font-weight: bold"><?php echo CHtml::encode($finalWorkTime); ?></td>
	</tr>
	<tr>
		<td>Base Salary /hour</td>
		<td>AU$ <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $employeeSalary)); ?></td>
	</tr>
	<tr>
		<td style="font-weight: bold">Total Salary</td>
		<td style="font-weight: bold">AU$ <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $this->finalWorkTimeToHours($finalWorkTime) * $employeeSalary)); ?></td>
	</tr>
</table>
