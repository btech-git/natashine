<?php

class HomeController extends CrudController
{
	public function filters()
	{
		return array(
			'access',
		);
	}

	public function filterAccess($filterChain)
	{
		if ($filterChain->action->id === 'admin' || $filterChain->action->id === 'delete' || $filterChain->action->id === 'update'|| $filterChain->action->id === 'view')
		{
			if (!Yii::app()->user->checkAccess('administrator'))
				$this->redirect(array('/admin/default/login'));
		}

		$filterChain->run();
	}

	public function actionView($id)
	{
		$this->layout = '/layouts/column1';
		
		$this->render('view', array(
			'model'=>$this->loadModel($id),
		));
	}

//	public function actionCreate()
//	{
//		$model = new Home;
//
//		if (isset($_POST['Home']))
//		{
//			$model->attributes = $_POST['Home'];
//			$model->admin_id = 3; //Yii::app()->user->id;
//			if ($model->save())
//				$this->redirect(array('view', 'id'=>$model->id));
//		}
//
//		$this->render('create', array(
//			'model'=>$model,
//		));
//	}

	public function actionUpdate($id)
	{
		$model = $this->loadModel($id);

		if (isset($_POST['Home']))
		{
			$model->attributes = $_POST['Home'];
			$model->admin_id = 3; //Yii::app()->user->id;
			if ($model->save())
				$this->redirect(array('view', 'id'=>$model->id));
		}

		$this->render('update', array(
			'model'=>$model,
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
		
		$model = new Home('search');
		$model->unsetAttributes();
		if (isset($_GET['Home']))
			$model->attributes = $_GET['Home'];

		$this->render('admin', array(
			'model'=>$model,
		));
	}

	public function loadModel($id)
	{
		$model = Home::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
}
