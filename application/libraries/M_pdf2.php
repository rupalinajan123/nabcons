<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
 
include_once APPPATH.'/third_party/mpdf/mpdf.php';
 
class M_pdf2 {
 
    public $param;
    public $pdf;
 
    public function __construct($param = '"utf-8","A4","","",10,10,10,10,6,3')
    {
        $this->param =$param;
        $this->pdf2 = new mPDF($this->param);
    }
}