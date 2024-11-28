<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(0);
class ToolsController extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Tools/ToolsModel');
		$this->load->model('getQuery/getQueryModel');
	}


	public function viewTools()
	{
		$data['getTools'] = $this->getQueryModel->getTools();
		$this->load->view('Tools/viewTools',$data);
	}
	public function addTools()
	{
		$id = base64_decode($_GET['ID']);
		$data['getTool'] = $this->getQueryModel->getToolById($id);
		$data['getBranch'] 	= $this->getQueryModel->getBranch();
		$this->load->view('Tools/addTools',$data);
	}
	public function createTool()
	{
	    $this->form_validation->set_rules('Tool_Name', 'name', 'trim|required');
		$this->form_validation->set_rules('ideal_qty', 'ideal qty', 'trim|required');
		//$this->form_validation->set_rules('grinded_on', 'grind', 'trim|required');
		$this->form_validation->set_rules('owner_branch_id', 'owner branch', 'trim|required');
		$this->form_validation->set_rules('location_branch_id', 'location branch', 'trim|required');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');

		if ($this->form_validation->run() == TRUE) {
			 $grinded_on=implode(",",$this->input->post('grinded_on'));
			$postDate = array(
				'company_id' => $_SESSION['id'],
				'name' => $this->input->post('Tool_Name'),
				'ideal_qty' => $this->input->post('ideal_qty'),
				'grinded_on' => $grinded_on,
				'owner_branch_id' => $this->input->post('owner_branch_id'),
				'location_branch_id' => $this->input->post('location_branch_id'),
				'remarks' => $this->input->post('remark'),
				'ob' => $this->input->post('ob'),
				'created_by ' => $_SESSION['id'],
				);
			$res=$this->ToolsModel->addTool($postDate);
			redirect('/tools');

		}else
		 {
			$data['getBranch'] 	= $this->getQueryModel->getBranch();
			$this->load->view('Tools/addTools',$data);
		}
		
	}
	public function updateTool()
	{
	    $this->form_validation->set_rules('Tool_Name', 'name', 'trim|required');
		$this->form_validation->set_rules('ideal_qty', 'ideal qty', 'trim|required');
		//$this->form_validation->set_rules('grinded_on', 'grind', 'trim|required');
		$this->form_validation->set_rules('owner_branch_id', 'owner branch', 'trim|required');
		$this->form_validation->set_rules('location_branch_id', 'location branch', 'trim|required');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');

		if ($this->form_validation->run() == TRUE) {
			 $grinded_on=implode(",",$this->input->post('grinded_on'));
			$postDate = array(
				'company_id' => $_SESSION['id'],
				'name' => $this->input->post('Tool_Name'),
				'ideal_qty' => $this->input->post('ideal_qty'),
				'grinded_on' => $grinded_on,
				'owner_branch_id' => $this->input->post('owner_branch_id'),
				'location_branch_id' => $this->input->post('location_branch_id'),
				'remarks' => $this->input->post('remark'),
				'ob' => $this->input->post('ob'),
				'updated_by ' => $_SESSION['id'],
				'updated_on ' => date("Y-m-d"),
				);
			$editId=$this->input->post('editId');
			$res=$this->ToolsModel->updateTool($postDate,$editId);
			redirect('/tools');

		}else
		 {
			$data['getBranch'] 	= $this->getQueryModel->getBranch();
			$this->load->view('Tools/addTools',$data);
		}
		
	}
}