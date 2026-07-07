<?php

class ServiceController extends CrudController
{
	public function filters()
	{
		return array(
			'access',
		);
	}

	public function filterAccess($filterChain)
	{
		if ($filterChain->action->id === 'admin' || $filterChain->action->id === 'create' || $filterChain->action->id === 'update' || $filterChain->action->id === 'view')
		{
			if (!Yii::app()->user->checkAccess('administrator'))
				$this->redirect(array('/site/login'));
		}

		$filterChain->run();
	}

	public function actionView($id)
	{
		$model = $this->loadModel($id);

		$imagesDataProvider = new CArrayDataProvider($model->serviceImages);

		$this->render('view', array(
			'model' => $model,
			'imagesDataProvider' => $imagesDataProvider
		));
	}

	public function actionCreate()
	{
		$model = new Service;
		$specificationPackages = SpecificationPackage::model()->findAll();

		if (isset($_POST['Service']))
		{
			$model->attributes = $_POST['Service'];
			$model->admin_id = Yii::app()->user->id;
			$model->updated_time = date(DATE_ATOM);
			if ($model->save())
				$this->redirect(array('serviceImage/create', 'serviceId' => $model->id));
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
		
		if (isset($_POST['Service']))
		{
			$model->attributes = $_POST['Service'];
			$model->admin_id = Yii::app()->user->id;
			$model->updated_time = date(DATE_ATOM);
			if ($model->save())
				$this->redirect(array('view', 'id'=>$model->id));
		}

		$this->render('update', array(
			'model'=>$model,
			'specificationPackages' => $specificationPackages,
		));
	}

	public function actionAdmin()
	{
		$model = new Service('search');
		$model->unsetAttributes();
		if (isset($_GET['Service']))
			$model->attributes = $_GET['Service'];

		$this->render('admin', array(
			'model'=>$model,
		));
	}

	public function loadModel($id)
	{
		$model = Service::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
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
}
