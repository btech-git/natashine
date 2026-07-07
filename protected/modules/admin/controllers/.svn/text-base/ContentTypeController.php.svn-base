<?php

class ContentTypeController extends CrudController
{
	public function filters()
	{
		return array(
			'access',
		);
	}

	public function filterAccess($filterChain)
	{
		if ($filterChain->action->id === 'admin' || $filterChain->action->id === 'update'|| $filterChain->action->id === 'view' || $filterChain->action->id === 'delete')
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

//	public function actionCreate()
//	{
//		$model = new ContentType;
//
//		if (isset($_POST['ContentType']))
//		{
//			$model->attributes = $_POST['ContentType'];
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

		if (isset($_POST['ContentType']))
		{
			$model->attributes = $_POST['ContentType'];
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
		
		$model = new ContentType('search');
		$model->unsetAttributes();
		if (isset($_GET['ContentType']))
			$model->attributes = $_GET['ContentType'];

		$this->render('admin', array(
			'model'=>$model,
		));
	}

	public function loadModel($id)
	{
		$model = ContentType::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
}
