<?php

class DefaultController extends Controller
{
	public $layout = '/layouts/column1';
	
	public function actions()
	{
		return array(
			// captcha action renders the CAPTCHA image displayed on the contact page
			'captcha'=>array(
				'class'=>'CCaptchaAction',
				'backColor'=>0xFFFFFF,
			),
			// page action renders "static" pages stored under 'protected/views/site/pages'
			// They can be accessed via: index.php?r=site/page&view=FileName
			'page'=>array(
				'class'=>'CViewAction',
			),
		);
	}
	
	public function actionIndex()
	{
		if (Yii::app()->user->checkAccess('administrator'))
			$this->render('index');
		else
			$this->redirect(array('login'));
	}
	
	public function actionLogin()
	{
		$this->layout = '/layouts/login';
		
		$admin = new LoginForm;

		if (isset($_POST['ajax']) && $_POST['ajax'] === 'login-form')
		{
			echo CActiveForm::validate($admin);
			Yii::app()->end();
		}

		if (isset($_POST['LoginForm']))
		{
			$admin->attributes = $_POST['LoginForm'];
			if ($admin->validate() && $admin->login())
			{
//				$this->redirect(array('default/page', 'view' => 'timeSheet'));
				$this->redirect(array('calculator/create'));
				Yii::app()->end();
			}
		}

		$this->render('login', array('admin' => $admin));
	}
	
	public function actionLogout()
	{
		Yii::app()->user->logout();
		$this->redirect(array('login'));
	}
}