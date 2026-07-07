<?php

class InvoiceFoodController extends Controller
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
		if ($filterChain->action->id === 'admin' || $filterChain->action->id === 'create' || $filterChain->action->id === 'update' || $filterChain->action->id === 'view' || $filterChain->action->id === 'delete' || $filterChain->action->id === 'email' || $filterChain->action->id === 'memo' || $filterChain->action->id === 'pdf' || $filterChain->action->id === 'ajaxHtmlAddDetail' || $filterChain->action->id === 'ajaxHtmlRemoveDetail' || $filterChain->action->id === 'ajaxJsonTaxTotal' || $filterChain->action->id === 'ajaxJsonTotal')
		{
			if (!Yii::app()->user->checkAccess('administrator'))
				$this->redirect(array('/site/login'));
		}

		$filterChain->run();
	}

	public function actionCreate()
	{
		$invoiceFood = $this->instantiate(null);
		$invoiceFood->generateCodeNumber(date('m'), date('y'));
		$invoiceFood->header->admin_id = Yii::app()->user->id;

		if (isset($_POST['Submit']))
		{
			$this->loadState($invoiceFood);

			if ($invoiceFood->save(Yii::app()->db))
				$this->redirect(array('view', 'id' => $invoiceFood->header->id));
		}

		$this->render('create', array(
			'invoiceFood' => $invoiceFood,
		));
	}

	public function actionUpdate($id)
	{
		$invoiceFood = $this->instantiate($id);
		$invoiceFood->header->admin_id = Yii::app()->user->id;

		if (isset($_POST['Submit']))
		{
			$this->loadState($invoiceFood);

			if ($invoiceFood->save(Yii::app()->db))
				$this->redirect(array('view', 'id' => $invoiceFood->header->id));
		}

		$this->render('update', array(
			'invoiceFood' => $invoiceFood,
		));
	}

	public function actionView($id)
	{
		$invoiceFoodHeader = $this->loadModel($id);

		$this->render('view', array(
			'invoiceFoodHeader' => $invoiceFoodHeader,
		));
	}

	public function actionMemo($id)
	{
		$invoiceFood = $this->loadModel($id);

		$this->render('memo', array(
			'invoiceFood' => $invoiceFood,
			'isPdf' => false,
		));
	}

	public function actionEmail($id)
	{
		$invoiceFood = $this->loadModel($id);

		$headers = "Content-type: text/html;charset=iso-8859-1\r\nFrom: " . Yii::app()->params['foodEmail'] . "\r\nReply-To: " . Yii::app()->params['foodEmail'];
		$messageBody = $this->renderPartial('_email', array('invoiceFood' => $invoiceFood), true);
		mail($invoiceFood->email, 'Natashine - Invoice No # ' . $invoiceFood->getCodeNumber(InvoiceFoodHeader::CN_CONSTANT), $messageBody, $headers);
		Yii::app()->user->setFlash('email', 'Invoice has been sent!');
//		$this->refresh();

		$this->redirect(array('view', 'id' => $id));
	}

	public function actionPdf($id)
	{
		$invoiceFood = $this->loadModel($id);

		require_once(dirname(__FILE__) . '/../../../extensions/html2pdf/html2pdf.class.php');
		$html2pdf = new HTML2PDF('P', 'A4', 'en');
		$html2pdf->WriteHTML('<style>' . file_get_contents(dirname(Yii::app()->request->scriptFile) . '/css/transaction/memo.css') . '</style>');
		$html2pdf->WriteHTML($this->renderPartial('memo', array('invoiceFood' => $invoiceFood, 'isPdf' => true), true));
		$html2pdf->Output('invoice_food.pdf');
	}

	public function actionAdmin()
	{
		$model = Search::bind(new InvoiceFoodHeader('search'), isset($_GET['InvoiceFoodHeader']) ? $_GET['InvoiceFoodHeader'] : array());

//		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
//		$model->normalizeCnMonthBy($cnMonth);

		$modelDataProdiver = $model->search();
		
		if (isset($_POST['page']))
		{
			$modelDataProdiver->pagination->currentPage = $_POST['page'] - 1;
		}
		
		$this->render('admin', array(
			'model' => $model,
//			'cnMonth' => strtoupper($cnMonth),
			'modelDataProvider' => $modelDataProdiver
		));
	}

	public function actionIndex()
	{
		$dataProvider = new CActiveDataProvider('InvoiceFoodHeader',array(
			'criteria'=>array(
				'order'=>'id DESC',
			),
		));
		
		if (isset($_POST['InvoiceFoodHeaderId']))
		{
			$model = InvoiceFoodHeader::model()->findByPk($_POST['InvoiceFoodHeaderId']);
			$model->is_paid = 1;
            
			if ($model->save())
				$this->redirect(array(''));
		}

		$this->render('index', array(
			'dataProvider' => $dataProvider,
		));
	}

	public function actionDelete($id)
	{
		if (Yii::app()->request->isPostRequest)
		{
			$invoiceFoodHeader = $this->loadModel($id);
			if ($invoiceFoodHeader !== null)
			{
				$invoiceFoodHeader->is_inactive = !$invoiceFoodHeader->is_inactive;
				$invoiceFoodHeader->update(array('is_inactive'));
			}

			if (!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
		}
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
	}

	public function actionAjaxHtmlAddDetail($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$invoiceFood = $this->instantiate($id);

			$this->loadState($invoiceFood);

			$invoiceFood->addDetails();

			$this->renderPartial('_detail', array(
				'invoiceFood' => $invoiceFood,
			));
		}
	}

	public function actionAjaxHtmlRemoveDetail($id, $index)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$invoiceFood = $this->instantiate($id);

			$this->loadState($invoiceFood);

			$invoiceFood->removeDetailAt($index);

			$this->renderPartial('_detail', array(
				'$invoiceFood' => $invoiceFood,
			));
		}
	}

	public function actionAjaxJsonTotal($id, $index)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$invoiceFood = $this->instantiate($id);

			$this->loadState($invoiceFood);

			$total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($invoiceFood->details[$index], 'total')));
			$subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $invoiceFood->subTotal));
			$tax = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.0000', $invoiceFood->calculatedTax));
			$grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $invoiceFood->grandTotal));

			echo CJSON::encode(array(
				'total' => $total,
				'subTotal' => $subTotal,
				'tax' => $tax,
				'grandTotal' => $grandTotal,
			));
		}
	}

	public function actionAjaxJsonGrandTotal($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$invoiceFood = $this->instantiate($id);

			$this->loadState($invoiceFood);

			$tax = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.0000', $invoiceFood->calculatedTax));
			$grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $invoiceFood->grandTotal));

			echo CJSON::encode(array(
				'tax' => $tax,
				'grandTotal' => $grandTotal,
			));
		}
	}

	public function instantiate($id)
	{
		if (empty($id))
			$invoiceFood = new InvoiceFood(new InvoiceFoodHeader(), array());
		else
		{
			$invoiceFoodHeader = $this->loadModel($id);
			$invoiceFood = new InvoiceFood($invoiceFoodHeader, $invoiceFoodHeader->invoiceFoodDetails);
		}

		return $invoiceFood;
	}

	public function loadModel($id)
	{
		$model = InvoiceFoodHeader::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}

	public function loadState($invoiceFood)
	{
		if (isset($_POST['InvoiceFoodHeader']))
		{
			$invoiceFood->header->attributes = $_POST['InvoiceFoodHeader'];
		}
		if (isset($_POST['InvoiceFoodDetail']))
		{
			foreach ($_POST['InvoiceFoodDetail'] as $i => $item)
			{
				if (isset($invoiceFood->details[$i]))
					$invoiceFood->details[$i]->attributes = $item;
				else
				{
					$detail = new InvoiceFoodDetail();
					$detail->attributes = $item;
					$invoiceFood->details[] = $detail;
				}
			}
			if (count($_POST['InvoiceFoodDetail']) < count($invoiceFood->details))
				array_splice($invoiceFood->details, $i + 1);
		}
		else
			$invoiceFood->details = array();
	}
}
