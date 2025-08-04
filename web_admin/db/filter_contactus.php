<?php 
include('../db.php');
$filterType = ( isset($_POST['fiter_type']) && $_POST['fiter_type'] =='date' ) ? 'date' : '' ;

$dateCond = "";
$srNoCond="";
$nameCond = '';
$contact_num_cond = '';
$apply = '';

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
	$srNoCond = (isset($_POST['srNo']) && trim($_POST['srNo']) !='')  ? " AND  AL.contact_id='{$_POST['srNo']}'  " : '';
	if(!$srNoCond){
		$nameCond = (isset($_POST['name']) &&  trim($_POST['name']) != '') ? " AND  AL.fname LIKE '%{$_POST['name']}%'  " : ''; 
		$contact_num_cond = (isset($_POST['contact_num']) && trim($_POST['contact_num']) !=''    ) ? " AND  AL.phno = '{$_POST['contact_num']}'  " : ''; 

	}
}


$query =  " SELECT AL.contact_id, AL.fname,AL.email,AL.phno,AL.msg,AL.date
FROM `contact` AL WHERE 1=1 {$srNoCond} {$nameCond} {$contact_num_cond} {$dateCond}";

// print_r("$query");
// die();

 //echo $query;exit;


$sql = mysqli_query($con , $query );

if($sql && $sql->num_rows > 0){
	while($row = mysqli_fetch_assoc($sql))
			


	echo '<tr>

	
	<td>'.$row['contact_id'].'</td>
	<td>'.$row['fname'].'</td>
	<td>'.$row['email'].'</td>
	<td>'.$row['phno'].'</td>
	<td>'.$row['sbject'].'</td>
	<td>'.$row['msg'].'</td>
	<td>'.date('d-m-Y',strtotime($row['date'])).'</td>
	      <td><button class="btn btn-danger" data-newid ="'.$row['contact_id'] .'"  onclick="deletecontactus(this)"><span class="glyphicon glyphicon-trash"></span></button> </td>

	</tr>';




}else{
	echo "<tr><td colspan='10'>No data</td></tr>";
}