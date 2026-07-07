<?php

class BannerController extends CrudController
{
	public function filters()
	{
		return array(
			'access',
		);
	}

	public function filterAccess($filterChain)
	{
		if ($filterChain->action->id === 'admin' || $filterChain->action->id === 'update'|| $filterChain->action->id === 'view' || $filterChain->action->id === 'saveImageFile')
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
//		$model = new Banner;
//
//		if (isset($_POST['Banner']))
//		{
//			$model->attributes = $_POST['Banner'];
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
//	
//	}

	public function actionUpdate($id)
	{
		$model = $this->loadModel($id);

		if (isset($_POST['Banner']))
		{
			$model->attributes = $_POST['Banner'];
			$model->file = CUploadedFile::getInstance($model, 'file');

			if ($model->save())
			{
				$this->saveImageFile($model);
				$this->redirect(array('view', 'id'=>$model->id));
			}
		}

		$this->render('update', array(
			'model'=>$model,
		));
	}

	public function actionAdmin()
	{
		$this->layout = '/layouts/column1';
		
		$model = new Banner('search');
		$model->unsetAttributes();
		if (isset($_GET['Banner']))
			$model->attributes = $_GET['Banner'];

		$this->render('admin', array(
			'model'=>$model,
		));
	}
	
	public function saveImageFile($model)
	{
		if ($model->file)
		{
			$originalPath = dirname(Yii::app()->request->scriptFile) . '/images/public/banner/' . $model->filenameImage;
			$model->file->saveAs($originalPath);

			require_once( dirname(Yii::app()->request->scriptFile) . '/protected/extensions/phpthumb/ThumbLib.inc.php' );

			$image = PhpThumbFactory::create($originalPath);
			$image->resize(500, 500)->save($originalPath);
		}
	}

	public function loadModel($id)
	{
		$model = Banner::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
}
