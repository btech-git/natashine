<h1>View Employee Attendance</h1>

<?php echo CHtml::beginForm(array(''), 'GET'); ?>

<div>
	<?php echo CHtml::label('Employee', false); ?>
	<?php echo CHtml::dropDownList('EmployeeId', $employeeId, CHtml::listData(Employee::model()->findAll(), 'id', 'name'), array('empty' => '-- Choose Employee --')); ?>
	<?php echo CHtml::label('Date', false); ?>
	<?php
		$this->widget('zii.widgets.jui.CJuiDatePicker', array(
			'name' => 'Date',
			'value' => $date,
			// additional javascript options for the date picker plugin
			'options' => array(
				'dateFormat' => 'yy-mm-dd',
				'maxDate' => 0,
			),
			'htmlOptions' => array(
				'readonly' => true,
			),
		));
	?>
	<?php echo CHtml::submitButton('Search'); ?>
</div>

<?php echo CHtml::endForm(); ?>

<br />
<hr />

<table style="border: 1px solid">
	<tr style="background-color: skyblue">
		<th>Time In</th>
		<th>Time Out</th>
		<th>Total</th>
		<th>Status</th>
		<th></th>
	</tr>
	<?php $sumWorkTime = ''; ?>
	<?php $sumTripTime = ''; ?>
	<?php $sumIdleTime = ''; ?>
	<?php $regularSumTripTime = ''; ?>
	<?php $regularSumIdleTime = ''; ?>
	<?php $extraSumTripTime = ''; ?>
	<?php $extraSumIdleTime = ''; ?>
	<?php foreach ($reviewData as $item): ?>
		<?php if ((int)$item['activity_status'] === 1): ?>
			<?php $extraTime = 0; ?>
		<?php elseif ((int)$item['activity_status'] === 2): ?>
			<?php $extraTime = $this->tripTimeToExtraTime($item['total']); ?>
		<?php elseif ((int)$item['activity_status'] === 3): ?>
			<?php $extraTime = $this->breakTimeToExtraTime($item['total']); ?>
		<?php endif; ?>
	
		<tr style="background-color: azure">
			<td><?php echo CHtml::encode($item['check_in']); ?></td>
			<td><?php echo CHtml::encode($item['check_out']); ?></td>
			<td><?php echo CHtml::encode($item['total']); ?></td>
			<td><?php echo CHtml::encode($this->getWorkStatusName($item['activity_status'])); ?></td>
			<td><?php echo CHtml::link('Update', array('update', 'id' => $item['id']), array('target'=>'_blank')); ?></td>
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
	<caption style="border: 1px solid">SUMMARY</caption>
	<tr style="background-color: azure">
		<td>Total Work</td>
		<td><?php echo CHtml::encode($sumWorkTime); ?></td>
	</tr>
<!--	<tr style="background-color: azure">
		<td>Total Trip</td>
		<td><?php //echo CHtml::encode($sumTripTime); ?></td>
	</tr>
	<tr style="background-color: azure">
		<td>Total Break</td>
		<td><?php //echo CHtml::encode($sumIdleTime); ?></td>
	</tr>
	<tr style="background-color: azure">
		<td>Regular Trip Time</td>
		<td><?php //echo CHtml::encode($regularSumTripTime); ?></td>
	</tr>
	<tr style="background-color: azure">
		<td>Regular Break Time</td>
		<td><?php //echo CHtml::encode($regularSumIdleTime); ?></td>
	</tr>-->
	<tr style="background-color: azure">
		<td>Extra Trip Time</td>
		<td><?php echo CHtml::encode($extraSumTripTime); ?></td>
	</tr>
	<tr style="background-color: azure">
		<td>Extra Break Time</td>
		<td><?php echo CHtml::encode($extraSumIdleTime); ?></td>
	</tr>
	<tr style="background-color: azure">
		<td style="font-weight: bold">Final Work Time</td>
		<td style="font-weight: bold"><?php echo CHtml::encode($finalWorkTime); ?></td>
	</tr>
	<tr style="background-color: azure">
		<td>Base Salary /hour</td>
		<td>AU$ <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $employeeSalary)); ?></td>
	</tr>
	<tr style="background-color: azure">
		<td style="font-weight: bold">Total Salary</td>
		<td style="font-weight: bold">AU$ <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $this->finalWorkTimeToHours($finalWorkTime) * $employeeSalary)); ?></td>
	</tr>
</table>

<div id="link">
	<?php echo CHtml::link('Print Receipt', array('memo', 'employeeId' => $employeeId, 'date' => $date), array('target'=>'_blank')); ?>
</div>
