<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(0);
class DeliveryCController extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('DeliveryChallan/DeliveryCModel');
		$this->load->model('getQuery/getQueryModel');
	}


	public function view()
	{
		$data['getTrandcmast'] = $this->getQueryModel->getTrandcmast();
		$this->load->view('DeliveryChallan/view',$data);
	}
	public function dcPrint()
	{
    	$id = base64_decode($_GET['ID']);
    	$data['companyDetails']     = $this->getQueryModel->companyDetails();
    	$data['getDCMastById'] 	    = $this->getQueryModel->getDCMastById($id);
		$data['getDCDetails']       = $this->getQueryModel->getDCDetails($id);
		$this->load->view('DeliveryChallan/dcPrint',$data);
	}
	public function add()
	{
		$id = base64_decode($_GET['ID']);
		$data['getSupplier']        = $this->getQueryModel->getSupplier(2);
		$data['getPartName']   		= $this->getQueryModel->getPartName();
		$data['getProdfamily'] 	    = $this->getQueryModel->getProductfamily();
		$data['getDCMastById'] 	    = $this->getQueryModel->getDCMastById($id);
		$data['getDCDetails']       = $this->getQueryModel->getDCDetails($id);
		$this->load->view('DeliveryChallan/add',$data);
	}
	
	public function createDC()
	{
	     //echo "<pre>";print_r($_POST);die;
		$this->session->unset_userdata('dcmsg');
	    $this->form_validation->set_rules('Supplier_Id', 'supplier', 'trim|required');
		$this->form_validation->set_rules('Other_date', 'date', 'trim|required');
		$this->form_validation->set_rules('dc_no', 'DC no.', 'trim|required');
		$this->form_validation->set_rules('vehicle_no', 'vehicle no.', 'trim|required');
		$this->form_validation->set_rules('transporter_name', 'transporter name', 'trim|required');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');

		if ($this->form_validation->run() == TRUE) {
            $DCTYPE = $this->input->post('dc_type');
            
            
            $parts_po_det_id	=$this->input->post('parts_po_det_id');
			$Part_Id			=$this->input->post('Part_Id');
			$op_id				=$this->input->post('Op_Id');
			$part_remark		=$this->input->post('part_remark');
			$qty_in_kgs			=$this->input->post('qty_in_kgs');
			$quantity			=$this->input->post('quantity');
			$rate				=$this->input->post('rate');
			$unit				=$this->input->post('Unit');
			$igst				=$this->input->post('igst');
			$cgst 				=$this->input->post('cgst');
			$sgst 				=$this->input->post('sgst');
			$max_qty 			=$this->input->post('max_qty');
			
			
            //echo $Part_Id[0] .' - ' . $op_id[0] .' - ' . $quantity[0] .' - ' . $rate[0];die;
            if(!empty($Part_Id[0] && $op_id[0] && $quantity[0] && $rate[0]))
		    {
		        
			$postDate = array(
				'supplier_id' 		=> $this->input->post('Supplier_Id'),
				'date' 				=> $this->input->post('Other_date'),
				'year'				=> $_SESSION['current_year'],
				'dc_no' 			=> $this->input->post('dc_no'),
				'vehicle_no' 		=> $this->input->post('vehicle_no'),
				'transporter_name' 	=> $this->input->post('transporter_name'),
				'dc_type' 			=> $this->input->post('dc_type'),
				'remarks' 			=> $this->input->post('Remark'),
				'branch_id ' 		=> $_SESSION['branch_id'],
				'created_by ' 		=> $_SESSION['id'],
				'created_on ' 		=> date("Y-m-d"),
				);
				
			
			$mast_dc_id = $this->DeliveryCModel->AddTrandcMast($postDate);

			
    			foreach($Part_Id as $key => $part_id)
    			{
    				$postDetails = array(
    				'mast_dc_id' 	    => $mast_dc_id,
    				'part_id' 			=> $part_id,
    				'op_id' 			=> $op_id[$key],
    				'qty_in_kgs' 		=> $qty_in_kgs[$key],
    				'qty' 				=> $quantity[$key],
    				'parts_po_det_id' 	=> $parts_po_det_id[$key],
    				'max_qty' 	        => $max_qty[$key],
    				'rate' 	            => $rate[$key],
    				'unit' 	            => $unit[$key],
    				'igst' 	            => $igst[$key],
    				'cgst' 	            => $cgst[$key],
    				'sgst' 	            => $sgst[$key],
    				'created_by ' 		=> $_SESSION['id'],
    				'created_on ' 		=> date("Y-m-d"),
    				);
    
    				$det_dc_id = $this->DeliveryCModel->AddTrandcDetails($postDetails);
    					$issue_doc_id = $this->db->insert_id();
    				
    				$postStockDetails = array(
        				'mast_dc_id' 	=> $mast_dc_id,
        				'det_dc_id' 	=> $det_dc_id,
        				'part_id' 		=> $part_id,
        				'op_id' 			=> $op_id[$key],
        				'year' 			=> $_SESSION['current_year'],
        				'doc_year' 		=> $_SESSION['current_year'],
        				'issue_qty' 	=> $quantity[$key],
        				'issue_doc_type'=> 'tran_dc',
        				'issue_doc_id' 	=> $det_dc_id,
        				'created_by ' 	=> $_SESSION['id'],
        				'created_on ' 	=> date("Y-m-d"),
        				);
        				
        		$this->DeliveryCModel->AddDCTranStock($postStockDetails);
        		
        		$dc_qty = $quantity[$key];
        		
        		
        		
        		
        		
        		$updatePartOpStock = $this->getQueryModel->updatePartOpStock($part_id,$op_id[$key]); 
        	//	echo "<pre>";
              //  print_r($updatePartOpStock);
                //die;
                        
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
							    $dc_Qty                 = ($dc_qty != "") ? $dc_qty : 0;
                                
								if($doc == "dpr")
								{   
							    	$UpdateDate67 = array(
        									'part_id' 			=> $part_id,
        									'operation_id' 		=> $op_id,
        									'mast_dpr_id' 	    => $mast_id,
        						            'year' 				=>  $_SESSION['current_year'],
        						            'doc_year' 			=>  $_SESSION['current_year'],
        									'issue_qty' 		=> ($available_qty>$dc_qty)?$dc_qty:$available_qty,
        									'year' 				=> $_SESSION['current_year'],
        									'branch_id' 		=> $_SESSION['branch_id'],
        									'created_by' 		=> $_SESSION['id'],
        									'updated_by' 		=> $_SESSION['id'],
        									'issue_doc_id' 		=> $issue_doc_id,
        									'issue_doc_type' 	=> 'tran_dc'
								    );
								
									$result16 = $this->db->insert('tran_dpr_stock',$UpdateDate67);
									
									
								}else{
								    
								    $UpdateDate67 = array(
        									'part_id' 			    => $part_id,
        									'op_id' 		        => $op_id,
        									'mast_partsrcir_id' 	=> $mast_partsrcir_id,
        									'det_partsrcir_id' 	    => $mast_id,
        						            'year' 				    =>  $_SESSION['current_year'],
        						            'doc_year' 			    =>  $_SESSION['current_year'],
        									'issue_qty' 		    => ($available_qty>$dc_qty)?$dc_qty:$available_qty,
        									'year' 				    => $_SESSION['current_year'],
        									'branch_id' 	    	=> $_SESSION['branch_id'],
        									'created_by' 		    => $_SESSION['id'],
        									'updated_by' 		    => $_SESSION['id'],
        									'issue_doc_id' 		    => $issue_doc_id,
        									'issue_doc_type' 	    => 'tran_dc'
								    );
								    
									$result16 = $this->db->insert('tran_partsrcir_stock',$UpdateDate67);
								}
                                
                                //$dc_qty = $quantity[$key];
                                $used_qty =($available_qty>$dc_qty)?$dc_qty:$available_qty;
                                 $dc_qty =$dc_qty - $used_qty;
                                if ($dc_Qty<=0)
                                {break;}
							
							} //updatePartOpStock foreach End

						 } //updatePartOpStock id

					
					
					
					
        		
    			}
		    
            redirect('/viewDeliveryC');
		    }
		    else{
		        $this->session->set_flashdata('dcmsg', 'Part Delivery Challan Details should be mandatory!');
		        $this->add();
		    }

		}else
		 {
			$this->add();
		}
		
	}
	
	public function updateDC()
	{
	    //echo "<pre>";print_r($_POST);die;
			$editId			=$this->input->post('editId');
			$DCDId		    =$this->input->post('DCDId');
			$edit_quantity		=$this->input->post('edit_quantity');
		

			foreach($DCDId as $key => $mast_dc_id)
			{
				$updatepostDate = array(
				'qty' 	=> $edit_quantity[$key],
				'updated_by ' => $_SESSION['id'],
				'updated_on ' => date("Y-m-d"),
				);

			$res=$this->DeliveryCModel->UpdateTrandcDetails($updatepostDate,$mast_dc_id);
			}

			/*-------------Update Otherpo_mast and insert Otherpo_details-------------*/

			$postDate = array(
				'supplier_id' 		=> $this->input->post('Supplier_Id'),
				'date' 				=> $this->input->post('Other_date'),
				'year'				=> $_SESSION['current_year'],
				'dc_no' 			=> $this->input->post('dc_no'),
				'vehicle_no' 		=> $this->input->post('vehicle_no'),
				'transporter_name' 	=> $this->input->post('transporter_name	'),
				'dc_type' 			=> $this->input->post('dc_type'),
				'remarks' 			=> $this->input->post('Remark'),
				'updated_by ' 		=> $_SESSION['id'],
				'updated_on ' 		=> date("Y-m-d"),
				);
			$this->DeliveryCModel->UpdateTrandcMast($postDate,$editId);

			$parts_po_det_id	=$this->input->post('parts_po_det_id');
			$Part_Id			=$this->input->post('Part_Id');
			$op_id				=$this->input->post('Op_Id');
			$part_remark		=$this->input->post('part_remark');
			$qty_in_kgs			=$this->input->post('qty_in_kgs');
			$quantity			=$this->input->post('quantity');
			$rate				=$this->input->post('rate');
			$unit				=$this->input->post('Unit');
			$igst				=$this->input->post('igst');
			$cgst 				=$this->input->post('cgst');
			$sgst 				=$this->input->post('sgst');
			$max_qty 			=$this->input->post('max_qty');
            
            if($DCTYPE == 1 && $Part_Id[0] !='')
            {
    			foreach($Part_Id as $key => $part_id)
    			{
    			    $postDetails = array(
    				'mast_dc_id' 	    => $mast_dc_id,
    				'part_id' 			=> $part_id,
    				'op_id' 			=> $op_id[$key],
    				'qty_in_kgs' 		=> $qty_in_kgs[$key],
    				'qty' 				=> $quantity[$key],
    				'parts_po_det_id' 	=> $parts_po_det_id[$key],
    				'max_qty' 	        => $max_qty[$key],
    				'created_by ' 		=> $_SESSION['id'],
    				'created_on ' 		=> date("Y-m-d"),
    				);
    
    				$result=$this->DeliveryCModel->AddTrandcDetails($postDetails);
    			}
            }
            if($DCTYPE == 0 && $Part_Id[0] !='')
            {
    			foreach($Part_Id as $key => $part_id)
    			{
    				$postDetails = array(
    				'mast_dc_id' 	    => $editId,
    				'part_id' 			=> $part_id,
    				'op_id' 			=> $op_id[$key],
    				'qty' 				=> $quantity[$key],
    				'dpr_id' 			=> $quantity[$key],
    				'rcir_id' 			=> $quantity[$key],
    				/*'rate' 			=> $rate[$key],
    				'uom' 				=> $unit[$key],
    				'igst' 				=> $igst[$key],
    				'cgst' 				=> $cgst[$key],
    				'sgst' 				=> $sgst[$key],*/
    				'created_by ' 		=> $_SESSION['id'],
    				'created_on ' 		=> date("Y-m-d"),
    				);
    
    				$result=$this->DeliveryCModel->AddTrandcDetails($postDetails);
    			}
            }
			redirect('/viewDeliveryC');
		
	}
	
	public function getPoRateDetails()
	{
	     
	   $res     = $this->getQueryModel->getPoRateDetails();
	  
	   $partId = $res['part_id'];
	   if(!empty($partId))
	   {
	   $opId = $res['op_id'];
	   $maxQ   = $this->getQueryModel->getPrevOpQty($partId,$opId);
	   //$maxQ   = $this->getQueryModel->getSumOfQty($partId,$OPres['op_id']);
	   
	   $array = array('id'=>$res['id'],'rate'=>$res['rate'],'uom'=>$res['uom'],'part_remark'=>$res['part_remark'],'igst'=>$res['igst'],'cgst'=>$res['cgst'],'sgst'=>$res['sgst'],'max_qty'=>$maxQ);
	   echo json_encode($array);
	   }else
	   {
	       echo "PO not found for this operation.";
	   }
	    
	}
	
	public function getDCOpByPartId()
	{
	    if(!empty($_POST))
	    {
    	    $Part_Id 	=$this->input->post('Part_Id');
    	    $Supplier_Id =$this->input->post('Supplier_Id');
    		$getOpData  = $this->getQueryModel->getDCOperationByPart($Part_Id,$Supplier_Id);
    		//echo '<select class="form-control Part_Id" id="Part_Id" name="Part_Id[]" value="">';
    			echo '<option value="">Operation</option>';
    			foreach($getOpData as $list)
    			{ 
    			$opDetails  = $this->getQueryModel->getOperationsById($list['op_id']);
    			$ids=$opDetails['id'];
    			$name=$opDetails['Name'];
    			echo '<option value="'.$ids.'" >'.$name.'</option>';
    			 } 
    		// echo '</select>';
	    }
	}
	
	public function getQtyByKG()
	{
	    if(!empty($_POST))
	    {
    	    $Part_Id 	=$this->input->post('Part_Id');
    	    $qty_in_kgs 	=$this->input->post('qty_in_kgs');
    	    $NWeight = $this->getQueryModel->getNetWeightByPartId($Part_Id);
    		echo $qtyinkgs = $qty_in_kgs*1000/$NWeight['netweight'];
    	    
	    }
	}

	public function deleteDCDetails(){
		$postDate = array(
				'isdeleted' => '1',
				);
		$data = $this->DeliveryCModel->deleteDcDetails($postDate);

		    $mast_dc_id=$_POST['editId'];		
				$postStockDetails = array(
        				'issue_qty' 	=> 0,
        				'updated_by ' 	=> $_SESSION['id'],
        				'updated_on ' 	=> date("Y-m-d"),
        				);
			$res=$this->DeliveryCModel->UpdateDCStock($postStockDetails,$mast_dc_id);
	}


}

?>