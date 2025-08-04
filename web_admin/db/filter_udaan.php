<?php 
include('../db.php');
$filterType = ( isset($_POST['fiter_type']) && $_POST['fiter_type'] =='date' ) ? 'date' : '' ;

$dateCond = "";
$enrollNoCond="";
$nameCond = '';
$contact_num_cond = '';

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
	$enrollNoCond = (isset($_POST['enroll']) && trim($_POST['enroll']) !='')  ? " AND  AL.registration_id='{$_POST['enroll']}'  " : '';
	if(!$enrollNoCond){
		$nameCond = (isset($_POST['name']) &&  trim($_POST['name']) != '') ? " AND  AL.student_name LIKE '%{$_POST['name']}%'  " : ''; 
		$contact_num_cond = (isset($_POST['contact_num']) && trim($_POST['contact_num']) !=''    ) ? " AND  AL.student_contact_number = '{$_POST['contact_num']}'  " : ''; 
	}
}


$query =  "SELECT AL.registration_id, AL.student_name,AL.student_contact_number  
FROM `udaan` AL WHERE 1=1 {$enrollNoCond} {$nameCond} {$contact_num_cond} {$dateCond}  ";

 // echo $query;exit;


$sql = mysqli_query($con , $query );

if($sql && $sql->num_rows > 0){
	while($row = mysqli_fetch_assoc($sql))
		printf('<tr> <td> %s</td> <td> <button class="btn btn-primary btn-sm" onclick="udaan_print(%s)"> <span class="glyphicon glyphicon-print"></span></button>  </td> 
			<td>
                                    <button class="btn btn-danger" data-newid ="%s"  onclick="deleteudaan(this)">
                                      <span class="glyphicon glyphicon-trash"></span>
                                    </button>
                                  </td>
			</tr>',
			implode('</td><td>',$row), $row['registration_id'], $row['registration_id']);		
}else{
	echo "<tr><td colspan='5'>No data</td></tr>";
}