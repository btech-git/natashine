<?php

class AdminController extends CrudController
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
				$this->redirect(array('/admin/login'));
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
		$model = new Admin;

		if (isset($_POST['Admin']))
		{
			$model->attributes = $_POST['Admin'];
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

		if (isset($_POST['Admin']))
		{
			$model->attributes = $_POST['Admin'];
			if ($model->save())
				$this->redirect(array('view', 'id'=>$model->id));
		}

		$this->render('update', array(
			'model'=>$model,
		));
	}

	public function actionAdmin()
	{
		$model = new Admin('search');
		$model->unsetAttributes();
		if (isset($_GET['Admin']))
			$model->attributes = $_GET['Admin'];

		$this->render('admin', array(
			'model'=>$model,
		));
	}
	
	public function actionChangePassword($id)
	{
		$model = $this->loadModel($id);
		$model->scenario = 'changePassword';
		if (isset($_POST['Admin']))
		{
			$model->attributes = $_POST['Admin'];
			$validateFields = array('current_password', 'new_password', 'confirm_password');
			$updateFields = array('password', 'salt');
			
			if ($model->validate($validateFields) && $model->update($updateFields))			
				$this->redirect(array('view', 'id'=>$model->id));
		}

		$this->render('changePassword', array(
			'model'=>$model,
		));
	}

	public function loadModel($id)
	{
		$model = Admin::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
}
