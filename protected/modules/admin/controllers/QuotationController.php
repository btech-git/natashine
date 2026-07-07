<?php

class QuotationController extends Controller
{
	public $layout = '/layouts/column1';
	
	public function filters()
	{
		return array(
			'access',
		);
	}
	
	public function filterAccess($filterChain)
	{
		if ($filterChain->action->id === 'admin' || $filterChain->action->id === 'create' || $filterChain->action->id === 'update'|| $filterChain->action->id === 'view' || $filterChain->action->id === 'delete' || $filterChain->action->id === 'memo' || $filterChain->action->id === 'ajaxHtmlAddDetail' || $filterChain->action->id === 'ajaxHtmlRemoveDetail' || $filterChain->action->id === 'ajaxJsonTaxTotal' || $filterChain->action->id === 'ajaxJsonTotal')
		{
			if (!Yii::app()->user->checkAccess('administrator'))
				$this->redirect(array('/site/login'));
		}

		$filterChain->run();
	}

	public function actionCreate()
	{
		$quotation = $this->instantiate(null);

		$quotation->generateCodeNumber(date('m'), date('y'));

		$quotation->header->admin_id = Yii::app()->user->id;

		$service = Search::bind(new Service('search'), isset($_GET['Service']) ? $_GET['Service'] : array());

		$error = false;
		if (isset($_POST['Submit']))
		{
			$this->loadState($quotation);

			if ($quotation->save(Yii::app()->db))
			{
				$headers = "Content-type: text/html;charset=iso-8859-1\r\nFrom: ".Yii::app()->params['adminEmail']."\r\nReply-To: ".$quotation->header->email;

				$messageBody = $this->renderPartial('_email', array('quotation' =>$quotation), true);
				
//				mail($quotation->header->email, 'Natashine - Quotation No # '.  $quotation->header->getCodeNumber(QuotationHeader::CN_CONSTANT), $messageBody, $headers);

				$this->redirect(array('view', 'id' => $quotation->header->id));
			}
			else
				$error = true;
		}

		$this->render('create', array(
			'quotation' => $quotation,
			'service' => $service,
			'error' => $error,
		));
	}

	public function actionUpdate($id)
	{
		$quotation = $this->instantiate($id);

		$quotation->header->admin_id = Yii::app()->user->id;

		$service = Search::bind(new Service('search'), isset($_GET['Service']) ? $_GET['Service'] : array());

		$error = false;
		if (isset($_POST['Submit']))
		{
			$this->loadState($quotation);

			if ($quotation->save(Yii::app()->db))
				$this->redirect(array('view', 'id' => $quotation->header->id));
			else
				$error = true;
		}

		$this->render('update', array(
			'quotation' => $quotation,
			'service' => $service,
			'error' => $error,
		));
	}

	public function actionView($id)
	{
		$quotationHeader = $this->loadModel($id);

		$this->render('view', array(
			'quotationHeader' => $quotationHeader,
		));
	}

	public function actionMemo($id)
	{
		$quotation = $this->loadModel($id);

		$this->render('memo', array(
			'quotation' => $quotation,
		));
	}

	public function actionAdmin()
	{
		$model = Search::bind(new QuotationHeader('search'), isset($_GET['QuotationHeader']) ? $_GET['QuotationHeader'] : array());

		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
		$model->normalizeCnMonthBy($cnMonth);

		$modelDataProdiver = $model->search();
		
		if (isset($_POST['page']))
		{
			$modelDataProdiver->pagination->currentPage = $_POST['page'] - 1;
		}
		
		$this->render('admin', array(
			'model' => $model,
			'cnMonth' => strtoupper($cnMonth),
			'modelDataProvider' => $modelDataProdiver
		));
	}

	public function actionDelete($id)
	{
		if (Yii::app()->request->isPostRequest)
		{
			$quotationHeader = $this->loadModel($id);
			if ($quotationHeader !== null)
			{
				$quotationHeader->is_inactive = !$quotationHeader->is_inactive;
				$quotationHeader->update(array('is_inactive'));
			}

			if (!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
		}
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
	}

//	public function actionAjaxHtmlAddService($id)
//	{
//		if (Yii::app()->request->isAjaxRequest)
//		{
//			$quotation = $this->instantiate($id);
//
//			$this->loadState($quotation);
//
//			if (isset($_POST['ServiceId']))
//				$quotation->addDetail($_POST['ServiceId']);
//
//			$this->renderPartial('_detail', array(
//				'quotation' => $quotation,
//				'error' => false,
//			));
//		}
//	}
	
	public function actionAjaxHtmlAddDetail($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$quotation = $this->instantiate($id);

			$this->loadState($quotation);

			$quotation->addDetails();

			$this->renderPartial('_detail', array(
				'quotation' => $quotation,
			));
		}
	}

	public function actionAjaxHtmlRemoveDetail($id, $index)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$quotation = $this->instantiate($id);

			$this->loadState($quotation);

			$quotation->removeDetailAt($index);

			$this->renderPartial('_detail', array(
				'quotation' => $quotation,
				'error' => false,
			));
		}
	}

	public function actionAjaxJsonTotal($id, $index)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$quotation = $this->instantiate($id);

			$this->loadState($quotation);

			$amount = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($quotation->details[$index], 'amount')));
			$subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $quotation->subTotal));
			$tax = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $quotation->calculatedTax));
			$grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $quotation->grandTotal));

			echo CJSON::encode(array(
				'amount' => $amount,
				'subTotal' => $subTotal,
				'tax' => $tax,
				'grandTotal' => $grandTotal,
			));
		}
	}

	public function actionAjaxJsonTaxTotal($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$quotation = $this->instantiate($id);

			$this->loadState($quotation);

			$tax = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $quotation->calculatedTax));
			$grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $quotation->grandTotal));

			echo CJSON::encode(array(
				'tax' => $tax,
				'grandTotal' => $grandTotal,
			));
		}
	}

	public function instantiate($id)
	{
		if (empty($id))
			$quotation = new Quotation(new QuotationHeader(), array());
		else
		{
			$quotationHeader = $this->loadModel($id);
			$quotation = new Quotation($quotationHeader, $quotationHeader->quotationDetails);
		}

		return $quotation;
	}

	public function loadModel($id)
	{
		$model = QuotationHeader::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}

	public function loadState($quotation)
	{
		if (isset($_POST['QuotationHeader']))
		{
			$quotation->header->attributes = $_POST['QuotationHeader'];
		}
		if (isset($_POST['QuotationDetail']))
		{
			foreach ($_POST['QuotationDetail'] as $i => $item)
			{
				if (isset($quotation->details[$i]))
					$quotation->details[$i]->attributes = $item;
				else
				{
					$detail = new QuotationDetail();
					$detail->attributes = $item;
					$quotation->details[] = $detail;
				}
			}
			if (count($_POST['QuotationDetail']) < count($quotation->details))
				array_splice($quotation->details, $i + 1);
		}
		else
			$quotation->details = array();
	}
}