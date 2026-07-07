<?php
$this->breadcrumbs = array(
	'Employee Attendance'=>array('admin'),
	'Update',
);

$this->menu = array(
	array('label'=>'View Employee Attendance'),
);
?>

<h1>Update Employee Attendance</h1>

<?php echo CHtml::beginForm(); ?>
	<div>
		<?php echo CHtml::dropDownList('EmployeeId', $employeeId, CHtml::listData(Employee::model()->findAll(), 'id', 'name'), array('empty' => '-- Choose Employee --')); ?>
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
		<?php echo CHtml::submitButton('Find Employee\'s Timesheet', array('name' => 'Find')); ?>
	</div>

<br /><hr />

	<table style="border: 1px solid">
		<caption>Attendance</caption>
		<tr style="background-color: skyblue">
			<th>In</th>
			<th>Out</th>
			<th>Total</th>
		</tr>
		<?php if ($employeeAttendance !== null): ?>
			<?php $checkIn = CHtml::value($employeeAttendance, 'check_in'); ?>
			<?php $checkOut = CHtml::value($employeeAttendance, 'check_out'); ?>
			<tr style="background-color: azure">
				<td><?php echo CHtml::encode($checkIn); ?></td>
				<td>
					<?php echo CHtml::activeDropDownList($employeeAttendance, 'hour', $this->timeRange(0, 23)); ?>:
					<?php echo CHtml::activeDropDownList($employeeAttendance, 'minute', $this->timeRange(0, 59)); ?>:
					<?php echo CHtml::activeDropDownList($employeeAttendance, 'second', $this->timeRange(0, 59)); ?>
					<?php echo CHtml::error($employeeAttendance, 'check_out'); ?>
				</td>
				<td><?php echo CHtml::encode($this->totalTime($checkIn, $checkOut)); ?></td>
			</tr>
		<?php endif; ?>
	</table>

	<table style="border: 1px solid">
		<caption>Work</caption>
		<tr style="background-color: skyblue">
			<th>In</th>
			<th>Out</th>
			<th>Total</th>
		</tr>
		<?php foreach ($employeeWorks as $i => $employeeWork): ?>
			<?php $checkIn = CHtml::value($employeeWork, 'check_in'); ?>
			<?php $checkOut = CHtml::value($employeeWork, 'check_out'); ?>
			<tr style="background-color: azure">
				<td><?php echo CHtml::encode($checkIn); ?></td>
				<td>
					<?php echo CHtml::activeDropDownList($employeeWork, "[$i]hour", $this->timeRange(0, 23)); ?>:
					<?php echo CHtml::activeDropDownList($employeeWork, "[$i]minute", $this->timeRange(0, 59)); ?>:
					<?php echo CHtml::activeDropDownList($employeeWork, "[$i]second", $this->timeRange(0, 59)); ?>
					<?php echo CHtml::error($employeeWork, 'check_out'); ?>
				</td>
				<td><?php echo CHtml::encode($this->totalTime($checkIn, $checkOut)); ?></td>
			</tr>
		<?php endforeach; ?>
	</table>

	<table style="border: 1px solid">
		<caption>Break</caption>
		<tr style="background-color: skyblue">
			<th>In</th>
			<th>Out</th>
			<th>Total</th>
		</tr>
		<?php foreach ($employeeBreaks as $i => $employeeBreak): ?>
			<?php $checkIn = CHtml::value($employeeBreak, 'check_in'); ?>
			<?php $checkOut = CHtml::value($employeeBreak, 'check_out'); ?>
			<tr style="background-color: azure">
				<td><?php echo CHtml::encode($checkIn); ?></td>
				<td>
					<?php echo CHtml::activeDropDownList($employeeBreak, "[$i]hour", $this->timeRange(0, 23)); ?>:
					<?php echo CHtml::activeDropDownList($employeeBreak, "[$i]minute", $this->timeRange(0, 59)); ?>:
					<?php echo CHtml::activeDropDownList($employeeBreak, "[$i]second", $this->timeRange(0, 59)); ?>
					<?php echo CHtml::error($employeeBreak, 'check_out'); ?>
				</td>
				<td><?php echo CHtml::encode($this->totalTime($checkIn, $checkOut)); ?></td>
			</tr>
		<?php endforeach; ?>
	</table>

	<?php echo CHtml::submitButton('Submit', array('name' => 'Submit')); ?>

<?php echo CHtml::endForm(); ?>