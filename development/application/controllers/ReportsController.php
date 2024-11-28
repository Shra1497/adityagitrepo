<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(0);
class ReportsController extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Reports/ReportsModel');
		$this->load->model('getQuery/getQueryModel');
	}
    
    public function SchVSDesPatchR()
	{
	    $Part_Id    = $_POST['Part_Id'];
	    $fromd      = $_POST['schedule_from_date'];
	    $fromDate 	= date("Y-m-d", strtotime($fromd)); 
	    $tod        = $_POST['schedule_to_date'];
	    $toDate 	= date("Y-m-t", strtotime($tod)); 
		
		$data['getProdfamily'] 	    = $this->getQueryModel->getProductfamily();
		if(!empty($Part_Id))
		{
		$data['getScheduleQty'] = $this->ReportsModel->getScheduleQty($Part_Id,$fromDate,$toDate);
		$data['getInvoiceQty'] 	= $this->ReportsModel->getInvoiceQty($Part_Id,$fromDate,$toDate);
		}else
		{
		   $data['getScheduleQtyInvoiceQtyAll'] = $this->ReportsModel->getScheduleQtyInvoiceQtyAll($fromDate,$toDate);
		}
		$this->load->view('Reports/ScheduleVSDesPatchR',$data);
	}
	public function OperPerformanceR(){
        $data['Getoperators'] = $this->getQueryModel->GetusersOperator();
		$this->load->view('Reports/operatorPerReport',$data);
	}

	public function showOPereport(){
		$Id=base64_decode($_GET['id']);
		$frm_date=$_GET['fromDate'];
		$to_date=$_GET['toDate'];
       
        $data['OperatorsDetails'] = $this->getQueryModel->getPerformData($Id,$frm_date,$to_date);
		$this->load->view('Reports/showOPereport',$data);
	}

	public function predispatchIR(){
          $Id=base64_decode($_GET['ID']);
          $data['getPartNameById'] = $this->getQueryModel->getPartsById($Id);
          $data['companyDetails']     = $this->getQueryModel->companyDetails();
          $data['getQCById'] 			= $this->getQueryModel->getQCById($Id);
          	$this->load->view('Reports/preDispatchIReport',$data);
	}
	public function RMStockDetails(){
           $data['RMStockDetails'] = $this->getQueryModel->getRMStockDetails();
           $data['formSubmitFlag'] 		= 1;
          $this->load->view('Reports/RMStockDetails',$data);
	}
	public function PartStockDetails(){
		  $data['RMStockDetails'] = $this->getQueryModel->getPartsStockDetails();
          $this->load->view('Reports/PartStockDetails',$data);
	}

}

?>