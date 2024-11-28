<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ProductFamilyController extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('getQuery/getQueryModel');
	}


	public function view()
	{
		$data['getProdfamily'] 		= $this->getQueryModel->getProductfamily();
		$this->load->view('ProductFamily/viewProductfamily',$data);
	}

    public function uploadProductFamily()
	{
	    error_reporting(0);
		  if (!empty($_FILES['prodfamily_file']['name'])) {
		      
    		 $this->session->unset_userdata('createS');
    	     $this->session->unset_userdata('insuffstock');
    	     $this->session->unset_userdata('errorMsg');
		  
			 $ext = strtolower(end(explode('.',$_FILES['prodfamily_file']['name'])));
			 $tmpName = $_FILES['prodfamily_file']['tmp_name'];
			 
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
        					 $pf_name	= trim($data[0]);
        					 
        			         if($pf_name =="")
        			    	 {
        			    	    $errorMsg.="<br>".$row.". Name Should be there. "; 
        			    	 }
	                             
        					  $dbexist	= $this->getQueryModel->getProductFamilybyName($pf_name);
        					  if($dbexist){
        					        $errorMsg.="<br>".$row." Name already exist -> $pf_name"; 
        					  }else{
        					      $excelData[] = array('name'=> strtoupper($pf_name),'company_id'=>$_SESSION['company_id'],'created_on'=>date('Y-m-d H:i:s'),'created_by'=>$_SESSION['id']);
        					  }
                            
                        $row++;
        				}
                        
        				if($errorMsg!='' || $errorMsg)
        				{
        					$this->session->set_flashdata('errorMsg',$errorMsg);
        			    	 redirect('/uploadProductFamily');
        				}else{
        				    foreach($excelData as $value){
        				        	$result16 = $this->db->insert('mast_productfamily',$value);
        				        	if($result16){
        				        	    $insertCnt++;
        				        	}
             		              
        				    }
        				    $this->session->set_flashdata('createS',$insertCnt." Records Have Added Succeessfully.");
        			    	 redirect('/uploadProductFamily');
        				}
        				
        
              
        				 
           } //end of fopen      

         }
	   }
	   $this->load->view('ProductFamily/uploadProductFamily');
	}
  function addUpdateProductFamily(){
      $data['getProductfamily']='';
      if(isset($_GET['ID'])){
      	$id = base64_decode($_GET['ID']);
      	$data['getProductfamily'] = $this->getQueryModel->getProductfamilybyId($id);
      }
       $this->load->view('ProductFamily/addUpdateProductFamily',$data);
  }
  
   	public function createProductfamily()
	{
	   
	    $this->session->unset_userdata('createU');
	
		$this->form_validation->set_rules('name', 'name', 'trim|required|is_unique[mast_productfamily.name]');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');

		if ($this->form_validation->run() == TRUE) {
			$pfname = $this->input->post('name');
		    $postData = array(
		       'name'=> strtoupper($pfname),
		       'company_id'=>$_SESSION['company_id'],
		       'created_on'=>date('Y-m-d H:i:s'),
		       'created_by'=>$_SESSION['id']
		       );
		       if($pfname){
			       
	                $insertres = $this->db->insert('mast_productfamily', $postData);
	                if($insertres){
	                   	$this->session->set_flashdata('createS', 'You have inserted product family name successfully.'); 
	                }else{
	                   $this->session->set_flashdata('createE', 'Something wrong happened while inserting record.');
	                }
		       }
		    	redirect('/addUpdateProductFamily');
		}else
		 {
		      $this->session->set_flashdata('createE', 'Please Enter Unique Product Family Name / Name Already Exist.');
		     $this->load->view('ProductFamily/addUpdateProductFamily');
		}	
	}
  	public function updateProductfamily()
	{
	   
	    $this->session->unset_userdata('createS');
	    $this->session->unset_userdata('createE');
		$this->form_validation->set_rules('name', 'name', 'trim|required|is_unique[mast_productfamily.name]');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');
	         $editId = $this->input->post('editId');
		if ($this->form_validation->run() == TRUE) {
			$pfname = $this->input->post('name');
		
		    $postData = array(
		       'name'=> strtoupper($pfname),
		       'company_id'=>$_SESSION['company_id'],
		       'updated_on'=>date('Y-m-d H:i:s'),
		       'updated_by'=>$_SESSION['id']
		       );
		       if($pfname && $editId){
			        $this->db->where(array('id' => $editId)); 
	                $updateres = $this->db->update('mast_productfamily', $postData);
	                if($updateres){
	                   	$this->session->set_flashdata('createS', 'You have updated product family name successfully.'); 
	                }else{
	                   $this->session->set_flashdata('createE', 'Something wrong happened while updating record.');
	            
	                }
		       }
		       redirect('/addUpdateProductFamily?ID='.base64_encode($editId));
		}else{
		       $this->session->set_flashdata('createE', 'Please Enter Unique Product Family Name / Name Already Exist.');
		       redirect('/addUpdateProductFamily?ID='.base64_encode($editId));
		}		
		
	}
}

?>