<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(0);
class DCRCIRController extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('DCRCIR/DCRCIRModel');
		$this->load->model('getQuery/GetQueryModel');
	}


	public function view()
	{
		$data['getPartRCIR'] = $this->GetQueryModel->getPartRCIR();
		$this->load->view('DCRCIR/view',$data);
	}
	public function add()
	{
		$id = base64_decode($_GET['ID']);
		$data['Supplier']   = $this->GetQueryModel->getSupplier(2);
		$data['getPRCIRMast']   = $this->GetQueryModel->getPartRCIRMastByID($id);
		$data['getPartRCIRDetails']   = $this->GetQueryModel->getPartRCIRDetailsByID($id);
		$this->load->view('DCRCIR/add',$data);
	}
	
	public function createDCRCIR()
	{
		//echo "<pre>";print_r($_POST);die;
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
				'challan_date' 		        => $this->input->post('supplier_challan_date'),
				'challan_no' 	        => $this->input->post('supplier_challan_no'),
				'created_by ' 		=> $_SESSION['id'],
				'created_on ' 		=> date("Y-m-d"),
				);
			$mast_dc_id  =  $this->DCRCIRModel->AddTranPartsrcirMast($postDate);
			
			
    			foreach ($_POST['checkboxVal'] as $key => $value) 
    			{
    			     $keys                   =  array_search($value,$_POST['part_id'],true);
    			    $parts_po_det_id	    = $_POST['parts_po_det_id'][$keys];
    			    $dc_det_id	            = $_POST['dc_det_id'][$keys];
    			    $part_id	            = $_POST['part_id'][$keys];
    			    $op_id	                = $_POST['op_id'][$keys];
    			    $ordered_qty            = $_POST['ordered_qty'][$keys];
                    $rec_qty	            = $_POST['rec_qty'][$keys];
                    $bal_qty	            = $_POST['bal_qty'][$keys];
                    $qty_in_kgs             = $_POST['qty_in_kgs'][$keys];
                    $inprocess_loss_qty     = $_POST['inproess_loss_qty'][$keys];
                    $rcir_qty               = $_POST['rcir_qty'][$keys];
                    
                    
                    $postDetails = array(
        				'mast_partsrcir_id' 	=> $mast_dc_id,
        				'tran_partspo_det_id' 	=> $parts_po_det_id,
        				'dc_det_id' 	        => $dc_det_id,
        				'part_id' 			    => $part_id,
        				'op_id' 		        => $op_id,
        				'qty' 				    => $rcir_qty,
        				'qty_in_kgs' 		    => $qty_in_kgs,
        				'inprocess_loss_qty' 	=> $inprocess_loss_qty,
        				'year ' 		        => $_SESSION['current_year'],
        				'created_by ' 		    => $_SESSION['id'],
        				'created_on ' 		    => date("Y-m-d"),
        				);

				$det_partsrcir_id = $this->DCRCIRModel->AddTranPartsrcirDetails($postDetails);
				
				
				$postStockDetails = array(
        				'mast_partsrcir_id' 	=> $mast_dc_id,
        				'det_partsrcir_id' 	    => $det_partsrcir_id,
        				'part_id' 			    => $part_id,
        				'op_id' 			    => $op_id,
        				'branch_id'			    => $_SESSION['branch_id'],
        				'year' 				    => $_SESSION['current_year'],
        				'doc_year' 				=> $_SESSION['current_year'],
        				'received_qty' 			=> $rcir_qty,
        				'inprocess_loss_qty' 	=> $inprocess_loss_qty,
        				'received_doc_type' 	=> 'dc_rcir',
        				'received_doc_id' 	    => $det_partsrcir_id,
        				'created_by ' 		    => $_SESSION['id'],
        				'created_on ' 		    => date("Y-m-d"),
        				);
        				
        		$this->DCRCIRModel->AddPTranRcirStock($postStockDetails);
        		
				
    			}
		    
			
			redirect(base_url('viewDCOperation'));	

		}else
		 {
		    $this->session->set_flashdata('oamsg', 'Part RCIR Details should be mandatory!');
			$this->add();
		}
		    
		}else
		 {
			$this->add();
		}
		
	}
	
	public function updateDCRCIR()
	{
	    $this->form_validation->set_rules('date', 'date', 'trim|required');
		$this->form_validation->set_rules('supplier_challan_no', 'challan no', 'trim|required');
		$this->form_validation->set_rules('supplier_challan_date', 'challan date', 'trim|required');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');

		if ($this->form_validation->run() == TRUE) {
		        
		        $mast_dc_id	= $_POST['mast_edit_id'];
		        
		    	$postDate = array(
				'supplier_id' 		=> $this->input->post('supplierId'),
				'branch_id'			=> $_SESSION['branch_id'],
				'date'			    => $this->input->post('date'),
				'challan_date' 		=> $this->input->post('supplier_challan_date'),
				'challan_no' 	    => $this->input->post('supplier_challan_no'),
				'updated_by ' 		=> $_SESSION['id'],
				'updated_on ' 		=> date("Y-m-d"),
				);
			$this->DCRCIRModel->updateTranPartsrcirMast($postDate,$mast_dc_id);
			
			
            if(!empty($_POST['checkboxVal']))
		    {
		
    			foreach ($_POST['checkboxVal'] as $key => $value) 
    			{
    			     $keys                   =  array_search($value,$_POST['part_id'],true);
    			    $parts_po_det_id	    = $_POST['parts_po_det_id'][$keys];
    			    $dc_det_id	            = $_POST['dc_det_id'][$keys];
    			    $part_id	            = $_POST['part_id'][$keys];
    			    $op_id	                = $_POST['op_id'][$keys];
    			    $ordered_qty            = $_POST['ordered_qty'][$keys];
                    $rec_qty	            = $_POST['rec_qty'][$keys];
                    $bal_qty	            = $_POST['bal_qty'][$keys];
                    $qty_in_kgs             = $_POST['qty_in_kgs'][$keys];
                    $inprocess_loss_qty     = $_POST['inproess_loss_qty'][$keys];
                    $rcir_qty               = $_POST['rcir_qty'][$keys];
                    
                    $postDetails = array(
        				'mast_partsrcir_id' 	=> $mast_dc_id,
        				'tran_partspo_det_id' 	=> $parts_po_det_id,
        				'dc_det_id' 	        => $dc_det_id,
        				'part_id' 			    => $part_id,
        				'op_id' 		        => $op_id,
        				'qty' 				    => $rcir_qty,
        				'qty_in_kgs' 		    => $qty_in_kgs,
        				'inprocess_loss_qty' 	=> $inprocess_loss_qty,
        				'year ' 		        => $_SESSION['current_year'],
        				'created_by ' 		    => $_SESSION['id'],
        				'created_on ' 		    => date("Y-m-d"),
        				);

				$det_partsrcir_id = $this->DCRCIRModel->AddTranPartsrcirDetails($postDetails);
				
				
				$postStockDetails = array(
        				'mast_partsrcir_id' 	=> $mast_dc_id,
        				'det_partsrcir_id' 	    => $det_partsrcir_id,
        				'part_id' 			    => $part_id,
        				'op_id' 			    => $op_id,
        				'branch_id'			    => $_SESSION['branch_id'],
        				'year' 				    => $_SESSION['current_year'],
        				'doc_year' 				=> $_SESSION['current_year'],
        				'received_qty' 			=> $rcir_qty,
        				'inprocess_loss_qty' 	=> $inprocess_loss_qty,
        				'received_doc_type' 	=> 'dc_rcir',
        				'received_doc_id' 	    => $det_partsrcir_id,
        				'created_by ' 		    => $_SESSION['id'],
        				'created_on ' 		    => date("Y-m-d"),
        				);
        				
        		$this->DCRCIRModel->AddPTranRcirStock($postStockDetails);
        		
				
    			}
		    
		    
		    
			
		    }
		    
		    $edit_id	= $_POST['edit_id'];
		    
    		foreach($edit_id as $key =>$rows)
    		{
    		   echo $mast_partsrcir_id = $rows;
    		    $postUDetails = array(
        				'qty' 				    => $_POST['edit_Quantity'][$key],
        				'updated_by ' 		    => $_SESSION['id'],
        				'updated_on ' 		    => date("Y-m-d"),
        				);

				$this->DCRCIRModel->UpdateTranRcirDetails($postUDetails,$mast_partsrcir_id);
    		}
    		
			
			redirect(base_url('viewDCOperation'));
		    
		}else
		 {
			$this->add();
		}
		
	}
	

	public function getDCRCIRQty()
	{
	    if(!empty($_POST))
	    {
	    $supId 	=$this->input->post('supId');
	    $MastId 	=$this->input->post('MastId');
	    $getQty  = $this->GetQueryModel->getDCRCIR($supId);
	    
	    //echo "<pre>";print_r($getQty);die;
	    
	   echo '<h3>DC Operation RCIR Details Add</h3> (Add New Items)';
    
        	echo '<table id="example" class="display dt-responsive overflow-auto" style="width:100%;border: 1px solid #ebebeb;">
        <thead>
        <tr>
        <th width="5%"></th>
        <th width="5%">Part ID</th>
        <th width="10%">Part No.</th>
        <th width="20%">Part Name</th>
        <th width="10%">Order Qty</th>
        <th width="10%">Rec. Qty till date</th>
        <th width="10%">Bal. Qty</th>
        <th width="10%">Qty in kgs</th>
        <th width="10%">Rec. Qty</th>
        <th width="10%">Inproess loss qty</th>
        
        </tr>
        </thead><tbody>';
         $total = sizeof($getQty);     
         if($total !=0){
		foreach($getQty as $row)
			{ 
			 $partD  = $this->GetQueryModel->getPartsById($row['part_id']);
			 $RecQtyDetails  = $this->GetQueryModel->getReceivredQtyById($row['id']);
			 
			 $bal_qty = $row['ordered_qty'] - $RecQtyDetails['rec_qty'];
			 
			 echo '<input type="hidden" name="dc_det_id[]" value="'.$row['id'].'">';
			 echo '<input type="hidden" name="parts_po_det_id[]" value="'.$row['parts_po_det_id'].'">';
			 echo '<input type="hidden" name="op_id[]" value="'.$row['op_id'].'">';
			 echo '<input type="hidden" name="ordered_qty[]" value="'.$row['ordered_qty'].'">';
			 echo '<input type="hidden" name="rec_qty[]" value="'.$row['rec_qty'].'">';
			 echo '<input type="hidden" id="bal_qty'.$row['id'].'" value="'.$bal_qty.'">';
			 echo '<input type="hidden" id="part_id'.$row['id'].'" name="part_id[]" value="'.$row['part_id'].'">';
			echo '<tr>
           <td > 
            <input name="checkboxVal[]" type="checkbox" value="'.$row['part_id'].'">
            </td>
            <td > '.$partD['part_id'].' </td>
            <td > '.$partD['partno'].' </td>
            <td > '.$partD['name'].' </td>
            <td > '.$row['ordered_qty'].' </td>
            <td > '.$RecQtyDetails['rec_qty'].' </td>
            <td > '.$bal_qty.' </td>
            
            
            <td > 
            <input id="qty_in_kgs'.$row['id'].'" name="qty_in_kgs[]" onkeypress="return isDecimalNumber(event)"  type="text" class="form-control" placeholder="Qty In kgs"  onInput="getQtyByKG('.$row['id'].')">
            </td>
            <td > 
            <input id="rcir_qty'.$row['id'].'" name="rcir_qty[]" type="text" class="form-control" placeholder="Quantity" onInput="checkQty('.$row['id'].');">
            <div id="editqtyExit'.$row['id'].'" style="display:none;font-size: 13px;color: red;margin-top: 5px;">Invalid Qty</div>
            </td>
            <td > 
            <input id="inproess_loss_qty'.$row['id'].'" name="inproess_loss_qty[]" type="text" class="form-control" placeholder="Loss Qty">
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

	public function deleteLabourDetails()
	{
		$postDate = array(
				'isdeleted' => '1',
				);
		$data = $this->LabourPoModel->deleteLabourDetails($postDate);
	}

	public function getDCListBySuppId()
	{
	    $Supp_Id      =$_POST['Supp_Id'];
		$selectedId   =$_POST['selectedId'];
        $DCList		= $this->GetQueryModel->getDCListBySuppId($Supp_Id);
       
        echo '<option  value="">Choose DC No.</option>';
        foreach($DCList as $pt){ 
        $ids=$pt['id'];
        $dc_no=$pt['dc_no'];
        //$nameNNo=$partno.' - '.$name;
        
        if($selectedId !='')
        {
            $selected = 'selected';
        }else
        {
            $selected = '';
        }
        echo '<option value="'.$ids.'" '.$selected.'>'.$dc_no.'</option>';
        }
	}
	


}

?>