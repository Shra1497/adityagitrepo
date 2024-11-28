<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(0);
class ManagementController extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Management/ManagementModel');
	}


	public function MangDashboard()
	{
		$this->load->view('Management/dashboard');
	}
	public function users()
	{
		$data['getUsers'] = $this->ManagementModel->getUsers();
		$this->load->view('Management/users',$data);
	}
	public function addUser()
	{
		$id = base64_decode($_GET['ID']);
		$data['getuser'] 	= $this->ManagementModel->getuserById($id);
		$data['getRole'] 	= $this->ManagementModel->getRole();
		$data['getBranch'] 	= $this->ManagementModel->getBranch();
		$this->load->view('Management/addUser',$data);
	}
	public function createUser()
	{
	   
	    $this->session->unset_userdata('createU');
	    $this->form_validation->set_rules('txtFirstname', 'first name', 'trim|required');
		$this->form_validation->set_rules('txtLastName', 'last name', 'trim|required');
		$this->form_validation->set_rules('txtAddress', 'address', 'trim|required');
		$this->form_validation->set_rules('txtContactNumber', 'contact number', 'trim|required|min_length[10]');
		//$this->form_validation->set_rules('branch_id', 'branch', 'trim|required');
		$this->form_validation->set_rules('txtEmailID', 'email id', 'trim|required');
		//$this->form_validation->set_rules('ddlRole', 'role', 'trim|required');
		$this->form_validation->set_rules('txtUserID', 'username', 'trim|required|is_unique[mast_users.username]');
		$this->form_validation->set_rules('txtPassword', 'password', 'trim|required');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');

		if ($this->form_validation->run() == TRUE) {
			$fullname = $this->input->post('txtFirstname').' '.$this->input->post('txtMiddleName').' '.$this->input->post('txtLastName');
			
			$branchName=$this->input->post('branch_id');
			
			$postDate = array(
				'company_id' => $_SESSION['id'],
				'fullname' => $fullname,
				'fname' => $this->input->post('txtFirstname'),
				'mname' => $this->input->post('txtMiddleName'),
				'lanme' => $this->input->post('txtLastName'),
				'address' => $this->input->post('txtAddress'),
				'contact_no' => $this->input->post('txtContactNumber'),
				'email_id ' => $this->input->post('txtEmailID'),
				'username ' => $this->input->post('txtUserID'),
				'psw ' => $this->input->post('txtPassword'),
				'created_by ' => $_SESSION['id'],
				'add_date ' => date("Y-m-d"),
				//'update_date ' => date("Y-m-d"),
				);
			$user_id=$this->ManagementModel->AddUser($postDate);
			foreach($branchName as $bn)
			{
			   $roleBranch= explode(" / ",$bn);
			   $roleIds = $roleBranch[0];
			   $branchIds = $roleBranch[1];
			   
			   $roleD=$this->ManagementModel->getRolebyIdBYName($roleIds);
			   $branchD=$this->ManagementModel->getBranchbyIdBYName($branchIds);
			   
			   $RBpostDate = array(
				'user_id' => $user_id,
				'branch_id' => $branchD['id'],
				'role_id' => $roleD['id'],
				);
				
			   $this->ManagementModel->AddUserRole($RBpostDate);
			   
			}
			
			$this->session->set_flashdata('createU', 'You have added user successfully.');
			redirect('/addUser');

		}else
		 {
			$data['getRole'] = $this->ManagementModel->getRole();
			$data['getBranch'] 	= $this->ManagementModel->getBranch();
			$this->load->view('Management/addUser',$data);
		}
		
	}

	public function updateUser()
	{
	    //print_r($_POST);die;
	    $this->session->unset_userdata('createU');
	    $this->form_validation->set_rules('txtFirstname', 'first name', 'trim|required');
		$this->form_validation->set_rules('txtLastName', 'last name', 'trim|required');
		$this->form_validation->set_rules('txtAddress', 'address', 'trim|required');
		$this->form_validation->set_rules('txtContactNumber', 'contact number', 'trim|required|min_length[10]');
		//$this->form_validation->set_rules('branch_id', 'branch', 'trim|required');
		$this->form_validation->set_rules('txtEmailID', 'email id', 'trim|required');
		//$this->form_validation->set_rules('ddlRole', 'role', 'trim|required');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');

		if ($this->form_validation->run() == TRUE) {
			$fullname=$this->input->post('txtFirstname').' '.$this->input->post('txtMiddleName').' '.$this->input->post('txtLastName');
			
			$postDate = array(
				'fullname' => $fullname,
				'fname' => $this->input->post('txtFirstname'),
				'mname' => $this->input->post('txtMiddleName'),
				'lanme' => $this->input->post('txtLastName'),
				'address' => $this->input->post('txtAddress'),
				'contact_no' => $this->input->post('txtContactNumber'),
				'email_id ' => $this->input->post('txtEmailID'),
				'username ' => $this->input->post('txtUserID'),
				'psw ' => $this->input->post('txtPassword'),
				'updated_by ' => $_SESSION['id'],
				'update_date ' => date("Y-m-d"),
				);
			$editId=$this->input->post('editId');
			$res=$this->ManagementModel->updateUser($postDate,$editId);
			
			$branchName=$this->input->post('branch_id');
			foreach($branchName as $bn)
			{
			   $roleBranch= explode(" / ",$bn);
			   $roleIds = $roleBranch[0];
			   $branchIds = $roleBranch[1];
			   
			   $roleD=$this->ManagementModel->getRolebyIdBYName($roleIds);
			   $branchD=$this->ManagementModel->getBranchbyIdBYName($branchIds);
			   
			   $RBpostDate = array(
				'user_id' => $editId,
				'branch_id' => $branchD['id'],
				'role_id' => $roleD['id'],
				);
			   $resCount = $this->ManagementModel->getcountUserRoleBranch($editId,$roleD['id'],$branchD['id']);
			   if($resCount==0)
			   {
			   $this->ManagementModel->AddUserRole($RBpostDate);
			   }else 
			   {
			    /* $RBUpostDate = array(
				'isdeleted' => 1,
				);
			     $this->ManagementModel->updateUserRole($RBUpostDate,$editId,$roleD['id'],$branchD['id']); */ 
			   }
			}
			
			
			redirect('/users');

		}else
		 {
			$data['getRole'] = $this->ManagementModel->getRole();
			$data['getBranch'] 	= $this->ManagementModel->getBranch();
			$this->load->view('Management/addUser',$data);
		}
		
	}

	public function deleteRecord()
	{
		$postDate = array(
				'isdeleted' => '1',
				);
		$data = $this->ManagementModel->deleteRecord($postDate);
	}

	public function getRoleBranchList()
	{
		$userId    =$this->input->post('userId');
		if($userId=='')
		{
			$getRole 	= $this->ManagementModel->getRole();
		    $getBranch 	= $this->ManagementModel->getBranch();
		}else
		{
			$getRole 	= $this->ManagementModel->getRole();
		    $getBranch 	= $this->ManagementModel->getBranch();
		}
	    
		$total=sizeof($getBranch);
		if($total!=0){
		foreach($getBranch as $branch){ 
		foreach($getRole as $role){
		    
		$count = $this->ManagementModel->getcountUserRoleBranch($userId,$role['id'],$branch['id']);  
        $details = $role['name'].' / '.$branch['name'];
        if($count == 0)
        {
        echo '<option value="'.$details.'">'.$details.'</option>';

		} }}} else{ 
		echo '<option>No Branch / Role available.</option>';
			}
		
		 
	}
	
	public function getRoleBranchRList()
	{
		$userId    =$this->input->post('userId');
		$getUserRole = $this->ManagementModel->getUserRole($userId);
		$total=sizeof($getUserRole);
		if($total!=0){
		foreach($getUserRole as $ur)
        {
           $BD = $this->ManagementModel->getBranchbyId($ur['branch_id']);
           $RD = $this->ManagementModel->getRoleById($ur['role_id']);
           $details  = $RD['name'].' / '.$BD['name'];
		echo '<option value="'.$details.'" selected>'.$details.'</option>';

			} } 
		 
	}
	
	
	

}
