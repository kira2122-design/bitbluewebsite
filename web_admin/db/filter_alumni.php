<?php 
include('../db.php');
$filterType = ( isset($_POST['fiter_type']) && $_POST['fiter_type'] =='date' ) ? 'date' : '' ;

$dateCond = "";
$enrollNoCond="";
$nameCond = ''; 
$contact_num_cond = '';
$batch_cond = '';

if($filterType == 'date'){
	$from_date=isset($_POST['from_date']) ? $_POST['from_date']  : '';
	$to_date= isset($_POST['to_date'])  ? $_POST['to_date'] : '' ;
	if($from_date && $to_date)
	{
		$dateCond = " AND AL.`date` BETWEEN '{$from_date}' AND '{$to_date}' ";
	}
}
else
{
	$enrollNoCond = (isset($_POST['enroll']) && trim($_POST['enroll']) !='')  ? " AND  AL.Enroll='{$_POST['enroll']}'  " : '';
	if(!$enrollNoCond){
		$nameCond = (isset($_POST['name']) &&  trim($_POST['name']) != '') ? " AND  AL.full_name LIKE '%{$_POST['name']}%'  " : ''; 
		$contact_num_cond = (isset($_POST['contact_num']) && trim($_POST['contact_num']) !=''    ) ? " AND  AL.phone_no = '{$_POST['contact_num']}'  " : '';
		$batch_cond = (isset($_POST['batch']) && trim($_POST['batch']) !='' ) ? " AND  AL.batch = '{$_POST['batch']}'  " : '';
	}
}


$query =  "  SELECT AL.Enroll,AL.full_name,AL.batch,AL.phone_no,AL.present_add
FROM `alumni` AL WHERE 1=1 {$enrollNoCond} {$nameCond} {$contact_num_cond} {$batch_cond} {$dateCond}  ";

 // echo $query; exit;


$sql = mysqli_query($con , $query );

if($sql && $sql->num_rows > 0){
	while($row = mysqli_fetch_assoc($sql))
		printf('<tr> <td> %s</td> 
			<td class="hide_panel"><center> <button class="btn btn-primary btn-sm" onclick="alumni_print(%s)" ><span class="glyphicon glyphicon-print"></span></button></center></td>
		<td>
                                    <button class="btn btn-danger" data-newid ="%s"  onclick="deletealumni(this)">
                                      <span class="glyphicon glyphicon-trash"></span>
                                    </button>
                                  </td> </tr>',
			implode('</td><td>',$row), $row['Enroll'],$row['Enroll'],$row['Enroll']);		
}else{
	echo "<tr><td colspan='7'>No data</td></tr>";
}


