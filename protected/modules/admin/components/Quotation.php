<?php

class Quotation extends CComponent
{
	public $header;
	public $details;

	public function __construct($header, array $details)
	{
		$this->header = $header;
		$this->details = $details;
	}
	
	public function generateCodeNumber($currentMonth, $currentYear)
	{
		$quotationHeader = QuotationHeader::model()->find(array(
			'order' => 'id DESC',
		));
		
		if ($quotationHeader !== null)
			$this->header->setCodeNumber($quotationHeader->cn_ordinal, $quotationHeader->cn_month, $quotationHeader->cn_year);
		
		$this->header->setCodeNumberByNext($currentMonth, $currentYear);
	}
	
//	public function addDetail($id)
//	{
//		$service = Service::model()->findByPk($id);
//
//		if ($service !== null)
//		{
//			$exist = false;
//			foreach ($this->details as $i => $detail)
//			{
//				if ($service->id === $detail->service_id)
//				{
//					$exist = true;
//					break;
//				}
//			}
//
//			if ($exist)
//				$this->details[$i]->amount++;
//			else
//			{
//				$detail = new QuotationDetail();
//				$detail->service_id = $service->id;
//				$this->details[] = $detail;
//			}
//		}
//	}
	
	public function addDetails()
	{
		$detail = new QuotationDetail();

		$this->details[] = $detail;
	}
	
	public function removeDetailAt($index)
	{
		array_splice($this->details, $index, 1);
	}

	public function validate()
	{
		$valid = $this->header->validate();

		foreach ($this->details as $detail)
		{
			$fields = array('amount');
			$valid = $detail->validate($fields) && $valid;
		}

		return $valid;
	}
    
    public function flush()
	{
		$valid = $this->header->save(false);
		
		foreach ($this->details as $detail)
		{
			if ($detail->isNewRecord)
				$detail->quotation_header_id = $this->header->id;
			
			$valid = $detail->save(false) && $valid;
		}

		return $valid;
	}

	public function save($dbConnection)
	{
		$dbTransaction = $dbConnection->beginTransaction();
		try
		{
			$valid = $this->validate() && $this->flush();
			if ($valid)
				$dbTransaction->commit();
			else
				$dbTransaction->rollback();
		}
		catch (Exception $e)
		{
			$dbTransaction->rollback();
			$valid = false;
		}

		return $valid;
	}
	
	public function getTotal()
	{
		$total = 0.00;
		foreach ($this->details as $detail)
			$total += $detail->amount;

		return $total;
	}
	
	public function getSubTotal()
	{
		$total = 0.00;
		foreach ($this->details as $detail)
			$total += $detail->amount;

		return $total;
	}
	
	public function getCalculatedTax()
	{
		return $this->subTotal * ($this->header->tax / 100);
	}

	public function getGrandTotal()
	{
		return $this->subTotal + $this->calculatedTax;
	}
}
