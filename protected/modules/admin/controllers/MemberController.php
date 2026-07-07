<?php

class MemberController extends CrudController
{
	public function filters()
	{
		return array(
			'access',
		);
	}

	public function filterAccess($filterChain)
	{
		if ($filterChain->action->id === 'admin' || $filterChain->action->id === 'create' || $filterChain->action->id === 'delete'|| $filterChain->action->id === 'update' || $filterChain->action->id === 'view' || $filterChain->action->id === 'changePassword')
		{
			if (!Yii::app()->user->checkAccess('administrator'))
				$this->redirect(array('/site/login'));
		}

		$filterChain->run();
	}

	public function actionView($id)
	{
		$this->render('view', array(
			'model'=>$this->loadModel($id),
		));
	}

	public function actionCreate()
	{
		$model = new Member;
		
		$model->generateCodeNumber(date('Y'));

		if (isset($_POST['Member']))
		{
			$model->attributes = $_POST['Member'];
//			$model->member_id = Yii::app()->user->id;
			if ($model->save())
				$this->redirect(array('view', 'id'=>$model->id));
		}

		$this->render('create', array(
			'model'=>$model,
		));
	}

	public function actionUpdate($id)
	{
		$model = $this->loadModel($id);

		if (isset($_POST['Member']))
		{
			$model->attributes = $_POST['Member'];
//			$model->admin_id = Yii::app()->user->id;
			if ($model->save())
				$this->redirect(array('view', 'id'=>$model->id));
		}

		$this->render('update', array(
			'model'=>$model,
		));
	}

	public function actionAdmin()
	{
		$model = new Member('search');
		$model->unsetAttributes();
		if (isset($_GET['Member']))
			$model->attributes = $_GET['Member'];
		
		$dataProvider = $model->search();
		$dataProvider->criteria->scopes = array('resetScope');
		
		if (isset($_GET['SaveExcel']))
		{
			$members = Member::model()->findAll();
			$this->saveToExcel($members);
		}
		
		$this->render('admin', array(
			'model'=>$model,
			'dataProvider' => $dataProvider,
		));
	}
	
	public function actionHierarchy($id)
	{
		$this->render('hierarchy', array(
			'member' => $this->loadModel($id),
		));
	}
	
	public function actionChangePassword($id)
	{
		$model = $this->loadModel($id);
		$model->scenario = 'changePassword';
		if (isset($_POST['Member']))
		{
			$model->attributes = $_POST['Member'];
			$validateFields = array('current_password', 'new_password', 'confirm_password');
			$updateFields = array('password', 'salt');
			
			if ($model->validate($validateFields) && $model->update($updateFields))			
				$this->redirect(array('view', 'id'=>$model->id));
		}

		$this->render('changePassword', array(
			'model'=>$model,
		));
	}
	
	protected function saveToExcel($members)
	{
		spl_autoload_unregister(array('YiiBase', 'autoload'));
		include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
		spl_autoload_register(array('YiiBase', 'autoload'));

		$objPHPExcel = new PHPExcel();

		$documentProperties = $objPHPExcel->getProperties();
		$documentProperties->setCreator('Natashine');
		$documentProperties->setTitle('Data Member');

		$worksheet = $objPHPExcel->setActiveSheetIndex(0);
		$worksheet->setTitle('Member');

		$worksheet->getColumnDimension('A')->setAutoSize(true);
		$worksheet->getColumnDimension('B')->setAutoSize(true);
		$worksheet->getColumnDimension('C')->setAutoSize(true);
		$worksheet->getColumnDimension('D')->setAutoSize(true);
		$worksheet->getColumnDimension('E')->setAutoSize(true);
		$worksheet->getColumnDimension('F')->setAutoSize(true);
		$worksheet->getColumnDimension('G')->setAutoSize(true);
		$worksheet->getColumnDimension('H')->setAutoSize(true);
		$worksheet->getColumnDimension('I')->setAutoSize(true);
		$worksheet->getColumnDimension('J')->setAutoSize(true);

		$worksheet->mergeCells('A1:J1');
		$worksheet->mergeCells('A2:J2');
		$worksheet->mergeCells('A3:J3');

		$worksheet->getStyle('A1:J4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$worksheet->getStyle('A1:J4')->getFont()->setBold(true);

		$worksheet->setCellValue('A1', 'Natashine');
		$worksheet->setCellValue('A2', 'Data Member');

		$worksheet->setCellValue('A4', 'Identity Number #');
		$worksheet->setCellValue('B4', 'First Name');
		$worksheet->setCellValue('C4', 'Last Name');
		$worksheet->setCellValue('D4', 'Address');
		$worksheet->setCellValue('E4', 'City');
		$worksheet->setCellValue('F4', 'Phone');
		$worksheet->setCellValue('G4', 'Fax');
		$worksheet->setCellValue('H4', 'Email');
		$worksheet->setCellValue('I4', 'Member');
		$worksheet->setCellValue('J4', 'Status');

		$worksheet->getStyle('A4:J4')->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

		$counter = 5;
		foreach ($members as $header)
		{
			$worksheet->setCellValue("A{$counter}", $header->getCodeNumber(Member::CN_CONSTANT));
			$worksheet->setCellValue("B{$counter}", $header->first_name);
			$worksheet->setCellValue("C{$counter}", $header->last_name);
			$worksheet->setCellValue("D{$counter}", $header->address);
			$worksheet->setCellValue("E{$counter}", $header->city);
			$worksheet->setCellValue("F{$counter}", $header->phone);
			$worksheet->setCellValue("G{$counter}", $header->fax);
			$worksheet->setCellValue("H{$counter}", $header->email);
			$worksheet->setCellValue("I{$counter}", ($header->member===null)?'':$header->member->name);
			$worksheet->setCellValue("J{$counter}", $header->status);

			$counter++;
		}

		header('Content-Type: application/xlsx');
		header('Content-Disposition: attachment;filename="member.xlsx"');
		header('Cache-Control: max-age=0');

		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('php://output');

		Yii::app()->end();
	}
	
	public function actionDelete($id)
    {
        if (Yii::app()->request->isPostRequest)
        {
            $model = $this->loadModel($id);
            if ($model !== null)
            {
                $model->is_inactive = ActiveRecord::INACTIVE;
                $model->update(array('is_inactive'));
            }

			if (!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
		}
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
	}

	public function loadModel($id)
	{
		$model = Member::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
}
