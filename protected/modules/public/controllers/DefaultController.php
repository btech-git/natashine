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
	
	public function actionError()
	{
	    if($error=Yii::app()->errorHandler->error)
	    {
	    	if(Yii::app()->request->isAjaxRequest)
	    		echo $error['message'];
	    	else
	        	$this->render('error', $error);
	    }
	}

	/**
	 * Displays the contact page
	 */
	public function actionContact()
	{
		$model=new ContactForm;
		if(isset($_POST['ContactForm']))
		{
			$model->attributes=$_POST['ContactForm'];
			if($model->validate())
			{
				$headers="Content-type: text/html;charset=iso-8859-1\r\nFrom: {$model->email}\r\nReply-To: ".Yii::app()->params['adminEmail'];
				$message = CHtml::openTag('html') . CHtml::openTag('body') .
					'Message From: ' . CHtml::tag('br') .
					'Name: ' . $model->first_name . ' ' . $model->last_name . CHtml::tag('br') .
					'Email: ' . $model->email . CHtml::tag('br') .
					'Message: '	. $model->body .
					CHtml::closeTag('body') . CHtml::closeTag('html');
				mail(Yii::app()->params['adminEmail'], $model->subject, $message, $headers);
				Yii::app()->user->setFlash('contact','Thank you for contacting us. We will respond to you as soon as possible.');
				$this->refresh();
			}
		}
		
		$content = Content::model()->active()->findByPk(6);
		$this->render('contact',array(
			'model'=>$model, 
			'content' => $content,
		));
	}
	
	public function actionBooking()
	{
		$model = new Booking;
		$message = '';
		$content = Content::model()->active()->findAllByAttributes(array('content_type_id' => 2));
		
		$specificationPackages = SpecificationPackage::model()->findAll();
		
		if (isset($_POST['Booking']))
		{
			$model->attributes = $_POST['Booking'];
			$model->is_inactive = ActiveRecord::ACTIVE;
			$model->date = CTimestamp::formatDate('Y-m-d');
			if ($model->validate())
			{
				if (isset($_POST['Agreement']) && !empty($_POST['Agreement']))
				{
					if ($model->insert())
					{
						$headers = "Content-type: text/html;charset=iso-8859-1\r\nFrom: ".Yii::app()->params['adminEmail']."\r\nReply-To: ".$model->email;
						$message = CHtml::openTag('html') . CHtml::openTag('body') .
							'Name : ' . $model->first_name . ' ' . $model->last_name . CHtml::tag('br') .
							'Gender : ' . $model->statusGender . CHtml::tag('br') .
							'Address : ' . $model->address . CHtml::tag('br') .
							'City : ' . $model->city . CHtml::tag('br') .
							'State :' . $model->state . CHtml::tag('br') .
							'Post Code :' . $model->post_code. CHtml::tag('br') .
							'Home Telephone Number :' . $model->home_phone . CHtml::tag('br') .
							'Mobile Telephone Number :' . $model->mobile_phone . CHtml::tag('br') .
							'Email :' . $model->email . CHtml::tag('br') . CHtml::tag('br') . 
							'Contact Method :' . $model->statusContact . CHtml::tag('br') . CHtml::tag('br') .
							
							'Home Cleaning Service Package :' . $model->homeClean->name . CHtml::tag('br') .
							'Frequency of Cleaning :' . $model->membership->info . CHtml::tag('br') .
							'Carpet Clean Requirement :' . $model->requirement . CHtml::tag('br') .
							'No. of bedrooms :' . $model->bedroom_quantity . ' & No. of bathrooms :' . $model->bathroom_quantity . CHtml::tag('br') .
							CHtml::closeTag('body') . CHtml::closeTag('html');
//						$message = 'Dear <i>' . $model->first_name . ' ' . $model->last_name .'</i><br>'
//							. $model->address . ' <br> ' . $model->post_code . '<br><br>'
//							. '<strong>We would like to thank you for using  <a href="http://c3n-natashine.com.au">c3n-natashine.com</a> service.</strong><br><br>'
//							. 'Your booking through <a href="http://c3n-natashine.com.au">C3N-Natashine.com.au</a> is confirmed.<br>'
//							. 'We will contact you as soon as possible.<br>'
//							. 'If you need more information or assistance, please call us at 041-1825288 / 043-3063939, or email to: cendra@c3n-natashine.com.au.<br><br>'
//							. '<i>Sincerely,</i><br>'
//							. 'Natashine';
						mail(Yii::app()->params['adminEmail'], 'C3N - Natashine Booking', $message, $headers);
				
						Yii::app()->user->setFlash('booking', 'Your request has been sent, somebody will be in touch with you momentarily');
						$this->redirect(array('default/message', 'name' => 'booking'));
					}
				}
				else
					$message = 'Please confirm the agreement';
			}
		}

		$this->render('booking', array(
			'model'=>$model,
			'content' => $content,
			'message'=> $message,
			'specificationPackages' => $specificationPackages,
		));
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
	
	public function actionQuote()
	{
		$model = new QuotationRequest;
		$message = '';
		$content = Content::model()->active()->findByPk(1);
		
		if (isset($_POST['QuotationRequest']))
		{
			$model->attributes = $_POST['QuotationRequest'];
			$model->date = CTimestamp::formatDate('Y-m-d');

			$model->is_inactive = ActiveRecord::ACTIVE;
			if ($model->save())
			{
				$headers = "Content-type: text/html;charset=iso-8859-1\r\nFrom: ".Yii::app()->params['adminEmail']."\r\nReply-To: ".$model->email;
				$message = CHtml::openTag('html') . CHtml::openTag('body') .
					'Name : ' . $model->first_name . ' ' . $model->last_name . CHtml::tag('br') .
					'Address : ' . $model->address_1 . CHtml::tag('br') .
					'City : ' . $model->city . CHtml::tag('br') .
					'State :' . $model->state . CHtml::tag('br') .
					'Zip Code :' . $model->zip_code. CHtml::tag('br') .
					'Country :' . $model->country . CHtml::tag('br') .
					'Phone Number :' . $model->phone_number . CHtml::tag('br') .
					'Email :' . $model->email . CHtml::tag('br') . CHtml::tag('br') . $model->comment .
					
					CHtml::closeTag('body') . CHtml::closeTag('html');
//				$message = 'Dear <i>' . $model->first_name . ' ' . $model->last_name .'</i><br>'
//					. $model->address_1 . ' <br> ' . $model->city. '<br>' .$model->state . ' ' .$model->zip_code . '<br><br>'
//					. '<strong>We would like to thank you for using  <a href="http://c3n-natashine.com.au">c3n-natashine.com</a> service.</strong><br><br>'
//					. 'Your request of quote through <a href="http://c3n-natashine.com.au">C3N-Natashine.com.au</a> is confirmed.<br>'
//					. 'We will contact you as soon as possible.<br>'
//					. 'If you need more information or assistance, please call us at 041-1825288 / 043-3063939, or email to: cendra@c3n-natashine.com.au.<br><br>'
//					. '<i>Sincerely,</i><br>'
//					. 'Natashine';
				mail(Yii::app()->params['adminEmail'], 'C3N - Natashine Request Quotation', $message, $headers);
				
				Yii::app()->user->setFlash('quote', 'Your request has been sent, somebody will be in touch with you momentarily');
				$this->redirect(array('default/message', 'name' => 'quote'));
			}
		}
		
		$this->render('quote', array(
			'model'=>$model,
			'content' => $content,
			'message'=> $message,
		));
	}
	
	public function actionIndex()
	{
		$banner = Banner::model()->active()->findByAttributes(array('id' => 1, 'is_inactive' => 0));
		$bannersMid = Banner::model()->active()->findAllByAttributes(array('id' => 2, 'is_inactive' => 0));
		$home = Home::model()->active()->findAll();
		$domesticCleaning = Service::model()->active()->findAllByAttributes(array('service_category_id' => 1, 'is_inactive' => 0));
		$commercialCleaning = Service::model()->active()->findAllByAttributes(array('service_category_id' => 2, 'is_inactive' => 0));
		$this->render('index', array(
			'banner' => $banner,
			'bannersMid' => $bannersMid,
			'home' => $home,
			'domesticCleaning' => $domesticCleaning,
			'commercialCleaning' => $commercialCleaning
		));
	}
	
	public function actionOpportunity()
	{
		$content = Content::model()->active()->findByPk(3);
		
		$affiliates = Affiliate::model()->active()->findAllByAttributes(array('is_inactive' => 0));
		
		$this->render('opportunity', array(
			'content' => $content,
			'affiliates' => $affiliates
		));
	}
	
	public function actionOwner()
	{
		$content = Content::model()->active()->findByPk(4);
		
		$this->render('owner', array(
			'content' => $content,
		));
	}
	
	public function actionClient()
	{
		$content = Content::model()->active()->findByPk(5);
		
		$this->render('client', array(
			'content' => $content,
		));
	}

	public function actionServiceCategory($id)
	{
		$serviceCategory = ServiceCategory::model()->active()->findbyPk($id);
		$service = Service::model()->active()->findAllByAttributes(array('service_category_id' => $id, 'is_inactive' => 0));
		$banners = Banner::model()->active()->findAllByPk(array('id' => 3,4));
		
		$this->render('serviceCategory', array(
			'serviceCategory' => $serviceCategory,
			'service' => $service,
			'banners' => $banners,
		));
	}
	
	public function actionService($id)
	{
		$service = Service::model()->active()->findbyPk($id);
		
		if (isset($service))
			$imagesDataProvider = new CArrayDataProvider($service->serviceImages);
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
		
		$serviceSpecifications = $service->serviceSpecifications(array('with'=>array('specification'=>array('order'=>'specification_package_id'))));
		
		$this->render('service', array(
			'service' => $service,
			'serviceSpecifications' => $serviceSpecifications,
			'imagesDataProvider' => $imagesDataProvider
		));
	}

	public function actionFaq()
	{
		$faq = Faq::model()->active()->find();

		$this->render('faq', array(
			'faq' => $faq,
		));
	}
	
	public function actionTermsConditions()
	{
		$content = Content::model()->active()->findAllByAttributes(array('content_type_id' => 7, 'is_inactive' => 0));
		$this->render('termsconditions', array(
			'content' => $content,
		));
	}
	
	public function actionTestimony()
	{
		$content = Content::model()->active()->findByPk(8);
		$testimonialProvider = new CActiveDataProvider('Testimonial', array(
			'criteria'=>array(
				'order'=>'id DESC',
				'condition'=>'is_inactive = 0',
			),
			'pagination'=>array(
				'pageSize'=>2
			),
		));
		
		$this->render('testimony', array(
			'testimonialProvider' => $testimonialProvider,
			'content' => $content,
		));
	}

	public function actionLogin()
	{
		$member = new LoginForm;

		if (isset($_POST['ajax']) && $_POST['ajax'] === 'login-form')
		{
			echo CActiveForm::validate($member);
			Yii::app()->end();
		}

		if (isset($_POST['LoginForm']))
		{
			$member->attributes = $_POST['LoginForm'];
			if ($member->validate() && $member->login())
				$this->redirect(array('member/profile', 'id' => Yii::app()->user->id));
		}

		$this->render('login', array('member' => $member));
	}
	
	public function actionLogout()
	{
		Yii::app()->user->logout();
		$this->redirect(array('index'));
	}
	
	public function actionMessage($name)
	{
		$this->render('message', array('name' => $name));
	}
	
	public function actionAjaxJsonAnnum()
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$membership = Membership::model()->findByPk($_POST['Booking']['membership_id']);
			
			$annum = ($membership === null) ? 0.00 : $membership->week * $_POST['Booking']['price'];
			
			$object = array(
				'annum' => Yii::app()->numberFormatter->format('#,##0.00', $annum),
			);

			echo CJSON::encode($object);
		}
	}
}