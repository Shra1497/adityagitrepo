<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(0);
class InvoiceController extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Invoice/InvoiceModel');
		$this->load->model('getQuery/getQueryModel');
		$this->load->model('Supplier/SupplierModel');
	}


	public function viewInvoice()
	{
		//$this->form_validation->set_rules('Customer_Id', 'Customer name', 'trim|required');
		$this->form_validation->set_rules('schedule_date', 'date', 'trim|required');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');

		if ($this->form_validation->run() == TRUE) {
		$data['getInvDetails'] 	= $this->InvoiceModel->getInvDetails();
		$data['getCustName'] 		= $this->getQueryModel->getCustName();
		$data['formSubmitFlag'] 		= 1;
		$this->load->view('Invoice/viewInvoice',$data);
		}
		else
		{

		$data['getCustName'] 		= $this->getQueryModel->getCustName();
		$this->load->view('Invoice/viewInvoice',$data);
		}
	}
	
	public function addInvoice()
	{
		$id 						= base64_decode($_GET['ID']);
		$data['getSchedule'] 		= $this->getQueryModel->getScheduleById($id);
		$data['getCustName'] 		= $this->getQueryModel->getCustName();
		$this->load->view('Invoice/addInvoice',$data);
	}
	public function createInvoice()
	{
	    
	     $this->session->unset_userdata('createS');
	     $this->form_validation->set_rules('Customer_Id', 'Customer_Id', 'trim|required');
		if (empty($_FILES['invoice_file']['name']))
        {
		$this->form_validation->set_rules('invoice_file', 'file', 'trim|required');
	    }
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');

		if ($this->form_validation->run() == TRUE) {

			//print_r($_SESSION);die;

			$ScreenCustomerId 	=$this->input->post('Customer_Id');
		

			 $ext = strtolower(end(explode('.', $_FILES['invoice_file']['name'])));
			 $tmpName = $_FILES['invoice_file']['tmp_name'];
             $errorMsg='';

			 if($ext === 'csv')
			 {
        		if(($handle = fopen($tmpName, 'r')) !== FALSE) 
    			{
        				set_time_limit(0);
        				$row = 0;
        				$msg1='';
        				$oaResult='';        		
        				$excelDataArray=array();
        				while(($data = fgetcsv($handle, 1000, ',')) !== FALSE)
        				 {
        				 	if($row==0)
        				 	{
        				 		$row++;
        				 		continue;
        				 	}

        				 	
        					$col_count = count($data);
        					 $invoice_no	= $data[0];
        					 $customer_id	= $ScreenCustomerId;
        					 $part_no	    = $data[2];
        					 $qty	        = $data[3];
        					 
        					  $explodeDate=explode('-', str_replace('/', '-',trim($data[1])));
        					  $d0=(strlen($explodeDate[0])<=1)?"0".$explodeDate[0]:$explodeDate[0];
        					  $d1=(strlen($explodeDate[1])<=1)?"0".$explodeDate[1]:$explodeDate[1];
        					  $d2=(strlen($explodeDate[2])<=1)?"0".$explodeDate[2]:$explodeDate[2];
        					  $correctDate=$d0."-".$d1."-".$d2;
        				
        					  $Date	        = date("Y-m-d",strtotime($correctDate));

                                $yearArray=explode('-',preg_replace('/\s+/', '',$_SESSION['current_year']));
								$mindate=date("Y-m-d",strtotime($yearArray[0]."-04-01")); //Ex. 2023-04-01
								$maxdate=date("Y-m-d",strtotime("20".$yearArray[1]."-03-31"));  //Ex. 2024-03-31
	                             if($Date>=$mindate && $Date<=$maxdate){
	 
	                             }else{
	                                $errorMsg.="<br>".$row.". Date Not Within The Financial Year : ".$data[1];
	                             }


        					  $res2 	= $this->getQueryModel->getCustomersbyid($customer_id);
        					  $partInfo 	= $this->getQueryModel->getPartBypartno($part_no);
        					  $part_id='';
        					  if($partInfo){
                                 $part_id=$partInfo['part_id'];
        					  }else{
        					  	 $errorMsg.="<br>".$row.". Invalid Part No : ".$part_no;
        					  }

        					  $res3 	= $this->getQueryModel->getOAbypartNoCust($customer_id,$part_id,$_SESSION['current_year']);
        					  
        					  //echo "<pre>";print_r($res3);
        					  $oaResult=sizeof($res3);
        					  $oaId=$res3[0]['id'];  

	                            if(empty($oaId)){
	    					  	 	$errorMsg.='<br>'.$row.'. OA record not found. '.$res2['name'].'- Part No '.$part_no;  
	    					    }

        					  if(empty($qty)){
                               $errorMsg.="<br>".$row.". Invalid Quantity : ".$qty;   
        					  }
 
                             
        					  $schDetails 	= $this->getQueryModel->getSchudaleIdByDate($oaId,$Date);
        					  $scResult=sizeof($schDetails);

        					
        					  if($scResult==0)
        					 {        					 	
        					 	 	$errorMsg.='<br>'.$row.'. Schedule not found. '.$res2['name'].'- Part No '.$part_no.' - For the Date '.$data[1].'<br>';        					 	 
        					 
        					 }
				        	$date = DateTime::createFromFormat('Y-d-m', $Date);
				            $Date=$date->format('Y-m-d');

                              $excelData = array(
                                'date' 		    => $Date,
                                'invoice_no' 	=> $invoice_no,
                                'customer_id' 	=> $customer_id,
                                'mast_inv_id' => $mast_inv_id,
                                'schedule_id' => $schDetails['id'],
                                'oa_det_id'   => $oaId,
                                'part_id' 	  => $part_id,
                                'qty' 	      => $qty,
                                );
                        
                            $excelDataArray[]=$excelData;
                        $row++;
        				}

        				if($errorMsg!='')
        				{
        					$this->session->set_flashdata('errorMsg', $errorMsg);
        					 redirect('/addInvoice');

        				}else
        				{

                            foreach ($excelDataArray as $mastrec){
                            	
                                $postDate = array(
                                'date' 		    => $mastrec['date'],
                                'invoice_no' 	=> $mastrec['invoice_no'],
                                'customer_id' 	=> $mastrec['customer_id'],
                                );
                               
                                 $mast_inv_id = $this->InvoiceModel->AddTranInvoiceMast($postDate);
                                
                                $postDetailsDate = array(
                                'mast_inv_id' => $mast_inv_id,
                                'schedule_id' => $mastrec['schedule_id'],
                                'oa_det_id'   => $mastrec['oa_det_id'],
                                'part_id' 	  => $mastrec['part_id'],
                                'qty' 	      => $mastrec['qty'],
                                );
                                

                                $det_inv_id = $this->InvoiceModel->AddTranInvoiceDetails($postDetailsDate);
                                
                                $invQty=$mastrec['qty'];
						$updatePartOpStock = $this->getQueryModel->getPartForInvoice($mastrec['part_id'],47);
						 //Operation id - 47(Packing)
						if(!empty($updatePartOpStock))
						{

							foreach ($updatePartOpStock as $key => $value) 
							{
								$id 	                = $value['id'];
								$date 	                = $value['date'];
								$doc 	                = $value['doc'];
								$op_id 	                = $value['op_id'];
								$mast_id 	            = $value['mast_id'];
								$mast_partsrcir_id 	    = $value['mast_partsrcir_id'];
                            	$available_qty   	    = $value['max_qty'];
						        $dpr_qty                = ($dpr_qty != "") ? $dpr_qty : 0;
								if($doc == "dpr")
								{   
							    	$UpdateDate67 = array(
        									'part_id' 			=> $part_id,
        									'operation_id' 		=> $op_id,
        									'mast_dpr_id' 	    => $mast_id,
        						            'year' 				=>  $_SESSION['current_year'],
        						            'doc_year' 			=>  $_SESSION['current_year'],
        									'issue_qty' 		=> ($available_qty>$invQty)?$invQty:$available_qty,
        									'year' 				=> $_SESSION['current_year'],
        									'branch_id' 		=> $_SESSION['branch_id'],
        									'created_by' 		=> $_SESSION['id'],
        									'updated_by' 		=> $_SESSION['id'],
        									'issue_doc_id' 		=> $det_inv_id,
        									'issue_doc_type' 	=> 'invoice',
                                            'updated_on' 		=> date("Y-m-d H:i:s"),
                                            'created_on' 		=> date("Y-m-d H:i:s")
								    );
								
									$result16 = $this->db->insert('tran_dpr_stock',$UpdateDate67);
									
									
								}

							     $used_qty =($available_qty>$invQty)?$invQty:$available_qty;
                                 $invQty =$invQty - $used_qty;
                                if ($invQty<=0)
                                {break;}
							
							} //updatePartOpStock foreach End

						 } //updatePartOpStock id

                            }
        				 }
        			} //end of fopen      			


        	 } //end of ext==csv
        	 $this->session->set_flashdata('createS', 'You have added schedule successfully.');
        	redirect('/viewInvoice'); 
		    
		}else
		 {
			$data['getCustName'] 		= $this->getQueryModel->getCustName();
			$this->load->view('Invoice/addInvoice',$data);
		}
		
	}

	
   

}

?>