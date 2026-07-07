<?php

class InvoiceController extends Controller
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
		$invoice = $this->instantiate(null);

		$invoice->generateCodeNumber(date('m'), date('y'));

		$invoice->header->admin_id = Yii::app()->user->id;

		$service = Search::bind(new Service('search'), isset($_GET['Service']) ? $_GET['Service'] : array());

		$error = false;
		if (isset($_POST['Submit']))
		{
			$this->loadState($invoice);

			if ($invoice->save(Yii::app()->db))
				$this->redirect(array('view', 'id' => $invoice->header->id));
		}

		$this->render('create', array(
			'invoice' => $invoice,
			'service' => $service,
			'error' => $error,
		));
	}

	public function actionUpdate($id)
	{
		$invoice = $this->instantiate($id);

		$invoice->header->admin_id = Yii::app()->user->id;

		$service = Search::bind(new Service('search'), isset($_GET['Service']) ? $_GET['Service'] : array());

		$error = false;
		if (isset($_POST['Submit']))
		{
			$this->loadState($invoice);

			if ($invoice->save(Yii::app()->db))
				$this->redirect(array('view', 'id' => $invoice->header->id));
			else
				$error = true;
		}

		$this->render('create', array(
			'invoice' => $invoice,
			'service' => $service,
			'error' => $error,
		));
	}

	public function actionView($id)
	{
		$invoiceHeader = $this->loadModel($id);

		$this->render('view', array(
			'invoiceHeader' => $invoiceHeader,
		));
	}

	public function actionMemo($id)
	{
		$invoice = $this->loadModel($id);

		$this->render('memo', array(
			'invoice' => $invoice,
			'isPdf' => false,
		));
	}

	public function actionEmail($id)
	{
		$invoice = $this->loadModel($id);

		$headers = "Content-type: text/html;charset=iso-8859-1\r\nFrom: " . Yii::app()->params['adminEmail'] . "\r\nReply-To: " . $invoice->email;
		$messageBody = $this->renderPartial('_email', array('invoice' => $invoice), true);
		mail($invoice->email, 'Natashine - Invoice No # ' . $invoice->getCodeNumber(InvoiceHeader::CN_CONSTANT), $messageBody, $headers);
		Yii::app()->user->setFlash('email', 'Invoice has been sent!');
//		$this->refresh();

		$this->redirect(array('view', 'id' => $id));
	}

	public function actionPdf($id)
	{
		$invoice = $this->loadModel($id);

		require_once(dirname(__FILE__) . '/../../../extensions/html2pdf/html2pdf.class.php');
		$html2pdf = new HTML2PDF('P', 'A4', 'en');
		$html2pdf->WriteHTML('<style>' . file_get_contents(dirname(Yii::app()->request->scriptFile) . '/css/transaction/memo.css') . '</style>');
		$html2pdf->WriteHTML($this->renderPartial('memo', array('invoice' => $invoice, 'isPdf' => true), true));
		$html2pdf->Output('memo.pdf');
	}

	public function actionAdmin()
	{
		$model = Search::bind(new InvoiceHeader('search'), isset($_GET['InvoiceHeader']) ? $_GET['InvoiceHeader'] : array());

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

	public function actionIndex()
	{
		$dataProvider = new CActiveDataProvider('InvoiceHeader',array(
			'criteria'=>array(
				'order'=>'id DESC',
			),
		));
		
		if (isset($_POST['InvoiceHeaderId']))
		{
			$model = InvoiceHeader::model()->findByPk($_POST['InvoiceHeaderId']);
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
			$invoiceHeader = $this->loadModel($id);
			if ($invoiceHeader !== null)
			{
				$invoiceHeader->is_inactive = !$invoiceHeader->is_inactive;
				$invoiceHeader->update(array('is_inactive'));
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
//			$invoice = $this->instantiate($id);
//
//			$this->loadState($invoice);
//
//			if (isset($_POST['ServiceId']))
//				$invoice->addDetail($_POST['ServiceId']);
//
//			$this->renderPartial('_detail', array(
//				'invoice' => $invoice,
//				'error' => false,
//			));
//		}
//	}

	public function actionAjaxHtmlAddDetail($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$invoice = $this->instantiate($id);

			$this->loadState($invoice);

			$invoice->addDetails();

			$this->renderPartial('_detail', array(
				'invoice' => $invoice,
			));
		}
	}

	public function actionAjaxHtmlRemoveDetail($id, $index)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$invoice = $this->instantiate($id);

			$this->loadState($invoice);

			$invoice->removeDetailAt($index);

			$this->renderPartial('_detail', array(
				'$invoice' => $invoice,
				'error' => false,
			));
		}
	}

	public function actionAjaxJsonTotal($id, $index)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$invoice = $this->instantiate($id);

			$this->loadState($invoice);

			$amount = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($invoice->details[$index], 'amount')));
			$subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $invoice->subTotal));
			$tax = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $invoice->calculatedTax));
			$grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $invoice->grandTotal));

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
			$invoice = $this->instantiate($id);

			$this->loadState($invoice);

			$tax = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $invoice->calculatedTax));
			$grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $invoice->grandTotal));

			echo CJSON::encode(array(
				'tax' => $tax,
				'grandTotal' => $grandTotal,
			));
		}
	}

	public function instantiate($id)
	{
		if (empty($id))
			$invoice = new Invoice(new InvoiceHeader(), array());
		else
		{
			$invoiceHeader = $this->loadModel($id);
			$invoice = new Invoice($invoiceHeader, $invoiceHeader->invoiceDetails);
		}

		return $invoice;
	}

	public function loadModel($id)
	{
		$model = InvoiceHeader::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}

	public function loadState($invoice)
	{
		if (isset($_POST['InvoiceHeader']))
		{
			$invoice->header->attributes = $_POST['InvoiceHeader'];
		}
		if (isset($_POST['InvoiceDetail']))
		{
			foreach ($_POST['InvoiceDetail'] as $i => $item)
			{
				if (isset($invoice->details[$i]))
					$invoice->details[$i]->attributes = $item;
				else
				{
					$detail = new InvoiceDetail();
					$detail->attributes = $item;
					$invoice->details[] = $detail;
				}
			}
			if (count($_POST['InvoiceDetail']) < count($invoice->details))
				array_splice($invoice->details, $i + 1);
		}
		else
			$invoice->details = array();
	}
}
