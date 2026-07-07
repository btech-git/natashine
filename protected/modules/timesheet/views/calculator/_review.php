<table style="border: 1px solid">
	<tr style="background-color: skyblue">
		<th>Date</th>
		<th>Time</th>
		<th>Status</th>
	</tr>
	<?php foreach ($reviewData as $item): ?>
		<tr style="background-color: azure">
			<td><?php echo CHtml::encode($item['date']); ?></td>
			<td><?php echo CHtml::encode($item['check_in']); ?></td>
			<td><?php echo CHtml::encode($this->getWorkStatusName($item['activity_status'])); ?></td>
		</tr>
	<?php endforeach; ?>
</table>