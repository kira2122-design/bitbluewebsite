<?php
include('../db.php');
parse_str($_POST['add_sch_ami'], $std);
 $stu_img_base64 = isset($std['stu_img_base64']) ? $std['stu_img_base64'] : '';
$birth_img_base64 = isset($std['birth_img_base64']) ? $std['birth_img_base64'] : '';
$adh_img_base64 = isset($std['adh_img_base64']) ? $std['adh_img_base64'] : '';
$res_img_base64 = isset($std['res_img_base64']) ? $std['res_img_base64'] : '';
$proof_img_base64 = isset($std['proof_img_base64']) ? $std['proof_img_base64'] : '';
$id_proof_base64 = isset($std['id_proof_base64']) ? $std['id_proof_base64'] : '';
$sib_base64 = isset($std['sib_base64']) ? $std['sib_base64'] : '';
$sib_en=$_POST['sib_enno'];
$sib_name=$_POST['sib_name'];
$sib_std=$_POST['sib_std'];
$EngSkills=$_POST['english_skills'];
$EngSkills = implode(',',$EngSkills);

$AgeOfChilds = $_POST['ageOfChilds'];
$AgeOfChilds = implode(',', $AgeOfChilds);

$response = array();

$allowed_extensions = ['jpg', 'jpeg', 'png'];

function isValidExtension($filename, $allowed_extensions)
{
	$extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	return in_array($extension, $allowed_extensions);
}

function handleFileUpload($file, $upload_dir, $allowed_extensions)
{
	if ($file['error'] == UPLOAD_ERR_NO_FILE || $file['size'] == 0) {
		return '';
	}

	$filename = basename($file['name']);
	$filepath = $upload_dir . $filename;

	if (isValidExtension($filename, $allowed_extensions)) {
		if (move_uploaded_file($file['tmp_name'], $filepath)) {
			return $filepath;
		} else {
			echo "Failed to upload file: $filename";
			return '';
		}
	} else {
		$response['status'] = 'invalid';
		$response['msg'] = 'Invalid file type for ' . $filename . '. Supported types: jpg, jpeg, png.';
		echo json_encode($response);
		die();
	}
}


$uploaddir1 = '../uploads/student_img/';
$stu_img = $_FILES['stu_img']['name'];
$stu_img1 = handleFileUpload($_FILES['stu_img'], $uploaddir1, $allowed_extensions);

$uploaddir2 = '../uploads/parent_img/';
$par_img = $_FILES['par_img']['name'];
$par_img1 = handleFileUpload($_FILES['par_img'], $uploaddir2, $allowed_extensions);

$uploaddir3 = '../uploads/birthcer/';
$birth_cer = $_FILES['birth_cer']['name'];
$birth_cer1 = handleFileUpload($_FILES['birth_cer'], $uploaddir3, $allowed_extensions);

$uploaddir4 = '../uploads/aadharcard/';
$adh_card = $_FILES['adh_card']['name'];
$adh_card1 = handleFileUpload($_FILES['adh_card'], $uploaddir4, $allowed_extensions);

$uploaddir5 = '../uploads/resproof/';
$res_proof = $_FILES['res_proof']['name'];
$res_proof1 = handleFileUpload($_FILES['res_proof'], $uploaddir5, $allowed_extensions);

$uploaddir6 = '../uploads/changename/';
$chn_name = $_FILES['chn_name']['name'];
$chn_name1 = handleFileUpload($_FILES['chn_name'], $uploaddir6, $allowed_extensions);

$uploaddir7 = '../uploads/family_proof/';
$id_proof = $_FILES['id_proof']['name'];
$id_proof1 = handleFileUpload($_FILES['id_proof'], $uploaddir7, $allowed_extensions);


$siben="";
$sibname="";
$sibstd="";
foreach ($sib_en as $key => $value) {

$siben = $siben . "," . $value ;      
}
foreach ($sib_name as $key => $value) {

$sibname = $sibname . "," . $value ;      
}
foreach ($sib_std as $key => $value) {

$sibstd = $sibstd . "," . $value ;      
}

$siben=substr($siben,1);
$sibname=substr($sibname,1);
$sibstd=substr($sibstd,1);


if(strtoupper($_POST['std_type'])=='COLLEGE'){
	if($_POST['science']!='default'){
		$coursename = $_POST['science'];
	}
	elseif($_POST['commerce']!='default'){
		$coursename = $_POST['commerce'];
	}
	elseif($_POST['arts']!='default'){
		$coursename = $_POST['arts'];
	}else{
		$coursename = "";
	}
}


   $sch_det_insert_query= "INSERT INTO `admission`(`last_name`, `first_name`, `father_name`, `aadhar_num`,`contact_no`, `gender`, `caste`, `sub_caste`, `religion`, `mother_tongue`, `nationality`, `dob`, `in_words_dob`, `birth_place`, `blood_group`, `differently_abled`, `address`, `pre_add`, `mother_guardians_name`, `mother_qualification`, `mother_occupation`, `mother_office_address`, `father_guardians_name`,  `father_qualification`, `father_occupation`, `father_office_address`, `mdm`,`std`,`std_id`,`state`,`dist`,`last_school`, `date`,`father_phno`,`mother_phno`,`sib_enno`,`sib_name`,`sib_std`,`pin`,`email_id`,`area`,`course`,`coursename`,`year`,`std_type`,`pen`,`age`,`birth_tal`,`birth_dist`,`birth_state`,`birth_count`,`perm_add`,`res_tel_no`,`last_sch_std`,`last_sch_location`,`udise_no`,`father_anual_inc`,`mother_anual_inc`,`trans_req`,`trans_place`,`EngSkills`,`no_of_child`,`AgeOfChilds`,`stu_img`,`birth_cer`,`adh_card`,`res_proof`,`chn_name`,`id_proof`,`family_doc`,`doc_phno`) VALUES(
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['last_name'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['first_name'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['father_name'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['aadhar_num'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['contact_no'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['gender'])))."',
	'".mysqli_real_escape_string($con,trim($_POST['caste']))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['sub_caste'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['religion'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['mother_tongue'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['nationality'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['dob'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['age'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['birth_place'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['blood_group'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['differently_abled'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['address'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['pre_add'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['mother_guardians_name'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['mother_qualification'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['mother_occupation'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['mother_office_address'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['father_guardians_name'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['father_qualification'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['father_occupation'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['father_office_address'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['mdm'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['std'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['std_id'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['state'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['dist'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['last_school'])))."',
	'".date('Y-m-d')."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['father_phno'])))."',   
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['mother_phno'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($siben)))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($sibname)))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($sibstd)))."', 
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['pin'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['email_id'])))."', 
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['area'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['course'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($coursename)))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['year'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['std_type'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['pen_number'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['age'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['birth_tal'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['birth_dist'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['birth_state'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['birth_count'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['perm_add'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['res_tel_no'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['last_sch_std'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['last_sch_location'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['udise_no'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['father_anual_inc'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['mother_anual_inc'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['trans_req'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['trans_place'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($EngSkills)))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($_POST['no_of_child'])))."',
	'".mysqli_real_escape_string($con,trim(strtoupper($AgeOfChilds))). "',
	'".mysqli_real_escape_string($con,$stu_img)."',
	'".mysqli_real_escape_string($con,$birth_cer)."',
	'".mysqli_real_escape_string($con,$adh_card)."',
	'".mysqli_real_escape_string($con,$res_proof)."',
	'".mysqli_real_escape_string($con,$chn_name)."',
	'" . mysqli_real_escape_string($con, $id_proof) . "',
	'" . mysqli_real_escape_string($con, trim(strtoupper($_POST['family_doc']))) . "',
	'" . mysqli_real_escape_string($con, trim(strtoupper($_POST['doc_phno']))) . "'


)";



if(mysqli_query($con,$sch_det_insert_query)){
	$Id = mysqli_insert_id($con); 
	$response['status'] = 'success';
	$response['msg'] = 'registration  success';
	$response['id'] = $Id;
	echo json_encode($response);

    // $enroll = mysqli_fetch_assoc(mysqli_query($con,"SELECT * from admission order by Enroll DESC LIMIT 1 "));

    // $msg = "Your online application is registered successfully.  your application No: ". $enroll['Enroll'] .". Kindly note your application number for further ref. Thank You.";

    // $username = 'BITBLUETECH';
    // $apiKey = 'FAF3F-3EEA1';
    // $apiRequest = 'Unicode';
    // $numbers = $enroll['contact_no'].',8451845162,9158185659';
    // $sender = "GMEHSJ";
    // $message = $msg;
    // $apiRoute = 'TRANS';
    // $req_params=array('username'=>'BITBLUETECH', 'password'=>'Dext17#', 'sender'=>'', 'to'=>'', 'message'=>'', 'reqid' => '1', 'format' => 'json', 'category'=>'ONLINE ADMISSION SMS');
    // $req_params['message'] = $message;
    // $req_params['sender'] = $sender;
    // $req_params['to'] = $numbers;
    // $req_params['category']="ONLINE ADMISSION SMS";
    // $isMsgSend = false;
    // $service_url = "http://dxyou.dextrocampus.in/smsapi/api/send_sms.php?".http_build_query($req_params);
    // $curl = curl_init($service_url);
    // curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    // $curl_response = curl_exec($curl);




                //  $stu_Enroll =mysqli_insert_id($con); 
                // if($stu_img_base64 && $stu_Enroll){

 				// $stu_img_path =  "../student_img/{$stu_Enroll}.jpg";
				// file_put_contents($stu_img_path, base64_decode($stu_img_base64) ) ;
				// }
			

				// if($birth_img_base64 && $stu_Enroll){
 				// $birth_img_path =  "../uploads/birthcer/{$stu_Enroll}.jpg";
				// file_put_contents($birth_img_path, base64_decode($birth_img_base64) ) ;
				// }
				// if($adh_img_base64 && $stu_Enroll){
 				// $adh_img_path =  "../uploads/aadharcard/{$stu_Enroll}.jpg";
				// file_put_contents($adh_img_path, base64_decode($adh_img_base64) ) ;
				// }
				// if($res_img_base64 && $stu_Enroll){
 				// $res_img_path =  "../uploads/resproof/{$stu_Enroll}.jpg";
				// file_put_contents($res_img_path, base64_decode($res_img_base64) ) ;
				// }
				// if($proof_img_base64 && $stu_Enroll){
 				// $proof_img_path =  "../uploads/changename/{$stu_Enroll}.jpg";
				// file_put_contents($proof_img_path, base64_decode($proof_img_base64) ) ;
				// }
				// if($id_proof_base64 && $stu_Enroll){
 				// $id_proof_img_path =  "../uploads/family_proof/{$stu_Enroll}.jpg";
				// file_put_contents($id_proof_img_path, base64_decode($id_proof_base64) ) ;
				// }
				// if($sib_base64 && $stu_Enroll){
 				// $sib_img_path =  "../uploads/sib_report/{$stu_Enroll}.jpg";
				// file_put_contents($sib_img_path, base64_decode($sib_base64) ) ;
				// }
            }  else{
				$response['status'] = 'unsuccess';
				$response['msg'] = 'Form submission faild. Please check form details';
				echo json_encode($response);
			}              
?>