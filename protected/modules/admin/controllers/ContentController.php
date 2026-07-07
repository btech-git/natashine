<?php

class ContentController extends CrudController
{
	public function filters()
	{
		return array(
			'access',
		);
	}

	public function filterAccess($filterChain)
	{
		if ($filterChain->action->id === 'admin' || $filterChain->action->id === 'index' || $filterChain->action->id === 'update'|| $filterChain->action->id === 'view' || $filterChain->action->id === 'uploadImage' || $filterChain->action->id === 'saveImageFile')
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
//		$model = new Content;
//
//		if (isset($_POST['Content']))
//		{
//			$model->attributes = $_POST['Content'];
//			$model->file = CUploadedFile::getInstance($model, 'file');
//			$model->admin_id = Yii::app()->user->id;
//			if ($model->save())
//			{
//				$this->saveImageFile($model);
//				$this->redirect(array('view', 'id'=>$model->id));
//			}
//		}
//
//		$this->render('create', array(
//			'model'=>$model,
//		));
//	}

	public function actionUpdate($id)
	{
		$model = $this->loadModel($id);

		if (isset($_POST['Content']))
		{
			$model->attributes = $_POST['Content'];
			
			if ($model->save())
			{
				$this->redirect(array('view', 'id'=>$model->id));
			}
		}

		$this->render('update', array(
			'model'=>$model,
		));
	}
	
	public function actionUploadImage($id)
	{
		$model = $this->loadModel($id);
		$model->scenario = 'uploadImage';
		if (isset($_POST['Content']))
		{
			$model->attributes = $_POST['Content'];
			$model->file = CUploadedFile::getInstance($model, 'file');
			
			$validateFields = array('file', 'filename');
			$updateFields = array('filename');
			
			if ($model->validate($validateFields) && $model->update($updateFields))
			{
				$this->saveImageFile($model);
				$this->redirect(array('view', 'id'=>$model->id));
			}
		}

		$this->render('uploadImage', array(
			'model'=>$model,
		));
	}

	public function actionIndex()
	{
		$dataProvider = new CActiveDataProvider('Content');
		$this->render('index', array(
			'dataProvider'=>$dataProvider,
		));
	}

	public function actionAdmin()
	{
		$this->layout = '/layouts/column1';
		
		$model = new Content('search');
		$model->unsetAttributes();
		if (isset($_GET['Content']))
			$model->attributes = $_GET['Content'];

		$this->render('admin', array(
			'model'=>$model,
		));
	}
	
	public function saveImageFile($model)
	{
		if ($model->file)
		{
			$originalPath = dirname(Yii::app()->request->scriptFile) . '/images/public/content/' . $model->filenameImage;
			$model->file->saveAs($originalPath);

			require_once( dirname(Yii::app()->request->scriptFile) . '/protected/extensions/phpthumb/ThumbLib.inc.php' );

			$image = PhpThumbFactory::create($originalPath);
			$image->resize(800, 800)->save($originalPath);
		}
	}

	public function loadModel($id)
	{
		$model = Content::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
}
