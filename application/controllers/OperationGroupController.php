<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class OperationGroupController extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('getQuery/getQueryModel');
	}


	public function view()
	{
		$data['getOperationGroup'] 		= $this->getQueryModel->getOperationsGroups();
		$this->load->view('OperationGroup/viewOperationGroup',$data);
	}

    public function uploadOperationGroup()
	{
	    error_reporting(0);
		  if (!empty($_FILES['opgroup_file']['name'])) {
		      
    		 $this->session->unset_userdata('createS');
    	     $this->session->unset_userdata('insuffstock');
    	     $this->session->unset_userdata('errorMsg');
		  
			 $ext = strtolower(end(explode('.',$_FILES['opgroup_file']['name'])));
			 $tmpName = $_FILES['opgroup_file']['tmp_name'];
			 
             $errorMsg='';
             $insuffstock='';
             $excelData=array();
             $insertCnt=0;
			 if($ext === 'csv')
			 {
        		if(($handle = fopen($tmpName, 'r')) !== FALSE) 
    			{
    			    
        				$row = 0;
        				while(($data = fgetcsv($handle, 1000, ',')) !== FALSE)
        				 {
        				     
        				 	if($row==0)
        				 	{
        				 		$row++;
        				 		continue;
        				 	}
        				 	
        				 	 $col_count = count($data);
        					 $opgrp_name	= trim($data[0]);
        					 
        			         if($opgrp_name =="")
        			    	 {
        			    	    $errorMsg.="<br>".$row.". Name Should be there. "; 
        			    	 }
	                             
        					  $dbexist	= $this->getQueryModel->getOperationGroupbyName($opgrp_name);
        					  if($dbexist){
        					        $errorMsg.="<br>".$row." Name already exist -> $opgrp_name"; 
        					  }else{
        					      $excelData[] = array('name'=> strtoupper($opgrp_name),'created_on'=>date('Y-m-d H:i:s'),'created_by'=>$_SESSION['id']);
        					  }
                            
                        $row++;
        				}
                        
        				if($errorMsg!='' || $errorMsg)
        				{
        					$this->session->set_flashdata('errorMsg',$errorMsg);
        			    	 redirect('/uploadOperationGroup');
        				}else{
        				    foreach($excelData as $value){
        				        	$result16 = $this->db->insert('mast_op_group',$value);
        				        	if($result16){
        				        	    $insertCnt++;
        				        	}
             		              
        				    }
        				    $this->session->set_flashdata('createS',$insertCnt." Records Have Added Succeessfully.");
        			    	 redirect('/uploadOperationGroup');
        				}
        				 
           } //end of fopen      

         }
	   }
	   $this->load->view('OperationGroup/uploadOperationGroup');
	}
  function addOperationGroup(){
      $data['getOperationGroup']='';
      if(isset($_GET['ID'])){
      	$id = base64_decode($_GET['ID']);
      	$data['getOperationGroup'] = $this->getQueryModel->getOperationGroupbyId($id);
      }
       $this->load->view('OperationGroup/addOperationGroup',$data);
  }
  
   	public function createOperationGroup()
	{
	   
	    $this->session->unset_userdata('createU');
	
		$this->form_validation->set_rules('name', 'name', 'trim|required|is_unique[mast_op_group.name]');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');

		if ($this->form_validation->run() == TRUE) {
			$pfname = $this->input->post('name');
		    $postData = array(
		       'name'=> strtoupper($pfname),
		       'created_on'=>date('Y-m-d H:i:s'),
		       'created_by'=>$_SESSION['id']
		       );
		       if($pfname){
			       
	                $insertres = $this->db->insert('mast_op_group', $postData);
	                if($insertres){
	                   	$this->session->set_flashdata('createS', 'You have inserted Operation Group name successfully.'); 
	                }else{
	                   $this->session->set_flashdata('createE', 'Something wrong happened while inserting record.');
	                }
		       }
		    	redirect('/addOperationGroup');
		}else
		 {
		      $this->session->set_flashdata('createE', 'Please Enter Unique Operation Group Name / Name Already Exist.');
		     $this->load->view('OperationGroup/addOperationGroup');
		}	
	}
  	public function updateOperationGroup()
	{
	   
	    $this->session->unset_userdata('createS');
	    $this->session->unset_userdata('createE');
		$this->form_validation->set_rules('name', 'name', 'trim|required|is_unique[mast_op_group.name]');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');
	         $editId = $this->input->post('editId');
		if ($this->form_validation->run() == TRUE) {
			$opgrp_name = $this->input->post('name');
		
		    $postData = array(
		       'name'=> strtoupper($opgrp_name),
		       'updated_on'=>date('Y-m-d H:i:s'),
		       'updated_by'=>$_SESSION['id']
		       );
		       if($opgrp_name && $editId){
			        $this->db->where(array('id' => $editId)); 
	                $updateres = $this->db->update('mast_op_group', $postData);
	                if($updateres){
	                   	$this->session->set_flashdata('createS', 'You have updated Operation Group name successfully.'); 
	                }else{
	                   $this->session->set_flashdata('createE', 'Something wrong happened while updating record.');
	            
	                }
		       }
		       redirect('/addOperationGroup?ID='.base64_encode($editId));
		}else{
		       $this->session->set_flashdata('createE', 'Please Enter Unique Operation Group Name / Name Already Exist.');
		       redirect('/addOperationGroup?ID='.base64_encode($editId));
		}		
		
	}
}

?>