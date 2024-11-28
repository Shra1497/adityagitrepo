<?php 
//echo "<pre>";print_r($OperatorsDetails);echo "</pre>";


?>
        <table style="width: 100%;">
          <tr>
              <td  colspan="12">
                From Date : <span style="" id="displayFromdate"></span><br>
                To Date : <span style="" id="displayTodate"></span>
                <span style="float : right;" id="operatorName"></span>
              </td>
             
              </tr>    
            <tr>
                <th width="3%"> SR.&nbsp;NO. </th>
                <th width="40%"> DATE   </th>
                <th width="10%"> PART NO </th>
                <th width="15%"> Part Name </th>
                <th width="10%"> Operation Name </th>
                <th width="15%"> Work Hours   </th>
                <th width="10%"> Production Qty    </th>
                <th width="15%"> Qty/Hour   </th>
                <th width="10%"> Ideal_Qty   </th>
                <th width="15%"> Perf.%   </th>
            </tr>

              <?php
                 $sr_no=1;
               foreach($OperatorsDetails as $key => $value){               
               ?>
	            <tr>
	                <td> <?=$sr_no;?> </td>
	                <td> <?php $date=date_create($value['dpr_date']); echo date_format($date,"d-m-Y l");?></td>
	                <td> <?php echo $value['partno'];?></td>
	                <td> <?php echo $value['part_name'];?></td>
	                <td> <?php echo $value['operation_name'];?></td>
	                <td> <?php echo $value['work_hours'];?></td>
	                <td> <?php echo $value['qty'];?></td>
	                <td> <?php echo $value['operator_qty_per_hour'];?></td>
	                <td> <?php echo $value['ideal_qty'];?></td>
	                <td> <?php echo $value['performance_percentage'];?></td>	                
	            </tr>                                         
           <?php $sr_no++; } ?>
            
              
              
              
      </table>