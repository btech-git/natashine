<?php

class ServiceImageController extends CrudController
{
	public function filters()
	{
		return array(
			'access',
		);
	}
	
	public function filterAccess($filterChain)
	{
		if ($filterChain->action->id === 'create' || $filterChain->action->id === 'viewImage')
		{
			if (!Yii::app()->user->checkAccess('administrator'))
				$this->redirect(array('/site/login'));
		}

		$filterChain->run();
	}
	
	public function actionCreate($serviceId)
	{
		if (!Yii::app()->user->isGuest)
		{
			$serviceImage = $this->instantiate();
			$serviceImage->serviceImage->admin_id = Yii::app()->user->id;
			$serviceImage->serviceImage->service_id = $serviceId;
			$service = service::model()->findByPk($serviceId, array('scopes' => 'resetScope'));

			if (isset($_POST['Submit']))
			{
				$this->loadState($serviceImage);
				if ($serviceImage->save(Yii::app()->db))
					$this->redirect(array('viewImage', 'serviceId' => $serviceId));
			}

			$this->render('create', array(
				'serviceImage' => $serviceImage,
				'service' => $service,
			));
		}
		else
			$this->redirect(array('default/login'));
	}

	public function actionViewImage($serviceId)
	{
		if (!Yii::app()->user->isGuest)
		{
			$service = $this->loadModel($serviceId);
			$serviceImages = $service->serviceImages;

			if (isset($_POST['Submit']))
			{
				if (isset($_POST['ServiceImage']))
				{
					foreach ($_POST['ServiceImage'] as $i => $item)
						$serviceImages[$i]->attributes = $item;

					$valid = true;
					foreach ($serviceImages as $i => $serviceImage)
						$valid = $serviceImage->update(array('is_inactive')) && $valid;
				}

				if ($valid)
					$this->redirect(array('service/view', 'id' => $serviceId));
			}

			$this->render('viewImage', array(
				'serviceImages' => $serviceImages,
				'service' => $service,
			));
		}
		else
			$this->redirect(array('default/login'));
	}

	public function instantiate()
	{
		$serviceImage = new ServiceImageTransaction(new Service(), new ServiceImage());

		return $serviceImage;
	}

	public function loadModel($id)
	{
		$model = Service::model()->findByPk($id);
		if ($model === null)
		{
			throw new CHttpException(404, 'The requested page does not exist.');
		}
		return $model;
	}
	
	
	public function loadState($serviceImage)
	{
		$serviceImage->service->files = CUploadedFile::getInstances($serviceImage->service, 'files');
	}
}