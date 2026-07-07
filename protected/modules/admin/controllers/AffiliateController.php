<?php

class AffiliateController extends CrudController
{
	public function filters()
	{
		return array(
			'access',
		);
	}

	public function filterAccess($filterChain)
	{
		if ($filterChain->action->id === 'admin' || $filterChain->action->id === 'create' || $filterChain->action->id === 'update'|| $filterChain->action->id === 'view' || $filterChain->action->id === 'uploadImage' || $filterChain->action->id === 'saveImageFile')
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
		$model = new Affiliate;

		if (isset($_POST['Affiliate']))
		{
			$model->attributes = $_POST['Affiliate'];
			$model->file = CUploadedFile::getInstance($model, 'file');
			$model->admin_id = Yii::app()->user->id;
			if ($model->save())
			{
				$this->saveImageFile($model);
				$this->redirect(array('view', 'id'=>$model->id));
			}
		}

		$this->render('create', array(
			'model'=>$model,
		));
	}

	public function actionUpdate($id)
	{
		$model = $this->loadModel($id);

		if (isset($_POST['Affiliate']))
		{
			$model->attributes = $_POST['Affiliate'];
			$model->admin_id = Yii::app()->user->id;
			$fields = array('name', 'hyperlink', 'admin_id', 'is_inactive');
			if ($model->validate($fields) && $model->update($fields))
				$this->redirect(array('view', 'id' => $model->id));
		}

		$this->render('update', array(
			'model'=>$model,
		));
	}
	
	public function actionUploadImage($id)
	{
		$model = $this->loadModel($id);
		$model->scenario = 'uploadImage';

		if (isset($_POST['Affiliate']))
		{
			$model->attributes = $_POST['Affiliate'];
			$model->admin_id = Yii::app()->user->id;
			$model->file = CUploadedFile::getInstance($model, 'file');
			$validateFields = array('file', 'file_extension');
			$updateFields = array('file_extension', 'admin_id');

			if ($model->validate($validateFields) && $model->update($updateFields))
			{
				$this->saveImageFile($model);
				$this->redirect(array('view', 'id' => $model->id));
			}
		}

		$this->render('uploadImage', array(
			'model' => $model,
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
		$model = new Affiliate('search');
		$model->unsetAttributes();
		if (isset($_GET['Affiliate']))
			$model->attributes = $_GET['Affiliate'];

		$this->render('admin', array(
			'model'=>$model,
		));
	}
	
	public function saveImageFile($model)
	{
		if ($model->file)
		{
			$originalPath = dirname(Yii::app()->request->scriptFile) . '/images/public/affiliate/' . $model->filename;
			$model->file->saveAs($originalPath);

			require_once( dirname(Yii::app()->request->scriptFile) . '/protected/extensions/phpthumb/ThumbLib.inc.php' );

			$image = PhpThumbFactory::create($originalPath);
			$image->resize(400, 400)->save($originalPath);
		}
	}

	public function loadModel($id)
	{
		$model = Affiliate::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
}
