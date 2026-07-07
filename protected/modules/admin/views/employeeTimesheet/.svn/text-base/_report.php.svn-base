<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 15% }
	.width1-2 { width: 15% }
	.width1-3 { width: 15% }
	.width1-4 { width: 20% }
	.width1-5 { width: 35% }

	.width2-1 { width: 60% }
	.width2-2 { width: 20% }
	.width2-3 { width: 20% }
');
?>

<div style="font-weight: bold; text-align: center">
	<div style="font-size: larger">C3N-Natashine -- Employee's Timesheet Report</div>
	<div><?php echo CHtml::encode(CHtml::value($employee, 'name')); ?></div>
	<div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table style="border: 1px solid">
	<tr>
		<th style="background-color: #E9E9E9; text-align: center; border-bottom: 1px solid; border-right: 1px solid">Date</th>
		<th style="background-color: #E9E9E9; text-align: center; border-bottom: 1px solid; border-right: 1px solid">Time</th>
		<th style="background-color: #E9E9E9; text-align: center; border-bottom: 1px solid; border-right: 1px solid">Total</th>
		<th style="background-color: #E9E9E9; text-align: center; border-bottom: 1px solid">Status</th>
	</tr>
	<?php $sumWorkTime = ''; ?>
	<?php $sumTripTime = ''; ?>
	<?php $sumIdleTime = ''; ?>
	<?php $regularSumTripTime = ''; ?>
	<?php $regularSumIdleTime = ''; ?>
	<?php $extraSumTripTime = ''; ?>
	<?php $extraSumIdleTime = ''; ?>
	<?php foreach ($modelReport->dataProvider->getData() as $item): ?>
		<tr>
			<td style="border-right: 1px solid"><?php echo CHtml::encode($item['date']); ?></td>
			<td style="border-right: 1px solid"><?php echo CHtml::encode($item['check_in']); ?></td>
			<td style="border-right: 1px solid"><?php echo CHtml::encode($item['total']); ?></td>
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
	<caption style="border: 1px solid; font-weight: bold; text-align: center">TIMESHEET SUMMARY</caption>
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