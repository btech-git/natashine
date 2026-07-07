<?php

class BookingController extends CrudController
{
	public function filters()
	{
		return array(
			'access',
		);
	}

	public function filterAccess($filterChain)
	{
		if ($filterChain->action->id === 'create' || $filterChain->action->id === 'admin' || $filterChain->action->id === 'update'|| $filterChain->action->id === 'view' || $filterChain->action->id === 'delete' || $filterChain->action->id === 'ajaxJsonAnnum')
		{
			if (!Yii::app()->user->checkAccess('administrator'))
				$this->redirect(array('/site/login'));
		}

		$filterChain->run();
	}

	public function actionView($id)
	{
		$model = $this->loadModel($id);
		
		$bookingSpecifications = BookingSpecification::model()->active()->findAllByAttributes(array('booking_id' => $id));
		
		$this->render('view', array(
			'model'=>$model,
			'bookingSpecifications' => $bookingSpecifications
		));
	}

	public function actionCreate()
	{
		$model = new Booking;
		
		$specificationPackages = SpecificationPackage::model()->findAll();

		if (isset($_POST['Booking']))
		{
			$model->attributes = $_POST['Booking'];
			if ($model->save())
				$this->redirect(array('view', 'id'=>$model->id));
		}

		$this->render('create', array(
			'model'=>$model,
			'specificationPackages' => $specificationPackages,
		));
	}

	public function actionUpdate($id)
	{
		$model = $this->loadModel($id);
		
		$specificationPackages = SpecificationPackage::model()->findAll();

		if (isset($_POST['Booking']))
		{
			$model->attributes = $_POST['Booking'];
			if ($model->save())
				$this->redirect(array('view', 'id'=>$model->id));
		}

		$this->render('update', array(
			'model'=>$model,
			'specificationPackages' => $specificationPackages,
		));
	}

	public function actionDelete($id)
	{
		if (Yii::app()->request->isPostRequest)
		{
			$this->loadModel($id)->delete();

			if (!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
		}
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
	}

	public function actionAdmin()
	{
		$this->layout = '/layouts/column1';
		$model = new Booking('search');
		$model->unsetAttributes();
		if (isset($_GET['Booking']))
			$model->attributes = $_GET['Booking'];
		
		$modelDataProdiver = $model->search();
		
		if (isset($_POST['page']))
		{
			$modelDataProdiver->pagination->currentPage = $_POST['page'] - 1;
		}
		
		$this->render('admin', array(
			'model'=>$model,
			'modelDataProvider' => $modelDataProdiver,
		));
	}
	
	public function actionAjaxJsonAnnum()
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$membership = Membership::model()->findByPk($_POST['Booking']['membership_id']);
			
			$annum = ($membership === null) ? 0.00 : $membership->week * $_POST['Booking']['price'];
			
			$object = array(
				'annum' => Yii::app()->numberFormatter->format('#,##0.00', $annum),
			);

			echo CJSON::encode($object);
		}
	}
	
	public function getSpecsJson($specificationPackages)
	{
		$specs = array();
		foreach ($specificationPackages as $specificationPackage)
		{
			$specIds = array();
			foreach ($specificationPackage->specifications as $specification)
			{
				$specIds[] = $specification->id;
			}
			$specs[$specificationPackage->id] = $specIds;
		}
		$specsData = CJSON::encode($specs);
		
		return $specsData;
	}
	
	public function loadModel($id)
	{
		$model = Booking::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
}
