<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class RmqcModel extends CI_Model
{
	public function getRMrcirMast($date,$flag)
	{
		
		$data = [];

		if(!empty($date))
		{
			if($flag == 'all')
			{
				
				$query = $this->db->query("SELECT * from tran_rmrcir_mast where date like '$date%' ");
				$data  = $query->result_array();
				return $data;
			}else{
				
				$query = $this->db->query("SELECT trd.id,trm.challan_no,trm.challan_date,trd.rm_id,trd.qty,trm.supplier_id FROM `tran_rmrcir_details` trd INNER join tran_rmrcir_mast trm on trd.mast_rmrcir_id  = trm.id where trd.isdeleted = 0 and trm.year = '2022 - 23' and  trd.id NOT IN (SELECT det_rmrcir_id from tran_rmrcir_quality_checks)");

				$data  = $query->result_array();
				return $data;
			}
		}else{
			return $data;
		}
		 
	}
	public function GetRmQccheck($id)
	{
		$query = $this->db->query("SELECT * from tran_rmrcir_quality_checks where det_rmrcir_id = '$id' and isdeleted = 0");
		$data  = $query->result_array();
		return $data;
	}
	public function getRMrcirDetailbyId($id)
	{
		$query = $this->db->query("SELECT * from tran_rmrcir_details where id = '$id' ");
		$data  = $query->row_array();
		return $data;
	}public function getRMrcirMastbyId($id)
	{
		$query = $this->db->query("SELECT * from tran_rmrcir_mast where id = '$id' ");
		$data  = $query->row_array();
		return $data;
	}

	public function getRidingArr($type)
	{

		$reding = [];
		for ($i = 0; $i < count($type); $i++) 
		{
			if($_POST['type'][$i] == "V")
			{
				$j =  (($i * 2) + 1);
				$reding[] = array(
					'R1' => $_POST['R1'][$j],
					'R2' => $_POST['R2'][$j],
					'R3' => $_POST['R3'][$j],
					'R4' => $_POST['R4'][$j],
					'R5' => $_POST['R5'][$j],

				 );
			} 
			if($_POST['type'][$i] == "C")
			{
				$reding[] = array(
					'R1' => "",
					'R2' => "",
					'R3' => "",
					'R4' => "",
					'R5' => "",
				 );
			}
			if($_POST['type'][$i] == "D")
			{
				
				$j =  ($i * 2);
				$reding[] = array(
					'R1' => $_POST['R1'][$j],
					'R2' => $_POST['R2'][$j],
					'R3' => $_POST['R3'][$j],
					'R4' => $_POST['R4'][$j],
					'R5' => $_POST['R5'][$j],

				 );
			} 
				// echo $i . " - " . ($i * 2) . "," . (($i * 2) + 1) . "<br>";
		}
			
		return $reding;

	}
	public function getRmrcirDetail($id)
	{
		$query = $this->db->query("SELECT trd.id,trm.challan_no,trm.challan_date,trd.rm_id,trd.qty,trm.supplier_id FROM `tran_rmrcir_details` trd INNER join tran_rmrcir_mast trm on trd.mast_rmrcir_id  = trm.id  where trd.isdeleted = 0 and trm.id = '$id' and trm.year = '2022 - 23'");
		$data  = $query->result_array();

		return $data;
		 
	}
	
	
	
}