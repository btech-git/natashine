<?php

class TimesheetController extends CrudController
{
	public function filters()
	{
		return array(
			'access',
		);
	}

	public function filterAccess($filterChain)
	{
		if ($filterChain->action->id === 'admin' || $filterChain->action->id === 'create' || $filterChain->action->id === 'update'|| $filterChain->action->id === 'view')
		{
			if (!Yii::app()->user->checkAccess('administrator'))
				$this->redirect(array('/site/login'));
		}

		$filterChain->run();
	}

	public function actionUpdate()
	{
		$date = isset($_POST['Date']) ? $_POST['Date'] : '';
		$employeeId = isset($_POST['EmployeeId']) ? $_POST['EmployeeId'] : '';
		
		$employeeAttendance = EmployeeAttendance::model()->findByAttributes(array('date' => $date, 'employee_id' => $employeeId));
		$employeeWorks = array();
		$employeeBreaks = array(); 
		
		if ($employeeAttendance !== null)
		{
			$employeeWorks = EmployeeWork::model()->findAllByAttributes(array('employee_attendance_id' => $employeeAttendance->id));
			$employeeBreaks = EmployeeBreak::model()->findAllByAttributes(array('employee_attendance_id' => $employeeAttendance->id));
		}
		
		if (isset($_POST['Submit']) && $employeeAttendance !== null)
		{
			$this->loadState($employeeAttendance, $employeeWorks, $employeeBreaks);
			
			$dbTransaction = Yii::app()->db->beginTransaction();
			try
			{
				$valid = $employeeAttendance->validate(array('check_out')) && $employeeAttendance->update(array('check_out'));
				foreach ($employeeWorks as $employeeWork)
					$valid = $employeeWork->validate(array('check_out')) && $employeeWork->update(array('check_out')) && $valid;
				foreach ($employeeBreaks as $employeeBreak)
					$valid = $employeeBreak->validate(array('check_out')) && $employeeBreak->update(array('check_out')) && $valid;
				
				if ($valid)
				{
					$dbTransaction->commit();
					$this->redirect(array('view'));
				}
				else
					throw new CDbException('Data Failed to Update');
			}
			catch (Exception $e)
			{
				$dbTransaction->rollback();
			}
		}
		
		$this->render('update', array(
			'employeeAttendance'=>$employeeAttendance,
			'employeeWorks'=>$employeeWorks,
			'employeeBreaks'=>$employeeBreaks,
			'date' => $date,
			'employeeId' => $employeeId,
		));
	}
	
	public function loadState($employeeAttendance, $employeeWorks, $employeeBreaks)
    {
        if (isset($_POST['EmployeeAttendance']))
        {
            $employeeAttendance->hour = $_POST['EmployeeAttendance']['hour'];
			$employeeAttendance->minute = $_POST['EmployeeAttendance']['minute'];
			$employeeAttendance->second = $_POST['EmployeeAttendance']['second'];
			
			$employeeAttendance->check_out = $this->implodeTime($employeeAttendance->hour, $employeeAttendance->minute, $employeeAttendance->second);
        }
        if (isset($_POST['EmployeeWork']))
        {
            foreach ($_POST['EmployeeWork'] as $i => $item)
            {
                if (isset($employeeWorks[$i]))
				{
                    $employeeWorks[$i]->hour = $item['hour'];
					$employeeWorks[$i]->minute = $item['minute'];
					$employeeWorks[$i]->second = $item['second'];
					
					$employeeWorks[$i]->check_out = $this->implodeTime($employeeWorks[$i]->hour, $employeeWorks[$i]->minute, $employeeWorks[$i]->second);
				}
            }
        }
		if (isset($_POST['EmployeeBreak']))
        {
            foreach ($_POST['EmployeeBreak'] as $i => $item)
            {
                if (isset($employeeBreaks[$i]))
				{
                    $employeeBreaks[$i]->hour = $item['hour'];
					$employeeBreaks[$i]->minute = $item['minute'];
					$employeeBreaks[$i]->second = $item['second'];
					
					$employeeBreaks[$i]->check_out = $this->implodeTime($employeeBreaks[$i]->hour, $employeeBreaks[$i]->minute, $employeeBreaks[$i]->second);
				}
            }
        }
	}
	
	public function implodeTime($hour, $minute, $second)
	{
		$hour = str_pad($hour, 2, '0', STR_PAD_LEFT);
		$minute = str_pad($minute, 2, '0', STR_PAD_LEFT);
		$second = str_pad($second, 2, '0', STR_PAD_LEFT);

		return implode(':', array($hour, $minute, $second));
	}
	
	public function timeRange($start, $end, $step = 1)
	{
		$range = array();
		
		for ($i = $start; $i <= $end; $i += $step)
		{
			$value = str_pad($i, 2, '0', STR_PAD_LEFT);
			$range[$value] = $value;
		}

		return $range;
	}
	
	public function totalTime($start, $end)
	{
		$start = ($start === null || $start === '') ? '00:00:00' : $start;
		$end = ($end === null || $end === '') ? '00:00:00' : $end;
		
		list($hourStart, $minuteStart, $secondStart) = explode(':', $start);
		list($hourEnd, $minuteEnd, $secondEnd) = explode(':', $end);
		
		$startSeconds = $hourStart * 3600 + $minuteStart * 60 + $secondStart;
		$endSeconds = $hourEnd * 3600 + $minuteEnd * 60 + $secondEnd;
		
		$secondsDiff = $endSeconds - $startSeconds;
		
		if ($secondsDiff < 0)
			return '';
		else
		{
			$hourDiff = intval($secondsDiff / 3600);
			$minuteDiff = intval(($secondsDiff % 3600) / 60);
			$secondDiff = ($secondsDiff % 3600) % 60;

			$hour = str_pad($hourDiff, 2, '0', STR_PAD_LEFT);
			$minute = str_pad($minuteDiff, 2, '0', STR_PAD_LEFT);
			$second = str_pad($secondDiff, 2, '0', STR_PAD_LEFT);

			return implode(':', array($hour, $minute, $second));
		}
	}
}