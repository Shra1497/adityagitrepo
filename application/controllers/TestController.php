<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(0);
class TestController extends CI_Controller {
    public function __construct(){
		parent::__construct();
		$this->load->model('getQuery/getQueryModel');
	}
    public function printData(){
	   //$other_db = $this->load->database('shacon',true);
	   //$dsn = 'dbdriver://shacon:shacon@Pune16@148.66.138.198:3306/imcon_salary?char_set=utf8&dbcollat=utf8_general_ci&cache_on=true&cachedir=/path/to/cache';
       /*$other_db =  $this->load->database('shacon',true);
	   $query = $other_db->query("SELECT * from employee order by emp_id limit 10");
	   echo '<pre>';
	   print_r($query);*/
	   $servername = "118.139.182.36"; // IP address of your cPanel server
        $username = "shacon";
        $password = "shacon@Pune16";
        $dbname = "imcon_salary";
        
        // Create connection
        $conn = new mysqli($servername, $username, $password, $dbname);
        
        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
	}
	public function testApi(){
        $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://shacon.in/get-data',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'GET',
          CURLOPT_HTTPHEADER => array(
            'Cookie: PHPSESSID=q7gbjvm1g6t3b5vavkalj1ob65'
          ),
        ));
        
        $response = curl_exec($curl);
        if (curl_errno($curl)) {
            $error_msg = curl_error($curl);
        }
        echo "Error : ".$error_msg;
        curl_close($curl);
        echo $response;
	}
	public function getData(){
		$query = $this->db->query(" select `company_id`, `name`, `current_year`, `prev_year` from mast_branch order by company_id");
	    $data = $query->result_array();
	    echo '<pre>';
	    print_r($data);
	}
}
