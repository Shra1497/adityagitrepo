<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(0);
class InprocessController extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Supplier/SupplierModel');
		$this->load->model('getQuery/GetQueryModel');
		$this->load->model('TranDPR/TranDPRModel');
	}
	public function index()
	{

		if(!empty($_POST['date']))
		{
			$date = ($_POST['date']);
			$data['date'] = ($_POST['date']);
			$data['getDprData'] 	= $this->GetQueryModel->getDprbyDate($date);
			$this->load->view('TranDPR/inprocess-dpr',$data);

		}else{
			$date = date('Y-m-d');
			 $data['getDprData'] 	= $this->GetQueryModel->getDprbyDate($date);
			 (!empty($data)) ? $this->load->view('TranDPR/inprocess-dpr',$data) : $this->load->view('TranDPR/inprocess-dpr');
		}
	}
	public function getQualityCheck()
	{
		$type 				= $_POST['type'];
		$dpr_qc_id 	= (!empty($_POST['dpr_qc_id'])) ? $_POST['dpr_qc_id'] : "";

		$getRMBymaterialType = $this->GetQueryModel->getRMBymaterialType('P');

      	$str6 .="<option value=''> Select QC</option>";
		foreach ($getRMBymaterialType as $key => $value) 
		{ 
			echo $sele = ($dpr_qc_id == $value['id']) ? "selected" : ""; 

			if($value['qc_type'] == $type)
			{
				$str6 .= "<option ".$sele." value='".$value['id']."'>". $value['name']."</option>";			
			}
        }

		echo $str6;
	}
	public function AddInprocessdpr()
	{	
	error_reporting(0);

		date_default_timezone_set('Asia/Calcutta'); 

		$id = base64_decode($_GET['Id']);
	
		if(!empty($id))
		{
			$data['GetQcDPRById'] = $this->GetQueryModel->GetQcDPRById($id);
		
			

			$GetDPRById = $this->GetQueryModel->GetDPRById($id);
			
		

			$dpr_date 		= $GetDPRById['dpr_date'];
			$operator_id 	= $GetDPRById['operator_id'];
			$operation_id 	= $GetDPRById['operation_id'];
			$part_id 		= $GetDPRById['part_id'];
			$qty 			= $GetDPRById['qty'];
			$scrap_used 	= $GetDPRById['scrap_used'];
			$tool_id 		= $GetDPRById['tool_id'];
			$dpr_id 		= $GetDPRById['id'];

			$partdata = $this->GetQueryModel->getPartBypartid($part_id); 
			$operation = $this->GetQueryModel->getOperation($part_id); 
			$operator = $this->GetQueryModel->GetuserById($part_id); 
			$tool = $this->GetQueryModel->getToolById($tool_id); 

			// $getQualityChecksbyId	= $this->GetQueryModel->getQualityChecksbyId($qc_id);

			$data['dpr_data'] = array(
				'date' 			=> date("d-m-Y", strtotime($GetDPRById['dpr_date'])),
				// 'qc_type' 	=> $getQualityChecksbyId['id'],
				'part_name' 	=> $partdata['name'],
				'dpr_id' 		=> $dpr_id,
				'partno' 		=> $partdata['partno'],
				'part_id' 		=> $partdata['part_id'],
				'operation_id' 	=> $operation['id'],
				'Operator' 		=> $operator['fullname'],
				'operation' 	=> $operation['name'],
				'work_hours' 	=> (!empty($operation['work_hours'])) ? $operation['work_hours'] : "",
				'tool' 			=> $tool['name'],
				'qty' 			=> $qty,
				'rejected_qty' 	=> $GetDPRById['rejected_qty'],
				'qc_remark' 	=> $GetDPRById['qc_remark'],
				'scrap_used' 	=> ($scrap_used =='N') ? "NO":"Yes",
			);


			$data['getRMBymaterialType'] 	= $this->GetQueryModel->getRMBymaterialType('P');
			$this->load->view('TranDPR/add-inprocessdpr',$data);


		}else{
		
			if(!empty($_POST['time']))
			{

				$final_qty 				= $_POST['final_qty'];
				$qc_remark 				= $_POST['qc_remark'];

				foreach($_POST['time'] as $key => $value)
				{

			//Insert Record----------------
					if($_POST['dpr_qc_id'][$key] == "")
					{
							$dpr_qc_id = $_POST['dpr_qc_id'][$key];
							$keyss = $key+1;
							$postDate = array(
								'dpr_id' 				=> $_POST['editId'],
								'qc_id' 				=> $_POST['qc_id'][$key],
								'time' 					=> $_POST['time'][$key],
								'ideal_value' 			=> $_POST['ideaV1'][$key],
								'tolerance' 			=> $_POST['ideaV2'][$key],
								'piece_selection' 		=> $_POST['Piece_selection'.$keyss],
								'reading1' 				=> $_POST['R1'][$key],
								'reading2' 				=> $_POST['R2'][$key],
								'reading3' 				=> $_POST['R3'][$key],
								'reading4' 				=> $_POST['R4'][$key],
								'reading5' 				=> $_POST['R5'][$key],
								'reading' 				=> $_POST['type'][$key],
								'Accepted_type' 		=> $_POST['accepted_type'][$key],
								'rejected_qty' 			=> $_POST['rejected_qty'][$key],
								'created_by' 			=> $_SESSION['id'],
								// 'Remarks' 				=> $_POST['Remarks'][$key],
							);

							$result = $this->db->insert('tran_dpr_quality_checks',$postDate);

							// dpr_stock insert
							$postDate1 = array(
								'mast_dpr_id' 		=> $_POST['editId'],
								'year' 				=> $_SESSION['current_year'],
								'doc_year' 			=> $_SESSION['current_year'],
								'part_id' 			=> $_POST['part_id'],
								'operation_id' 		=> $_POST['operation_id'],
								'rejected_qty' 		=> $_POST['rejected_qty'][$key],
								'rejected_doc_type' 	=> "qc_rejection",
								'created_by' 			=> $_SESSION['id'],
							);

							$result = $this->db->insert('tran_dpr_stock',$postDate1);

							// tran_dpr update
						$postDate = array(
						'rejected_qty' 				=> $final_qty,
						'qc_remark' 				=> $qc_remark,
						// 2
					);
					$array = array('id' => $_POST['editId']);
					$this->db->where($array); 
					$update = $this->db->update('tran_dpr', $postDate);
    
    

					}else{
	//----Update Record

						$keyss = $key;

						$dpr_qc_id = $_POST['dpr_qc_id'][$key];
							
							$postDate = array(
								'dpr_id' 				=> $_POST['editId'],
								'qc_id' 				=> $_POST['qc_id'][$key],
								'time' 					=> $_POST['time'][$key],
								'ideal_value' 			=> $_POST['ideaV1'][$key],
								'tolerance' 			=> $_POST['ideaV2'][$key],
								'piece_selection' 		=> $_POST['Piece_selection'.$keyss],
								'reading1' 				=> $_POST['R1'][$key],
								'reading2' 				=> $_POST['R2'][$key],
								'reading3' 				=> $_POST['R3'][$key],
								'reading4' 				=> $_POST['R4'][$key],
								'reading5' 				=> $_POST['R5'][$key],
								'reading' 				=> $_POST['type'][$key],
								'Accepted_type' 		=> $_POST['accepted_type'][$key],
								'rejected_qty' 			=> $_POST['rejected_qty'][$key],
								'created_by' 			=> $_SESSION['id'],
								// 'Remarks' 				=> $_POST['Remarks'][$key],
							);

							$key++;

							$array = array('id' => $dpr_qc_id);
							$this->db->where($array); 
							$update = $this->db->update('tran_dpr_quality_checks', $postDate);

						// tran_dpr update
							$postDate1 = array(
								'rejected_qty' 				=> $final_qty,
								'qc_remark' 				=> $qc_remark,
							// 2
							);
							$array = array('id' => $_POST['editId']);
							$this->db->where($array); 
							$update = $this->db->update('tran_dpr', $postDate1);
					}
					
				}


				// if($result)
				// {
				// 	$date = date('Y-m-d');
				// 	$data['getDprData'] 	= $this->GetQueryModel->getDprbyDate($date);
				// 	$this->load->view('TranDPR/inprocess-dpr',$data);
				// }

			}else{

				redirect('Inprocess-dpr');
			}
			redirect('Inprocess-dpr');
		}
	}

	function deleteRecord()
	{
			$id=$_POST['id'];
			$postDate1 = array(
				'isdeleted'=> 1,
			);
			$array = array('id' => $id);
			$this->db->where($array); 
			$update = $this->db->update('tran_dpr_quality_checks', $postDate1);
			return true;
    }

	

}
