<?php

class QuotationRequestController extends CrudController
{
	public function filters()
	{
		return array(
			'access',
		);
	}

	public function filterAccess($filterChain)
	{
		if ($filterChain->action->id === 'admin' || $filterChain->action->id === 'create' || $filterChain->action->id === 'delete'|| $filterChain->action->id === 'update' || $filterChain->action->id === 'view')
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
		$model = new QuotationRequest;

		if (isset($_POST['QuotationRequest']))
		{
			$model->attributes = $_POST['QuotationRequest'];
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

		if (isset($_POST['QuotationRequest']))
		{
			$model->attributes = $_POST['QuotationRequest'];
			if ($model->save())
				$this->redirect(array('view', 'id'=>$model->id));
		}

		$this->render('update', array(
			'model'=>$model,
		));
	}

	public function actionAdmin()
	{
		$this->layout = '/layouts/column1';
		$model = new QuotationRequest('search');
		$model->unsetAttributes();
		if (isset($_GET['QuotationRequest']))
			$model->attributes = $_GET['QuotationRequest'];

		$modelDataProdiver = $model->search();
		
		if (isset($_POST['page']))
		{
			$modelDataProdiver->pagination->currentPage = $_POST['page'] - 1;
		}
		
		$this->render('admin', array(
			'model'=>$model,
			'modelDataProvider' => $modelDataProdiver
		));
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
		$model = QuotationRequest::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
}
