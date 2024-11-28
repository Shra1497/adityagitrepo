<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class ToolsModel extends CI_Model
{
	function addTool($postDate)
	{
		 $result=$this->db->insert('mast_tools',$postDate);
		 return $insert_id = $this->db->insert_id();
	}
	function updateTool($postDate,$editId)
	{
		if($postDate && $editId) {
			$this->db->where('id', $editId);
			$update = $this->db->update('mast_tools', $postDate);
			//echo $this->db->last_query(); die;
			return ($update == true) ? true : false;
		}

	}
	
   }