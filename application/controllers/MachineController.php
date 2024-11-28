<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(0);
class MachineController extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Machines/MachineModel');
		$this->load->model('getQuery/getQueryModel');
	}


	public function viewMachine()
	{
	    $data['companyDetails']= $this->getQueryModel->companyDetails();
		$data['getMachinesData'] = $this->getQueryModel->getMachinesData();
		$this->load->view('Machines/viewMachine',$data);
	}
	public function addMachine()
	{
		$id = base64_decode($_GET['ID']);
		$data['getMachineById']  = $this->getQueryModel->getMachineById($id);
		$data['getBranch'] 		= $this->getQueryModel->getBranch();
		$this->load->view('Machines/addMachine',$data);
	}
	
	public function createMachine()
	{
		//echo "<pre>";print_r($_POST);die;
	    $this->form_validation->set_rules('machine_name', 'machine name', 'trim|required');
		$this->form_validation->set_rules('type', 'type', 'trim|required');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');

		if ($this->form_validation->run() == TRUE) {

			$postDate = array(
				'name' 		=> $this->input->post('machine_name'),
				'branch_id' 	=> $this->input->post('branch_id'),
				'type'				=> $this->input->post('type'),
				'created_by ' 		=> $_SESSION['id'],
				'created_on ' 		=> date("Y-m-d"),
				);
			$this->MachineModel->AddMachine($postDate);

			
			redirect('/viewMachine');

		}else
		 {
			$this->addMachine();
		}
		
	}
	public function updateMachine()
	{
		$editId			=$this->input->post('editId');
		$this->form_validation->set_rules('machine_name', 'machine name', 'trim|required');
		$this->form_validation->set_rules('type', 'type', 'trim|required');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');

		if ($this->form_validation->run() == TRUE) {

			$postDate = array(
				'name' 		=> $this->input->post('machine_name'),
				'branch_id' 	=> $this->input->post('branch_id'),
				'type'				=> $this->input->post('type'),
				'updated_by ' 		=> $_SESSION['id'],
				'updated_on ' 		=> date("Y-m-d"),
				);
			$this->MachineModel->updateMachine($postDate,$editId);

			
			redirect('/viewMachine');

		}else
		 {
			$this->addMachine();
		}
		
	}


//added on 3 july 2024
 function uploadMachineExcel(){
       error_reporting(0);
     	$data['getBranch'] 		= $this->getQueryModel->getBranch();
		  if (!empty($_FILES['machine_file']['name']) && !empty($_REQUEST['branch_id'])) {
		      
    		 $this->session->unset_userdata('createS');
    	     $this->session->unset_userdata('errorMsg');
		  
		  
			 $ext = strtolower(end(explode('.',$_FILES['machine_file']['name'])));
			 $tmpName = $_FILES['machine_file']['tmp_name'];
			 $branch_id=$_REQUEST['branch_id'];
			 
             $errorMsg='';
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
        				 	 
        					 $machine_name	= trim($data[0]);
        					 //$type=trim($data[1]);
        				
        					 
        			         if($machine_name =="")
        			    	 {
        			    	    $errorMsg.="<br>".$row." . Name Should be there. "; 
        			    	 }
        			    	
        					  $dbexist	= $this->getQueryModel->getMachinebyBranchNameType($machine_name,$branch_id);
        					  if($dbexist){
        					        $errorMsg.="<br>".$row." . Record already exist -> $machine_name"; 
        					  }else{
        					    //SELECT `id`, `name`, `branch_id`, `type`, `isdeleted`, `created_by`, `created_on`, `updated_by`, `updated_on` FROM `mast_machines` WHERE 1
        					      $excelData[] = array('name'=> strtoupper($machine_name),'branch_id'=>$branch_id,'created_on'=>date('Y-m-d H:i:s'),'created_by'=>$_SESSION['id']);
        					  }
                            
                        $row++;
        				}
                        
        				if($errorMsg!='' || $errorMsg)
        				{
        					$this->session->set_flashdata('errorMsg',$errorMsg);
        			    	 redirect('/uploadMachineExcel');
        				}else{
        				    foreach($excelData as $value){
        				        	$result16 = $this->db->insert('mast_machines',$value);
        				        	if($result16){
        				        	    $insertCnt++;
        				        	}
             		              
        				    }
        				    $this->session->set_flashdata('createS',$insertCnt." Records Have Added Succeessfully.");
        			    	 redirect('/uploadMachineExcel');
        				}
        				 
           } //end of fopen      

         }
	   }
	   $this->load->view('Machines/uploadMachineExcel',$data);
  }

	
}

?>