<?php
Yii::app()->clientScript->registerScript('create', '
	TIMESTAMP = ' . time() . '000;
    offset = new Date().getTime() - TIMESTAMP;
    setInterval(function() {
        var now = new Date();
        now.setTime(now.getTime() - offset);
        document.getElementById("clock").innerHTML = now;
    }, 1000);
');
?>

<h1>Employee's Attendance</h1>

<div id="clock" style="height: 20px"></div>

<div class="form" id="form_div">
	<?php $this->renderPartial('_form', array('statusList' => $statusList, 'reviewData' => $reviewData)); ?>
</div>
