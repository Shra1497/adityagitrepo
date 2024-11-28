<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(0);
class PRCIRController extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('PRCIR/PRCIRModel');
		$this->load->model('getQuery/GetQueryModel');
	}


	public function PartsRCIR()
	{
		$data['getPartRCIR'] = $this->GetQueryModel->getPartRCIR();
		$this->load->view('PartsRCIR/viewRCIR',$data);
	}
	public function addPartRCIR()
	{
		$id = base64_decode($_GET['ID']);
		$data['Supplier']   = $this->GetQueryModel->getSupplier(3);
		$data['getPRCIRMast']   = $this->GetQueryModel->getPartRCIRMastByID($id);
		$data['getPartRCIRDetails']   = $this->GetQueryModel->getPartRCIRDetailsByID($id);
		$this->load->view('PartsRCIR/addPartRCIR',$data);
	}
	
	public function createPartRCIR()
	{
		// echo "<pre>";print_r($_POST);die;
		$this->session->unset_userdata('oamsg');
	    $this->form_validation->set_rules('date', 'date', 'trim|required');
		$this->form_validation->set_rules('supplier_challan_no', 'challan no', 'trim|required');
		$this->form_validation->set_rules('supplier_challan_date', 'challan date', 'trim|required');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');

		if ($this->form_validation->run() == TRUE) {
            if(!empty($_POST['checkboxVal']))
		    {
		     
		        
			$postDate = array(
				'supplier_id' 		=> $this->input->post('supplierId'),
				'branch_id'			=> $_SESSION['branch_id'],
				'date'			    => $this->input->post('date'),
				'year'				=> $_SESSION['current_year'],
				'challan_date' 		=> $this->input->post('supplier_challan_date'),
				'challan_no' 	    => $this->input->post('supplier_challan_no'),
				'created_by ' 		=> $_SESSION['id'],
				'created_on ' 		=> date("Y-m-d"),
				);
			$mast_partsrcir_id  =  $this->PRCIRModel->AddTranRcirMast($postDate);
			
			
    			foreach ($_POST['checkboxVal'] as $key => $value) 
    			{
    			    $keys                   =  array_search($value,$_POST['part_id'],true);
    			    $tran_partspo_det_id	= $_POST['tran_partspo_det_id'][$keys];
    			    $part_id	            = $_POST['part_id'][$keys];
    			    $supp_schedule_id	    = $_POST['supp_schedule_id'][$keys];
    			    $ordered_qty            = $_POST['ordered_qty'][$keys];
                    $rec_qty	            = $_POST['rec_qty'][$keys];
                    $bal_qty	            = $_POST['bal_qty'][$keys];
                    $rcir_qty               = $_POST['rcir_qty'][$keys];
                   
                    $partPoDetails = $this->GetQueryModel->getpartPodetById($tran_partspo_det_id);
                  
                    $postDetails = array(
        				'mast_partsrcir_id' 	=> $mast_partsrcir_id,
        				'tran_partspo_det_id' 	=> $tran_partspo_det_id,
        				'part_id' 			    => $part_id,
        				'op_id' 		        => $partPoDetails['op_id'],
        				'year' 				    => $_SESSION['current_year'],
        				'qty' 				    => $rcir_qty,
        				'supp_schedule_id' 		=> $supp_schedule_id,
        				//'dc_det_id' 		    => $dc_det_id,
        				'created_by ' 		    => $_SESSION['id'],
        				'created_on ' 		    => date("Y-m-d"),
        				);

				$det_partsrcir_id = $this->PRCIRModel->AddTranRcirDetails($postDetails);
				
				$postStockDetails = array(
        				'mast_partsrcir_id' 	=> $mast_partsrcir_id,
        				'det_partsrcir_id' 	    => $det_partsrcir_id,
        				'part_id' 			    => $part_id,
        				'op_id' 		        => $partPoDetails['op_id'],
        				'year' 				    => $_SESSION['current_year'],
        				'doc_year' 				=> $_SESSION['current_year'],
        				'received_qty' 			=> $rcir_qty,
        				'branch_id'			    => $_SESSION['branch_id'],
        				'received_doc_type' 	=> 'p_rcir',
        				'received_doc_id' 	    => $det_partsrcir_id,
        				'created_by ' 		    => $_SESSION['id'],
        				'created_on ' 		    => date("Y-m-d"),
        				);
        				
        		$x = $this->PRCIRModel->AddPTranRcirStock($postStockDetails);
        		//echo $x;
        				$data = $this->GetQueryModel->GetScheduleProdPlanIdById($supp_schedule_id);
		
        		//echo $this->db->last_query(); 
				if($data['prod_plan_id'] > 0)
				{
				    	$postStockDetails = array(
        				'mast_partsrcir_id' 	=> $mast_partsrcir_id,
        				'det_partsrcir_id' 	    => $det_partsrcir_id,
        				'part_id' 			    => $part_id,
    					'op_id' 		        => $partPoDetails['op_id'],
        				'year' 				    => $_SESSION['current_year'],
        				'doc_year' 				=> $_SESSION['current_year'],
        				'booked_qty' 			=> ($data['qty'] > $rcir_qty) ? $rcir_qty : $data['qty'],
        				'branch_id'			    => $_SESSION['branch_id'],
        				'booked_doc_type' 	    => 'prod_plan',
        				'booked_doc_id' 	    => $data['prod_plan_id'],
        				'created_by ' 		    => $_SESSION['id'],
        				'created_on ' 		    => date("Y-m-d")
        				);
        				
        	    	$this->PRCIRModel->AddPTranRcirStock($postStockDetails);
				    
				}
			
    			}
		    
			
			redirect(base_url('PartsRCIR'));	

		}else
		 {
		    $this->session->set_flashdata('oamsg', 'Part RCIR Details should be mandatory!');
			$this->addPartRCIR();
		}
		    
		}else
		 {
			$this->addPartRCIR();
		}
		
	}
	
	public function updatePartRCIR()
	{
		//echo "<pre>";print_r($_POST);die;
		$this->session->unset_userdata('oamsg');
	    $this->form_validation->set_rules('supplier_challan_no', 'challan no', 'trim|required');
		$this->form_validation->set_rules('supplier_challan_date', 'challan date', 'trim|required');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');
        
        $mast_edit_id	= $_POST['mast_edit_id'];
        
		if ($this->form_validation->run() == TRUE) {
            if(!empty($_POST['checkboxVal']))
		    {
			$postDate = array(
				'supplier_id' 		=> $this->input->post('supplierId'),
				'branch_id'			=> $_SESSION['branch_id'],
				'year'				=> $_SESSION['current_year'],
				'challan_date' 		=> $this->input->post('supplier_challan_date'),
				'challan_no' 	    => $this->input->post('supplier_challan_no'),
				'created_by ' 		=> $_SESSION['id'],
				'created_on ' 		=> date("Y-m-d"),
				);
			$mast_partsrcir_id  =  $this->PRCIRModel->UpdateTranRcirMast($postDate,$mast_edit_id);
			
			
    			foreach ($_POST['checkboxVal'] as $key => $value) 
    			{
    			    $keys       =  array_search($value,$_POST['part_id'],true);
    			    $tran_partspo_det_id	= $_POST['tran_partspo_det_id'][$keys];
    			    $part_id	= $_POST['part_id'][$keys];
    			    $supp_schedule_id	= $_POST['supp_schedule_id'][$keys];
    			    $ordered_qty= $_POST['ordered_qty'][$keys];
                    $rec_qty	= $_POST['rec_qty'][$keys];
                    $bal_qty	= $_POST['bal_qty'][$keys];
                    $rcir_qty= $_POST['rcir_qty'][$keys];
                    
                    $partPoDetails = $this->GetQueryModel->getpartPodetById($tran_partspo_det_id);
                    
                    $postDetails = array(
        				'mast_partsrcir_id' 	    => $mast_partsrcir_id,
        				'tran_partspo_det_id' 	=> $tran_partspo_det_id,
        				'part_id' 			    => $part_id,
        				'op_id' 		        => $partPoDetails['op_id'],
        				'year' 				    => $_SESSION['current_year'],
        				'qty' 				    => $rcir_qty,
        				'supp_schedule_id' 		=> $supp_schedule_id,
        				'created_by ' 		    => $_SESSION['id'],
        				'created_on ' 		    => date("Y-m-d"),
        				);

				$detPartsrcirId = $this->PRCIRModel->AddTranRcirDetails($postDetails);
				
				
				$postStockDetails = array(
        				'mast_partsrcir_id' 	=> $mast_partsrcir_id,
        				'det_partsrcir_id' 	    => $detPartsrcirId,
        				'part_id' 			    => $part_id,
        				'op_id' 		        => $partPoDetails['op_id'],
        				'year' 				    => $_SESSION['current_year'],
        				'doc_year' 				=> $_SESSION['current_year'],
        				'received_qty' 			=> $rcir_qty,
        				'branch_id'			    => $_SESSION['branch_id'],
        				'received_doc_type' 	=> 'p_rcir',
        				'received_doc_id' 	    => $detPartsrcirId,
        				'created_by ' 		    => $_SESSION['id'],
        				'created_on ' 		    => date("Y-m-d"),
        				);
        				
        		$x = $this->PRCIRModel->AddPTranRcirStock($postStockDetails);
        		
        		$data = $this->GetQueryModel->GetScheduleProdPlanIdById($supp_schedule_id);
        		
        		if($data['prod_plan_id'] > 0)
				{
				    	$postStockDetails = array(
        				'mast_partsrcir_id' 	=> $mast_partsrcir_id,
        				'det_partsrcir_id' 	    => $detPartsrcirId,
        				'part_id' 			    => $part_id,
    					'op_id' 		        => $partPoDetails['op_id'],
        				'year' 				    => $_SESSION['current_year'],
        				'doc_year' 				=> $_SESSION['current_year'],
        				'booked_qty' 			=> ($data['qty'] > $rcir_qty) ? $rcir_qty : $data['qty'],
        				'branch_id'			    => $_SESSION['branch_id'],
        				'booked_doc_type' 	    => 'prod_plan',
        				'booked_doc_id' 	    => $data['prod_plan_id'],
        				'created_by ' 		    => $_SESSION['id'],
        				'created_on ' 		    => date("Y-m-d")
        				);
        				
        	    	$this->PRCIRModel->AddPTranRcirStock($postStockDetails);
				    
				}
				
				
				
    			}
    		}
    		
    		$edit_id	= $_POST['edit_id'];
        
    		foreach($edit_id as $key =>$rows)
    		{
    		    $mast_partsrcir_id = $rows;
    		    $postUDetails = array(
        				'qty' 				    => $_POST['edit_Quantity'][$key],
        				'updated_by ' 		    => $_SESSION['id'],
        				'updated_on ' 		    => date("Y-m-d"),
        				);

				$this->PRCIRModel->UpdateTranRcirDetails($postUDetails,$mast_partsrcir_id);
    		}
    		
		redirect(base_url('PartsRCIR'));
		    
		}else
		 {
			$this->addPartRCIR();
		}
		
	}
	

	public function getRCIRQty()
	{
	    if(!empty($_POST))
	    {
	    $supId 	=$this->input->post('supId');
	    $MastId 	=$this->input->post('MastId');
	    $getQty  = $this->GetQueryModel->getRCIRQty($supId);
	    
	    //print_r($getQty);die;
	    
	   echo '<h3>Part RCIR Details Add</h3> (Add New Items)';
    
        	echo '<table id="example" class="display dt-responsive overflow-auto" style="width:100%;border: 1px solid #ebebeb;">
        <thead>
        <tr>
        <th width="5%"></th>
        <th width="10%">Part ID</th>
        <th width="15%">Part No.</th>
        <th width="20%">Part Name</th>
        <th width="10%">Order Qty</th>
        <th width="10%">Rec. Qty till date</th>
        <th width="10%">Bal. Qty</th>
        <th width="20%">Rec. Qty</th>
        </tr>
        </thead><tbody>';
         $total = sizeof($getQty);     
         if($total !=0){
		foreach($getQty as $row)
			{ 
			 $partD  = $this->GetQueryModel->getPartsById($row['part_id']);
			 echo '<input type="hidden" name="supp_schedule_id[]" value="'.$row['id'].'">';
			 echo '<input type="hidden" name="tran_partspo_det_id[]" value="'.$row['tran_partspo_det_id'].'">';
			 echo '<input type="hidden" name="op_id[]" value="'.$row['op_id'].'">';
			 echo '<input type="hidden" name="ordered_qty[]" value="'.$row['ordered_qty'].'">';
			 echo '<input type="hidden" name="rec_qty[]" value="'.$row['rec_qty'].'">';
			 echo '<input type="hidden" name="bal_qty[]" id="bal_qty'.$row['part_id'].'" value="'.$row['bal_qty'].'">';
			 echo '<input type="hidden" name="part_id[]" value="'.$row['part_id'].'">';
			echo '<tr>
           <td > 
            <input name="checkboxVal[]" type="checkbox" value="'.$row['part_id'].'">
            </td>
            <td > '.$partD['part_id'].' </td>
            <td > '.$partD['partno'].' </td>
            <td > '.$partD['name'].' </td>
            <td > '.$row['ordered_qty'].' </td>
            <td > '.$row['rec_qty'].' </td>
            <td > '.$row['bal_qty'].' </td>
            
            <td > 
            <input id="rcir_qty'.$row['part_id'].'" name="rcir_qty[]" type="text" class="form-control" placeholder="Quantity" onInput="checkQty('.$row['part_id'].')">
            <div id="qtyExit'.$row['part_id'].'" style="display:none;font-size: 13px;color: red;margin-top: 5px;">Invalid Qty</div>
            </td>
            </tr>';
			
                                    
			 }
         }else
         {
             echo '<tr><td colspan="8" style="color: #ff0000;">Not Part RCIR found.</td></tr>';
         }
			 echo '</thead></table>
			 <br><div class="col-12" >';
			 if($MastId=='')
			 {
            echo '<button type="submit" class="btn btn-primary" >Add</button>&nbsp;&nbsp;';
			 }else
			 {
            echo '<button type="submit" class="btn btn-primary" >Update</button>&nbsp;&nbsp;';
			 }
            echo '<a href="/PartsRCIR"><button type="button" id="btnCloseCustomer" class="btn btn-danger" data-bs-dismiss="modal">Close</button></a>
            </div>
			 ';
	    }
	}

	public function deleteBookedQty()
	{
	    $id = $_POST['id'];
	    $type = $_POST['type'];
		$postDate = array(
				'qty' => '0',
				);
		$postStockDate = array(
				'booked_qty' => '0',
				'received_qty' => '0',
				);
		$this->PRCIRModel->UpdateTranRcirDetails($postDate,$id);
		if($type =='DCOperation')
		{
		  $rec = $this->PRCIRModel->UpdateTranRcirStockDC($id);  
		}else
		{
		$rec = $this->PRCIRModel->UpdateTranRcirStock($id);
		}
		return true;
		
	}
	public function deleteLabourDetails()
	{
		$postDate = array(
				'isdeleted' => '1',
				);
		$data = $this->LabourPoModel->deleteLabourDetails($postDate);
	}

	


}

?>