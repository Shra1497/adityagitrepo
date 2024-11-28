<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(0);
class RMRCIRController extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('RMRCIR/RMRCIRModel');
		$this->load->model('getQuery/GetQueryModel');
	}


	public function RMRCIR()
	{
		$data['getRMRCIR'] = $this->GetQueryModel->getRMRCIR();
		$this->load->view('RMRCIR/view',$data);
	}
	public function addRMRCIR()
	{
	    
		$id = base64_decode($_GET['ID']);
		$data['Supplier']   = $this->GetQueryModel->getSupplier(1);
		$data['getRMRCIRMast']   = $this->GetQueryModel->getRMRCIRMastByID($id);
		$data['getRMRCIRDetails']   = $this->GetQueryModel->getRMRCIRDetailsByID($id);
		
		$this->load->view('RMRCIR/add',$data);
	}
	
	public function createRMRCIR()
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
				'challan_date' 		=> $this->input->post('supplier_challan_date'),
				'challan_no' 	    => $this->input->post('supplier_challan_no'),
				'created_by ' 		=> $_SESSION['id'],
				'created_on ' 		=> date("Y-m-d"),
				);
			    $mast_rmrcir_id  =  $this->RMRCIRModel->AddRMTranRcirMast($postDate);
			
			
    			foreach ($_POST['checkboxVal'] as $key => $value) 
    			{
    			   // print_r($value);die;
    			    $keys       =  array_search($value,$_POST['rm_id'],true);
    			    $tran_rmpo_det_id	= $_POST['tran_rmpo_det_id'][$keys];
    			    $rm_id          	= $_POST['rm_id'][$keys];
    			    $ordered_qty        = $_POST['ordered_qty'][$keys];
                    $rec_qty        	= $_POST['rec_qty'][$keys];
                    $bal_qty        	= $_POST['bal_qty'][$keys];
                    $rcir_qty           = $_POST['rcir_qty'][$keys];
                    $open_status        = $_POST['open'][$keys];
                    $postDetails = array(
        				'mast_rmrcir_id' 	    => $mast_rmrcir_id,
        				'tran_rmpo_det_id' 	    => $tran_rmpo_det_id,
        				'rm_id' 			    => $rm_id,
        				'year' 				    => $_SESSION['current_year'],
        				'qty' 				    => $rcir_qty,
        				'open_status'           =>  $open_status,
        				'created_by ' 		    => $_SESSION['id'],
        				'created_on ' 		    => date("Y-m-d"),
        				);
         //   print_r($postDetails);die;
			$det_rmrcir_id = $this->RMRCIRModel->AddRMTranRcirDetails($postDetails);
			


                    $postDate = array(
        				'open_status' 	    => ($open_status)?'1':'0',
        				);

			$det_rmrcir_id = $this->RMRCIRModel->updatetranPODetails($postDate,$tran_rmpo_det_id);


			$postStockDetails = array(
        				'mast_rmrcir_id' 	    => $mast_rmrcir_id,
        				'det_rmrcir_id' 	    => $det_rmrcir_id,
        				'tran_rmpo_det_id' 	    => $tran_rmpo_det_id,
        		    	'rm_id' 			    => $rm_id,
        				'branch_id'			    => $_SESSION['branch_id'],
        				'year' 				    => $_SESSION['current_year'],
        				'doc_year' 				=> $_SESSION['current_year'],
        				'received_qty' 			=> $rcir_qty,
        				'received_doc_type' 	=> 'rm_rcir',
        				'received_doc_id' 	    => $det_rmrcir_id,
        				'created_by ' 		    => $_SESSION['id'],
        				'created_on ' 		    => date("Y-m-d"),
        				);
        				
        		$this->RMRCIRModel->AddRMTranRcirStock($postStockDetails);
			    
			    
                $query = $this->db->query("SELECT prod_plan_id,plan_req_qty from tran_requisition WHERE tran_po_id='$tran_rmpo_det_id'");
                $data = $query->result_array();
                   $rcir_qty= $_POST['rcir_qty'][$keys];
                 
                    foreach($data as $rows)
                    {
                        $bookedQty = ($rows['plan_req_qty'] > $rcir_qty) ? $rcir_qty : $rows['plan_req_qty'];
                        $rcir_qty = $rcir_qty-$bookedQty;
        			    $postStockDetails = array(
                				'mast_rmrcir_id' 	    => $mast_rmrcir_id,
                				'det_rmrcir_id' 	    => $det_rmrcir_id,
                				'tran_rmpo_det_id' 	    => $tran_rmpo_det_id,
        		            	'branch_id'			=> $_SESSION['branch_id'],
        			 				'rm_id' 			    => $rm_id,
                				'year' 				    => $_SESSION['current_year'],
                				'doc_year' 				=> $_SESSION['current_year'],
                				'booked_qty' 			=> $bookedQty,
                				'booked_doc_type' 	    => 'prod_plan',
                				'booked_doc_id' 	    => $rows['prod_plan_id'],
                				'created_by ' 		    => $_SESSION['id'],
                				'created_on ' 		    => date("Y-m-d"),
                				);
                				
                		$this->RMRCIRModel->AddRMTranRcirStock($postStockDetails);	
                		
                		if($rcir_qty <=0 )
                		{
                		    break;
                		}
                    }
    			}
		    
			
			redirect(base_url('RMRCIR'));	

		}else
		 {
		    $this->session->set_flashdata('oamsg', 'RM RCIR Details should be mandatory!');
			$this->addRMRCIR();
		}
		    
		}else
		 {
			$this->addRMRCIR();
		}
		
	}
	
	public function updateRMRCIR()
	{
		//echo "<pre>";print_r($_POST);die;
		$this->session->unset_userdata('oamsg');
	    $this->form_validation->set_rules('supplier_challan_no', 'challan no', 'trim|required');
		$this->form_validation->set_rules('supplier_challan_date', 'challan date', 'trim|required');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');

		if ($this->form_validation->run() == TRUE) {
		    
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
				$mast_rmrcir_id = $_POST['editMast_id'];
			    $this->RMRCIRModel->updateRMTranRcirMast($postDate,$mast_rmrcir_id);
			    
            if(!empty($_POST['checkboxVal']))
		    {
			
			
			
    			foreach ($_POST['checkboxVal'] as $key => $value) 
    			{
    			     $keys       =  array_search($value,$_POST['rm_id'],true);
    			    $tran_rmpo_det_id	= $_POST['tran_rmpo_det_id'][$keys];
    			    $rm_id	= $_POST['rm_id'][$keys];
    			    $ordered_qty= $_POST['ordered_qty'][$keys];
                    $rec_qty	= $_POST['rec_qty'][$keys];
                    $bal_qty	= $_POST['bal_qty'][$keys];
                    $rcir_qty= $_POST['rcir_qty'][$keys];
                       $open_status        = $_POST['open'][$keys];
                  
                    
                    $postDetails = array(
        				'mast_rmrcir_id' 	    => $mast_rmrcir_id,
        				'tran_rmpo_det_id' 	=> $tran_rmpo_det_id,
        				'rm_id' 			    => $rm_id,
        				'year' 				    => $_SESSION['current_year'],
        				'qty' 				    => $rcir_qty,
        				'open_status'           => $open_status,
        				'created_by ' 		    => $_SESSION['id'],
        				'created_on ' 		    => date("Y-m-d"),
        				);

				$det_rmrcir_id=$this->RMRCIRModel->AddRMTranRcirDetails($postDetails);
				
			        $postDate = array(
        				'open_status' 	    => ($open_status=='1')?'1':'0',
        				);
//print_r($postDate);
			$det_rmrcir_id = $this->RMRCIRModel->updatetranPODetails($postDate,$tran_rmpo_det_id);

					
				 
			$postStockDetails = array(
        				'mast_rmrcir_id' 	    => $mast_rmrcir_id,
        				'det_rmrcir_id' 	    => $det_rmrcir_id,
        				'tran_rmpo_det_id' 	    => $tran_rmpo_det_id,
        		    	'rm_id' 			    => $rm_id,
        				'branch_id'			=> $_SESSION['branch_id'],
        				'year' 				    => $_SESSION['current_year'],
        				'doc_year' 				=> $_SESSION['current_year'],
        				'received_qty' 			=> $rcir_qty,
        				'received_doc_type' 	=> 'rm_rcir',
        				'received_doc_id' 	    => $det_rmrcir_id,
        				'created_by ' 		    => $_SESSION['id'],
        				'created_on ' 		    => date("Y-m-d"),
        				);
        				
        		$this->RMRCIRModel->AddRMTranRcirStock($postStockDetails);
			    
			    
                $query = $this->db->query("SELECT prod_plan_id,plan_req_qty from tran_requisition WHERE tran_po_id='$tran_rmpo_det_id'");
                $data = $query->result_array();
                   $rcir_qty= $_POST['rcir_qty'][$keys];
                 
                    foreach($data as $rows)
                    {
                        $bookedQty = ($rows['plan_req_qty'] > $rcir_qty) ? $rcir_qty : $rows['plan_req_qty'];
                        $rcir_qty = $rcir_qty-$bookedQty;
                        if($bookedQty > 0)
                        {
            			    $postStockDetails = array(
                    				'mast_rmrcir_id' 	    => $mast_rmrcir_id,
                    				'det_rmrcir_id' 	    => $det_rmrcir_id,
                    				'tran_rmpo_det_id' 	    => $tran_rmpo_det_id,
            		            	'branch_id'			=> $_SESSION['branch_id'],
            						'rm_id' 			    => $rm_id,
                    				'year' 				    => $_SESSION['current_year'],
                    				'doc_year' 				=> $_SESSION['current_year'],
                    				'booked_qty' 			=> $bookedQty,
                    				'booked_doc_type' 	    => 'prod_plan',
                    				'booked_doc_id' 	    => $rows['prod_plan_id'],
                    				'created_by ' 		    => $_SESSION['id'],
                    				'created_on ' 		    => date("Y-m-d"),
                    				);
                    				
                    		$this->RMRCIRModel->AddRMTranRcirStock($postStockDetails);
                        }
                		
                		if($rcir_qty <=0 )
                		{
                		    break;
                		}
                    }
				
				
    			}
    		}
    		
    		$edit_id	= $_POST['edit_id'];
    		foreach($edit_id as $key =>$rows)
    		{
    		    $det_rmrcir_id = $rows;
    		    $postUDetails = array(
        				'qty' 				    => $_POST['edit_Quantity'][$key],
        				'updated_by ' 		    => $_SESSION['id'],
        				'updated_on ' 		    => date("Y-m-d"),
        				);

				$this->RMRCIRModel->UpdateRMTranRcirDetails($postUDetails,$det_rmrcir_id);
				
				$det_rmrcir_id = $rows;
    		    $postUDetails = array(
        				'received_qty' 				    => $_POST['edit_Quantity'][$key],
        				'updated_by ' 		    => $_SESSION['id'],
        				'updated_on ' 		    => date("Y-m-d"),
        				);

				$this->RMRCIRModel->UpdateRMTranRcirStockReceivedQty($postUDetails,$det_rmrcir_id);
    		
    	
    			$det_rmrcir_id = $rows;
    		    $postUDetails = array(
        				'booked_qty' 		    => $_POST['edit_Quantity'][$key],
        				'updated_by ' 		    => $_SESSION['id'],
        				'updated_on ' 		    => date("Y-m-d"),
        				);

				$this->RMRCIRModel->UpdateRMTranRcirStockBookedQty($postUDetails,$det_rmrcir_id);
    	
    	
    		}
    		
		redirect(base_url('RMRCIR'));
		    
		}else
		 {
			$this->addRMRCIR();
		}
		
	}

	public function getRMRCIRQty()
	{
	    if(!empty($_POST))
	    {
	    $supId 	=$this->input->post('supId');
	    $MastId 	=$this->input->post('MastId');
	    $getQty  = $this->GetQueryModel->getRMRCIRQty($supId);
	    
	    //print_r($getQty);die;
	    
	   echo '<h3>RM RCIR Details Add</h3> (Add New Items)';
    
        	echo '<table id="example" class="display dt-responsive overflow-auto" style="width:100%;border: 1px solid #ebebeb;">
        <thead>
        <tr>
        <th width="5%"></th>
        <th width="5%">RM ID</th>
        <th width="17%">RM Name</th>
        <th width="10%">Order Qty</th>
        <th width="10%">Tot Rec. Till Date</th>
        <th width="10%">Tot Rej. Till Date</th>
        <th width="10%">Rec. Qty</th>
        <th width="7%">Open</th>
        </tr>
        </thead><tbody>';
         $total = sizeof($getQty);     
         if($total !=0){
		foreach($getQty as $row)
			{ 
			 $RMD  = $this->GetQueryModel->getrmById($row['rm_id']);
			 echo '<input type="hidden" name="tran_rmpo_det_id[]" value="'.$row['id'].'">';
			 echo '<input type="hidden" name="mast_po_id[]" value="'.$row['mast_po_id'].'">';
			 echo '<input type="hidden" name="ordered_qty[]" value="'.$row['ordered_qty'].'">';
			 echo '<input type="hidden" name="rec_qty[]" value="'.$row['rec_qty'].'">';
			 echo '<input type="hidden" name="bal_qty[]" value="'.$row['rej_qty'].'">';
			 echo '<input type="hidden" name="rm_id[]" value="'.$row['rm_id'].'">';
			echo '<tr>
           <td > 
            <input name="checkboxVal[]" type="checkbox" value="'.$row['rm_id'].'">
            </td>
            <td > '.$RMD['rm_id'].' </td>
            <td > '.$RMD['name'].' </td>
            <td > '.$row['ordered_qty'].' </td>
            <td > '.$row['rec_qty'].' </td>
            <td > '.$row['rej_qty'].' </td>
            
            <td > 
            <input id="rcir_qty'.$row['rm_id'].'" name="rcir_qty[]" type="text" class="form-control" placeholder="Quantity" >
            </td>
            <td > 
            <select id="open'.$row['rm_id'].'" name="open[]" class="form-control" ><option value="0">Closed</option><option value="1">Open</option></select>
            </td>
            </tr>';
			
                                    
			 }
         }else
         {
             echo '<tr><td colspan="8" style="color: #ff0000;">Not RM RCIR found.</td></tr>';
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
            echo '<a href="/RMRCIR"><button type="button" id="btnCloseCustomer" class="btn btn-danger" data-bs-dismiss="modal">Close</button></a>
            </div>
			 ';
	    }
	}
	
	public function deleteRMQty()
	{
	    $id = $_POST['id'];
		$postDate = array(
				'qty' => '0',
				'open'=> 'Y',
				);
		$postStockDate = array(
				'booked_qty' => '0',
				'received_qty' => '0',
				);
		$this->RMRCIRModel->UpdateRMTranRcirDetails($postDate,$id);
		$rec = $this->RMRCIRModel->UpdateTranRMRcirStock($id);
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