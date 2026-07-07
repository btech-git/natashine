<?php

class MemberController extends Controller
{
	public $layout = '/layouts/column1';
	
	public function actions()
	{
		return array(
			'captcha'=>array(
				'class'=>'CCaptchaAction',
				'backColor'=>0xF9F9F9,
				'testLimit'=>1,
			),
		);
	}

	public function actionRegister()
	{
		$member = new Member;
		$member->generateCodeNumber(date('Y'));

		if (isset($_POST['Member']))
		{
			$member->attributes = $_POST['Member'];
			if ($member->save())
			{
				$headers = "Content-type: text/html;charset=iso-8859-1\r\nFrom: ".Yii::app()->params['adminEmail']."\r\nReply-To: ".Yii::app()->params['adminEmail'];
				$message = CHtml::openTag('html') . CHtml::openTag('body') .
					'Click the following link to activate your account:' . CHtml::tag('br') .
					CHtml::link('Activation', CController::createAbsoluteUrl('activate', array('id' => $member->id, 'token' => $member->activation_number))) .
					CHtml::closeTag('body') . CHtml::closeTag('html');
				mail($member->email, 'Inquiry From Natashine', $message, $headers);
				
				Yii::app()->user->setFlash('register', 'Your account has been created successfully.');
				$this->redirect(array('default/message', 'name' => 'register'));
			}
		}

		$this->render('register', array(
			'member' => $member,
		));
	}
	
	public function actionChange($id)
	{
		$member = $this->loadModel($id);

		if (isset($_POST['Member']))
		{
			$member->attributes = $_POST['Member'];
			
			$excludingFields = array('username', 'password', 'salt', 'activation_number', 'is_inactive');
			$fields = array_diff(array_keys($member->attributes), $excludingFields);
			
			if ($member->validate($fields) && $member->update($fields))
				$this->redirect(array('profile', 'id' => $member->id));
		}

		$this->render('change', array(
			'member' => $member,
		));
	}

	public function actionProfile($id)
	{
		$this->render('profile', array(
			'member' => $this->loadModel($id),
		));
	}

	public function actionHierarchy($id)
	{
		$this->render('hierarchy', array(
			'member' => $this->loadModel($id),
		));
	}
	
	public function actionPassword($id)
	{
		$member = $this->loadModel($id);
		$member->scenario = 'changePassword';

		if (isset($_POST['Member']))
		{
			$member->attributes = $_POST['Member'];
			
			$validateFields = array('current_password', 'new_password', 'confirm_password');
			$updateFields = array('password', 'salt');
			
			if ($member->validate($validateFields) && $member->update($updateFields))
				$this->redirect(array('profile', 'id' => $member->id));
		}
		
		$this->render('password', array(
			'member' => $member,
		));
	}
	
	public function actionActivate($id, $token)
	{
		$member = Member::model()->resetScope()->findByPk($id);
		
		if ($member === null || $token !== $member->activation_number)
			throw new CHttpException(404, 'The requested page does not exist.');
		
		$member->is_inactive = ActiveRecord::ACTIVE;
		$member->activation_number = md5(uniqid());
		
		if ($member->update(array('is_inactive', 'activation_number')))
		{
			Yii::app()->user->setFlash('activate', 'Your account has been activated.');
			$this->redirect(array('default/message', 'name' => 'activate'));
		}
		else
			throw new CHttpException(404, 'The requested page does not exist.');
	}
	
	public function actionForgot()
	{
		$member = new Member();
		$member->scenario = 'forgotPassword';
		
		if (isset($_POST['Member']))
		{
			$member->attributes = $_POST['Member'];

			if ($member->validate(array('email')))
			{
				$member = Member::model()->active()->findByAttributes(array('email' => $member->email));
				if ($member !== null)
				{
					$headers = "Content-type: text/html;charset=iso-8859-1\r\nFrom: ".Yii::app()->params['adminEmail']."\r\nReply-To: ".Yii::app()->params['adminEmail'];
					$message = CHtml::openTag('html') . CHtml::openTag('body') .
						'Click the following link to reset your password:' . CHtml::tag('br') .
						CHtml::link('Reset Password', CController::createAbsoluteUrl('reset', array('id' => $member->id, 'token' => $member->activation_number))) .
						CHtml::closeTag('body') . CHtml::closeTag('html');
					mail($member->email, 'Inquiry From Natashine', $message, $headers);
					
					Yii::app()->user->setFlash('forgot', 'Your request has been sent to your email.');
					$this->redirect(array('default/message', 'name' => 'forgot'));
				}
				else
					$member->addError('email', 'Email is invalid.');
			}
		}

		$this->render('forgot', array(
			'member' => $member,
		));
	}
	
	public function actionReset($id, $token)
	{
		$member = $this->loadModel($id);
		$member->scenario = 'changePassword';
		
		if ($token !== $member->activation_number)
			throw new CHttpException(404, 'The requested page does not exist.');
		
		if (isset($_POST['Member']))
		{
			$member->attributes = $_POST['Member'];
			$member->activation_number = md5(uniqid());

			$validateFields = array('new_password', 'confirm_password');
			$updateFields = array('password', 'salt', 'activation_number');

			if ($member->validate($validateFields) && $member->update($updateFields))
			{
				Yii::app()->user->setFlash('reset', 'Your password has been reset.');
				$this->redirect(array('default/message', 'name' => 'reset'));
			}
		}

		$this->render('reset', array(
			'member' => $member,
		));
	}

	public function loadModel($id)
	{
		$member = Member::model()->active()->findByPk($id);
		if ($member === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $member;
	}
}