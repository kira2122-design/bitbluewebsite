<?php 
include('../db.php');
$filterType = ( isset($_POST['fiter_type']) && $_POST['fiter_type'] =='date' ) ? 'date' : '' ;

$dateCond = "";
$enrollNoCond=""; 
$nameCond = '';
$contact_num_cond = '';
$mdm_cond = '';
$std_cond = '';

if($filterType == 'date'){
	$from_date=isset($_POST['from_date']) ? $_POST['from_date']  : '';
	$to_date= isset($_POST['to_date'])  ? $_POST['to_date'] : '' ;
	$mdm= isset($_POST['mdm'])  ? $_POST['mdm'] : '' ;
	$std= isset($_POST['std'])  ? $_POST['std'] : '' ;
	if($from_date && $to_date)
	{
		$dateCond = " AND AD.`date` BETWEEN '{$from_date}' AND '{$to_date}' ";
	}

	if($mdm){
		$mdm_cond = " AND AD.mdm='{$mdm}' ";
	}

	if($std){
		$std_cond = " AND AD.std='{$std}' ";
	}

}
else
{
	$enrollNoCond = (isset($_POST['enroll']) && trim($_POST['enroll']) !='')  ? " AND  enroll='{$_POST['enroll']}'  " : '';
	if(!$enrollNoCond){
		$nameCond = (isset($_POST['name']) &&  trim($_POST['name']) != '') ? " AND  CONCAT(AD.`first_name` ,' ',AD.`father_name` , ' ' , AD.`last_name` ) LIKE '%{$_POST['name']}%'  " : ''; 
		$contact_num_cond = (isset($_POST['contact_num']) && trim($_POST['contact_num']) !=''    ) ? " AND  contact_no = '{$_POST['contact_num']}'  " : ''; 
	}
}


$query =  "  SELECT enroll,CONCAT(AD.`first_name` ,' ',AD.`father_name` , ' ' , AD.`last_name` ) AS 'name' ,contact_no,mdm,std  
FROM `admission` AD WHERE 1=1 {$enrollNoCond} {$nameCond} {$contact_num_cond} {$dateCond} {$mdm_cond} {$std_cond} ";

 // echo $query;exit;


$sql = mysqli_query($con , $query );

if($sql && $sql->num_rows > 0){
	while($row = mysqli_fetch_assoc($sql))
		printf('<tr> <td> %s</td> <td> <button class="btn btn-primary btn-sm" onclick="admission_print(%s)"> <span class="glyphicon glyphicon-print"></span></button>  </td>
			<td> <button class="btn btn-danger" data-newid ="%s"  onclick="deleteadmission(this)"> <span class="glyphicon glyphicon-trash"></span> </button> </td>
			</tr>',
			implode('</td><td>',$row), $row['enroll'], $row['enroll']);		
}else{
	echo "<tr><td colspan='7'>No data</td></tr>";
}