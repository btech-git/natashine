<?php

class ReviewController extends CrudController
{
	public $layout = '/layouts/column1';

	public function filters()
	{
		return array(
//			'access',
		);
	}

	public function filterAccess($filterChain)
	{
		if ($filterChain->action->id === 'summary')
		{
			if (!Yii::app()->user->checkAccess('administrator'))
				$this->redirect(array('/login'));
		}

		$filterChain->run();
	}
	
	public function actionSummary()
	{
		$date = isset($_GET['Date']) ? $_GET['Date'] : '';
		$employeeId = Yii::app()->user->id;
		$employee = Employee::model()->findByPk($employeeId);
		
		$reviewData = $this->makeReviewData($date, $employeeId);
		
		$this->render('summary', array(
			'reviewData'=>$reviewData,
			'date'=>$date,
			'employeeId'=>$employeeId,
			'employee' => $employee,
		));
	}
	
	public function loadModel($id)
	{
		$model = EmployeeTimesheet::model()->resetScope()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
	
	public function makeReviewData($date, $employeeId)
	{
		$sql = SqlGenerator::attendanceData();
		$reviewData = Yii::app()->db->createCommand($sql)->queryAll(true, array(':date' => $date, ':employee_id' => $employeeId));
		
		return $reviewData;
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
	
	public function timeToSeconds($time)
	{
		$time = ($time === null || $time === '') ? '00:00:00' : $time;
		list($hour, $minute, $second) = explode(':', $time);
		$seconds = $hour * 3600 + $minute * 60 + $second;
		
		return $seconds;
	}
	
	public function secondsToTime($seconds)
	{
		$hourNum = intval($seconds / 3600);
		$minuteNum = intval(($seconds % 3600) / 60);
		$secondNum = ($seconds % 3600) % 60;

		$hour = str_pad($hourNum, 2, '0', STR_PAD_LEFT);
		$minute = str_pad($minuteNum, 2, '0', STR_PAD_LEFT);
		$second = str_pad($secondNum, 2, '0', STR_PAD_LEFT);

		$time = implode(':', array($hour, $minute, $second));
		
		return $time;
	}
	
	public function totalTime($start, $end, $isSum = true)
	{
		$startSeconds = $this->timeToSeconds($start);
		$endSeconds = $this->timeToSeconds($end);
		
		if ($isSum)
			$secondsDiff = $endSeconds + $startSeconds;
		else 
			$secondsDiff = $endSeconds - $startSeconds;
		
		if ($secondsDiff < 0)
			return '';
		else
		{
			$time = $this->secondsToTime($secondsDiff);
			
			return $time;
		}
	}
	
	public function finalWorkTimeToHours($time)
	{
		$time = ($time === null || $time === '') ? '00:00:00' : $time;
		$time = substr_replace($time, '00', 6, 2);
		$seconds = $this->timeToSeconds($time);
		$hours = $seconds / 3600;
		
		return $hours;
	}
	
	public function breakTimeToRegularTime($time)
	{
		$time = ($time === null || $time === '') ? '00:00:00' : $time;
		$time = substr_replace($time, '00', 6, 2);
		if ($time >= '00:06:00')
			$time = '';
		
		return ($time === '') ? '00:00:00' : $time;
	}
	
	public function tripTimeToRegularTime($time)
	{
		$time = ($time === null || $time === '') ? '00:00:00' : $time;
		$time = substr_replace($time, '00', 6, 2);
		if ($time >= '00:16:00')
			$time = '00:15:00';
		
		return ($time === '') ? '00:00:00' : $time;
	}
	
	public function breakTimeToExtraTime($time)
	{
		$time = ($time === null || $time === '') ? '00:00:00' : $time;
		$time = substr_replace($time, '00', 6, 2);
		if ($time > '00:05:00')
			$time = '';
		
		return ($time === '') ? '00:00:00' : $time;
	}
	
	public function tripTimeToExtraTime($time)
	{
		$time = ($time === null || $time === '') ? '00:00:00' : $time;
		$time = substr_replace($time, '00', 6, 2);
		
		if ($time < '00:16:00')
			$time = $time;
//		elseif ($time > '00:15:00' && $time < '00:31:00')
//			$time = '00:15:00';
		elseif ($time > '00:15:00')
		{
			$seconds = $this->timeToSeconds($time);
            $quarterMinutesInSeconds = 15 * 60;
			
			$secondsHalf = (($seconds - $quarterMinutesInSeconds) / 2) + $quarterMinutesInSeconds;

			$time = $this->secondsToTime($secondsHalf);
		}
		
		return ($time === '') ? '00:00:00' : $time;
	}
	
	public function getWorkStatusName($workStatus)
	{
		switch ($workStatus)
		{
			case 1:
				return 'Work';
			case 2:
				return 'Trip';
			case 3:
				return 'Break';
			case 4:
				return 'Stop';
			default:
				return '';
		}
	}
}
