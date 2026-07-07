<?php

class QuotationDetail extends QuotationDetailBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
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