<?php

class CalculatorController extends Controller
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
		if ($filterChain->action->id === 'ajaxHtmlBreak' || $filterChain->action->id === 'ajaxHtmlStop' || $filterChain->action->id === 'ajaxHtmlTrip'|| $filterChain->action->id === 'ajaxHtmlWork'|| $filterChain->action->id === 'create'|| $filterChain->action->id === 'index')
		{
			if (!Yii::app()->user->checkAccess('administrator'))
				$this->redirect(array('/site/login'));
		}

		$filterChain->run();
	}
	
	public function actionIndex()
	{
		$this->render('index');
	}
	
	public function actionCreate()
	{
		$statusList = $this->makeStatusList();
		$reviewData = $this->makeReviewData();

		$this->render('create', array(
			'statusList' => $statusList,
			'reviewData' => $reviewData,
		));
	}
	
	public function actionAjaxHtmlWork()
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$time = date('H:i:s');
			
			$employeeTimesheet = EmployeeTimesheet::model()->findByAttributes(array('employee_id' => Yii::app()->user->id), array('order' => 'id DESC'));
			if ($employeeTimesheet === null || $employeeTimesheet->activity_status !== 1)
			{
				$model = new EmployeeTimesheet();
				$model->date = date('Y-m-d');
				$model->check_in = $time;
				$model->check_out = null;
				$model->activity_status = 1;
				$model->employee_id = Yii::app()->user->id;
				$model->save();
			}
			
			if ($employeeTimesheet !== null)
			{
				$employeeTimesheet->check_out = $time;
				$employeeTimesheet->save();
			}
			
			$statusList = $this->makeStatusList();
			$reviewData = $this->makeReviewData();

			$this->renderPartial('_form', array(
				'statusList' => $statusList,
				'reviewData' => $reviewData,
			));
		}
	}
	
	public function actionAjaxHtmlTrip()
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$time = date('H:i:s');
			
			$employeeTimesheet = EmployeeTimesheet::model()->findByAttributes(array('employee_id' => Yii::app()->user->id), array('order' => 'id DESC'));
			if ($employeeTimesheet !== null && $employeeTimesheet->activity_status !== 2)
			{
				$model = new EmployeeTimesheet();
				$model->date = date('Y-m-d');
				$model->check_in = $time;
				$model->check_out = null;
				$model->activity_status = 2;
				$model->employee_id = Yii::app()->user->id;
				$model->save();
			}
			
			if ($employeeTimesheet !== null)
			{
				$employeeTimesheet->check_out = $time;
				$employeeTimesheet->save();
			}
			
			$statusList = $this->makeStatusList();
			$reviewData = $this->makeReviewData();

			$this->renderPartial('_form', array(
				'statusList' => $statusList,
				'reviewData' => $reviewData,
			));
		}
	}
	
	public function actionAjaxHtmlBreak()
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$time = date('H:i:s');
			
			$employeeTimesheet = EmployeeTimesheet::model()->findByAttributes(array('employee_id' => Yii::app()->user->id), array('order' => 'id DESC'));
			if ($employeeTimesheet !== null && $employeeTimesheet->activity_status !== 3)
			{
				$model = new EmployeeTimesheet();
				$model->date = date('Y-m-d');
				$model->check_in = $time;
				$model->check_out = null;
				$model->activity_status = 3;
				$model->employee_id = Yii::app()->user->id;
				$model->save();
			}
			
			if ($employeeTimesheet !== null)
			{
				$employeeTimesheet->check_out = $time;
				$employeeTimesheet->save();
			}
			
			$statusList = $this->makeStatusList();
			$reviewData = $this->makeReviewData();

			$this->renderPartial('_form', array(
				'statusList' => $statusList,
				'reviewData' => $reviewData,
			));
		}
	}
	
	public function actionAjaxHtmlStop()
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$time = date('H:i:s');
			
			$employeeTimesheet = EmployeeTimesheet::model()->findByAttributes(array('employee_id' => Yii::app()->user->id), array('order' => 'id DESC'));
			if ($employeeTimesheet !== null && $employeeTimesheet->activity_status !== 4)
			{
				$model = new EmployeeTimesheet();
				$model->date = date('Y-m-d');
				$model->check_in = $time;
				$model->check_out = null;
				$model->activity_status = 4;
				$model->employee_id = Yii::app()->user->id;
				$model->save();
			}
			
			if ($employeeTimesheet !== null)
			{
				$employeeTimesheet->check_out = $time;
				$employeeTimesheet->save();
			}
			
			$statusList = $this->makeStatusList();
			$reviewData = $this->makeReviewData();

			$this->renderPartial('_form', array(
				'statusList' => $statusList,
				'reviewData' => $reviewData,
			));
		}
	}
	
	public function makeStatusList()
	{
		$employeeTimesheet = EmployeeTimesheet::model()->findByAttributes(array('employee_id' => Yii::app()->user->id), array('order' => 'id DESC'));

		if ($employeeTimesheet !== null && (int)$employeeTimesheet->activity_status === 1)
		{
			$statusList = array(true, false, false, false);
		}
		else if ($employeeTimesheet !== null && (int)$employeeTimesheet->activity_status === 2)
		{
			$statusList = array(false, true, false, false);
		}
		else if ($employeeTimesheet !== null && (int)$employeeTimesheet->activity_status === 3)
		{
			$statusList = array(false, false, true, false);
		}
		else
		{
			$statusList = array(false, true, true, true);
		}
		
		return $statusList;
	}
	
	public function makeReviewData()
	{
		$sql = SqlGenerator::attendanceData();
		$reviewData = Yii::app()->db->createCommand($sql)->queryAll(true, array(':date' => date('Y-m-d'), ':employee_id' => Yii::app()->user->id));
		
		return $reviewData;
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