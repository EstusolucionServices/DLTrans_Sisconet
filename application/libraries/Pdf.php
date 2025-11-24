<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . '../vendor/autoload.php';

class Pdf
{

	protected $mpdf;

	public function __construct($config = [])
	{
		$this->mpdf = new \Mpdf\Mpdf($config);
	}

	public function loadHtml($html)
	{
		$this->mpdf->WriteHTML($html);
	}

	public function Output($filename = 'document.pdf', $dest = 'I')
	{
		$this->mpdf->Output($filename, $dest);
	}
}
