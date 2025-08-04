<?php 
require_once 'db.php';


$result = array();  


$user_id = $_COOKIE['Id'];
$date = date('Y-m-d');
$title = $_POST['eTitle'];
$details = $_POST['eDetails'];
$for     = $_POST['eventFor'];
$imgArr = $_POST['imgArr'];


$uploadFileNamesStr ="";

foreach ($imgArr as $imgBase64) {
	$imgName = uniqid('event',true);
	$destinationFolderOriginal = 'uploads/event/original/'.$imgName.'.jpg';
	$destinationFolderThumb = 'uploads/event/thumbnail/'.$imgName.'.jpg';

	$uploadFileNamesStr .= $imgName.'.jpg ,';

	$data = base64_decode($imgBase64);
	file_put_contents($destinationFolderOriginal, $data);
	file_put_contents($destinationFolderThumb, $data);
}

$uploadFileNamesStr =  trim($uploadFileNamesStr, ',');

$query =mysqli_query($con," INSERT INTO gallery 
	(unique_id, e_Title, e_date, e_Details, image, event_for )
	VALUES
	('".mysqli_real_escape_string($con ,$user_id)."',
   '".mysqli_real_escape_string($con ,$title)."', '{$date}', 
   '".mysqli_real_escape_string($con ,$details)."',
    '".mysqli_real_escape_string($con ,$uploadFileNamesStr)."' 
   , '".mysqli_real_escape_string($con ,$for)."') ");

$_insert_Id = mysqli_insert_id($con);
    $_OtherId="Event Id-".$_insert_Id;
    $gr_num='-';
    $exec = exec("hostname"); //the "hostname" is a valid command in both windows and linux
    $hostname = trim($exec); //remove any spaces before and after
    $ip = gethostbyname($hostname); //resolves the hostname using local hosts resolver or DNS
      $USER_DATA=mysqli_query($con,"SELECT `uname` FROM `admin_sch` WHERE `unique_id`='{$user_id}'") ;

              if($USER_DATA && $USER_DATA->num_rows > 0){
                $USERDATA = mysqli_fetch_assoc($USER_DATA);
                $_USERNAME = $USERDATA['uname'];
              }
            $xmldoc = new DomDocument( '1.0' );
            $xmldoc->preserveWhiteSpace = false;
            $xmldoc->formatOutput = true;
          
            $_ACTIVITY = "Insert Event";
            $_DATE = date("Y-m-d H:i:s");
            $_TITLE = "Event Details";

          if( $xml = file_get_contents( '../sch_user_logs.xml') ) {
              $xmldoc->loadXML( $xml, LIBXML_NOBLANKS );

              // find the headercontent tag
              $root = $xmldoc->getElementsByTagName('headercontent')->item(0);

              // create the <product> tag
              $dextro = $xmldoc->createElement('dextro');
              $numAttribute = $xmldoc->createAttribute("num");
              $numAttribute->value = $gr_num;
              $dextro->appendChild($numAttribute);

              // add the product tag before the first element in the <headercontent> tag
              $root->insertBefore( $dextro, $root->firstChild );

              // create other elements and add it to the <product> tag.
              $TitleElement = $xmldoc->createElement('Title');
              $dextro->appendChild($TitleElement);
              $TitalText = $xmldoc->createTextNode($_TITLE);
              $TitleElement->appendChild($TitalText);

              $Gr_numElement = $xmldoc->createElement('Gr_num');
              $dextro->appendChild($Gr_numElement);
              $Gr_numText = $xmldoc->createTextNode($gr_num);
              $Gr_numElement->appendChild($Gr_numText);

              $OtherIDElement = $xmldoc->createElement('OtherId');
              $dextro->appendChild($OtherIDElement);
              $OtherIDText = $xmldoc->createTextNode($_OtherId);
              $OtherIDElement->appendChild($OtherIDText);

              $UserNameElement = $xmldoc->createElement('UserName');
              $dextro->appendChild($UserNameElement);
              $UserNameText = $xmldoc->createTextNode($_USERNAME);
              $UserNameElement->appendChild($UserNameText);

              $ActivityElement = $xmldoc->createElement('Activity');
              $dextro->appendChild($ActivityElement);
              $ActivityText = $xmldoc->createTextNode($_ACTIVITY);
              $ActivityElement->appendChild($ActivityText);

              $IPElement = $xmldoc->createElement('IP');
              $dextro->appendChild($IPElement);
              $IPText = $xmldoc->createTextNode($ip);
              $IPElement->appendChild($IPText);

              $DateElement = $xmldoc->createElement('Date');
              $dextro->appendChild($DateElement);
              $DateText = $xmldoc->createTextNode($_DATE);
              $DateElement->appendChild($DateText);
              $xmldoc->save('../sch_user_logs.xml');
            }

	?>