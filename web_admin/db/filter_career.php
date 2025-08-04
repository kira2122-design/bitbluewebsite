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
	$enrollNoCond = (isset($_POST['enroll']) && trim($_POST['enroll']) !='')  ? " AND  AL.career_id='{$_POST['enroll']}'  " : '';
	if(!$enrollNoCond){
		$nameCond = (isset($_POST['name']) &&  trim($_POST['name']) != '') ? " AND  AL.name LIKE '%{$_POST['name']}%'  " : ''; 
		$contact_num_cond = (isset($_POST['contact_num']) && trim($_POST['contact_num']) !=''    ) ? " AND  AL.phno = '{$_POST['contact_num']}'  " : ''; 
	}
}


$query =  " SELECT AL.career_id, AL.name,AL.dob,AL.phno,AL.std,AL.Resume_name  
FROM `career` AL WHERE 1=1 {$enrollNoCond} {$nameCond} {$contact_num_cond} {$dateCond}  ";

 // echo $query;exit;


$sql = mysqli_query($con , $query );

if($sql && $sql->num_rows > 0){
	while($row = mysqli_fetch_assoc($sql))
		$tmp = $row;
		$resume_name_str = array_pop($tmp);


		printf('<tr> <td> %s</td> 

			<td> <button class="btn btn-primary btn-sm" onclick="career_print(%s)"> <span class="glyphicon glyphicon-print"></span></button>  </td>
			<td><a href="../uploads/%s" target="_blank" class="btn btn-success btn-sm"><span class="glyphicon glyphicon-file"></span></a></td>
			<td> <button class="btn btn-danger" data-newid ="%s"  onclick="deletecareer(this)"> <span class="glyphicon glyphicon-trash"></span> </button> </td>
        </tr>',
			implode('</td><td>',$tmp), $tmp['career_id'], $resume_name_str, $tmp['career_id']);		
}else{
	echo "<tr><td colspan='7'>No data</td></tr>";
}