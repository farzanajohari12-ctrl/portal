<?php
require('fpdf17/fpdf.php');
include ('../database/db.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);

$today = date("d/m/Y"); 
$user = $_GET['user'];

############# select form 1 ######################################
$query=mysqli_query($link,"SELECT * FROM form_1 WHERE user_id_f1 = '$user'");
$data=mysqli_fetch_array($query);

#################### select form 2 #################################
$query1=mysqli_query($link,"SELECT * FROM form_2 WHERE user_id_f2 = '$user'");
$data1=mysqli_fetch_array($query1);

#################### select form return asset #################################
$query2=mysqli_query($link,"SELECT * FROM form_return_asset WHERE form_return_asset_userid = '$user'");
$data2=mysqli_fetch_array($query2);

if ($data2['form_return_asset_userid'] == $user) { 
    if ($data2['authsign_fe'] == NULL) {
        $authsign_fe_img = "blank_page.png";
    } else {
        $authsign_fe_img = "../signatures/" . $data2['authsign_fe'];
    }
}


if ($data2['form_return_asset_userid'] == $user) {
    if ($data2['sign_office'] === NULL) {
        $sign_office_img = "blank_page.png";
    } else {
        $sign_office_img = "../signatures/" . $data2['sign_office'];
    }
} 


if($data2['form_return_asset_userid'] == $user && $data2['asset_verified_o'] == "1"){
    $asset_verified_o_img = "../signatures/check.png";
}else{
    $asset_verified_o_img  = "blank_page.png";
}

if($data2['form_return_asset_userid'] == $user && $data2['update_inventory_list_o'] == "1"){
    $update_inventory_list_o_img = "../signatures/check.png";
}else{
    $update_inventory_list_o_img  = "blank_page.png";
}

#################### select form return asset user #################################
$queryd=mysqli_query($link,"SELECT * FROM form_return_asset_user WHERE fr_asset_return_userid='$user' AND asset_return_name_u='1'");
$datad= mysqli_fetch_assoc($queryd);
if($datad){
	$desktop_tag = $datad['asset_tag_u'];
	$desktop_desc = $datad['asset_desc_u'];
}else{
	$desktop_tag = "";
	$desktop_desc = "";
}

$querym=mysqli_query($link,"SELECT * FROM form_return_asset_user WHERE fr_asset_return_userid='$user' AND asset_return_name_u='2'");
$datam= mysqli_fetch_assoc($querym);
if($datam){
	$monitor_tag = $datam['asset_tag_u'];
	$monitor_desc = $datam['asset_desc_u'];
}else{
	$monitor_tag = "";
	$monitor_desc = "";
}

$querydp=mysqli_query($link,"SELECT * FROM form_return_asset_user WHERE fr_asset_return_userid='$user' AND asset_return_name_u='3'");
$datadp= mysqli_fetch_assoc($querydp);
if($datadp){
	$desk_phone_tag = $datadp['asset_tag_u'];
	$desk_phone_desc = $datadp['asset_desc_u'];
}else{
	$desk_phone_tag = "";
	$desk_phone_desc = "";
}
$queryl=mysqli_query($link,"SELECT * FROM form_return_asset_user WHERE fr_asset_return_userid='$user' AND asset_return_name_u='4'");
$datal= mysqli_fetch_assoc($queryl);
if($datal){
	$laptop_tag = $datal['asset_tag_u'];
	$laptop_desc = $datal['asset_desc_u'];
}else{
	$laptop_tag = "";
	$laptop_desc = "";
}

$querycp=mysqli_query($link,"SELECT * FROM form_return_asset_user WHERE fr_asset_return_userid='$user' AND asset_return_name_u='5'");
$datacp= mysqli_fetch_assoc($querycp);
if($datacp){
	$cell_phone_tag = $datacp['asset_tag_u'];
	$cell_phone_desc = $datacp['asset_desc_u'];
}else{
	$cell_phone_tag = "";
	$cell_phone_desc = "";
}

$queryt=mysqli_query($link,"SELECT * FROM form_return_asset_user WHERE fr_asset_return_userid='$user' AND asset_return_name_u='6'");
$datat= mysqli_fetch_assoc($queryt);
if($datat){
	$tablet_tag = $datat['asset_tag_u'];
	$tablet_desc = $datat['asset_desc_u'];
}else{
	$tablet_tag = "";
	$tablet_desc = "";
}

$queryp=mysqli_query($link,"SELECT * FROM form_return_asset_user WHERE fr_asset_return_userid='$user' AND asset_return_name_u='7'");
$datap= mysqli_fetch_assoc($queryp);
if($datap){
	$printer_tag = $datap['asset_tag_u'];
	$printer_desc = $datap['asset_desc_u'];
}else{
	$printer_tag = "";
	$printer_desc = "";
}

$queryo=mysqli_query($link,"SELECT * FROM form_return_asset_user WHERE fr_asset_return_userid='$user' AND asset_return_name_u='8'");
$datao= mysqli_fetch_assoc($queryo);
if($datao){
	$others_tag = $datao['asset_tag_u'];
	$others_desc = $datao['asset_desc_u'];
}else{
	$others_tag = "";
	$others_desc = "";
}



class PDF extends FPDF {
	function Header(){
		$this->SetFont('Arial','B',15);
		
		$this->Cell(12);
		
		//put logo
		$this->Image('fronix_logo.png',170,10,30);
		
		$this->Ln(5);
		
	}
	function Footer(){
		
		//Go to 1.5 cm from bottom
		$this->SetY(-15);
				
		$this->SetFont('Arial','',8);

		
		//width = 0 means the cell is extended up to the right margin
		$this->Cell(0,0,'__________________________________________________________________________________________________________________________',0,0,'C');
		$this->Cell(189	,0,'',0,1);//end of line
		$this->Cell(0,10,'Fronix Sdn Bhd | Unit B-21-2, Zenith Corporate Park, Jalan SS 7/26, Kelana Jaya, 47301 Petaling Jaya, Selangor, Malaysia.',0,0,'C');
		$this->Cell(189	,5,'',0,1);//end of line
		$this->Cell(0,10,'Tel: +603 7802 8472 | Helpline: +60 12 757 6654| Email. support@fronix.com.my | Web. www.fronix.com.my ',0,0,'C');
	
		
	}
}


//A4 width : 219mm
//default margin : 10mm each side
//writable horizontal : 219-(10*2)=189mm

$pdf = new PDF('P','mm','A4'); //use new class

//define new alias for total page numbers
$pdf->AliasNbPages('{pages}');

$pdf->AddPage();

//Image( file name , x position , y position , width [optional] , height [optional] )
// $pdf->Image('watermark.png',10,10,189);

//set font to arial, bold, 14pt
$pdf->SetFont('Arial','',12);

//set font to arial, bold, 14pt
$pdf->SetFont('Arial','',14);
$pdf->Cell(190, 20,'ASSET RETURN FORM',0,1,'C');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

// $pdf->SetFont('Arial','',10);
// $pdf->Cell(190,5,'1. I undertake to use the asset only for the business and work of INTRA LOGYC SDN BHD and shall not use it for any ',0,1,'L');
// $pdf->Cell(10,5,' unlawful or prohibited purpose.',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

$pdf->SetFont('Arial','',10);

$pdf->Cell(30	,7,'Department:',1,0);
$pdf->Cell(65	,7,$data1['department_f2'],1,0);
$pdf->Cell(30	,7, 'Last Day:',1,0);//end of line
$pdf->Cell(65	,7,$data2['lastday_fr'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'First Name:',1,0);
$pdf->Cell(65	,7,$data['firstname_f1'],1,0);
$pdf->Cell(30	,7, 'Last Name:',1,0);//end of line
$pdf->Cell(65	,7,$data['lastname_f1'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'ID Number:',1,0);
$pdf->Cell(50	,7,$data['ic_passport_f1'],1,0);
$pdf->Cell(30	,7, 'Email:',1,0);//end of line
$pdf->Cell(80	,7,$data['emailc_f1'],1,0);

//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'Extension:',1,0);
$pdf->Cell(160	,7,$data2['extension_fe'],1,0);

//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'Position Title:',1,0);
$pdf->Cell(160	,7,$data1['designation_f2'],1,0);

if (isset($data2['officelocation_fr'])) {
    // $data2['officelocation_fr'] is not null
    // Place your code here to handle the non-null case
	//make a dummy empty cell as a vertical spacer
	$pdf->Cell(179	,7,'',0,1);//end of line

	$address = $data2['officelocation_fr'];
	$lineHeight = 10; // Adjust this value as needed
	$addressLines = explode("\n", $address);
	$lines = count($addressLines);

	// Calculate the required cell height based on the line count and line height
	$cellHeight = $lineHeight * $lines;

	$pdf->Cell(30, $cellHeight, 'Office Location:', 1, 0);
	$pdf->SetXY(40, $pdf->GetY());
	$pdf->MultiCell(160, $lineHeight, implode("\n", $addressLines), 1, 'L');

} else {
    // $data2['officelocation_fr'] is null
    // Place your code here to handle the null case
	//make a dummy empty cell as a vertical spacer
	$pdf->Cell(179	,7,'',0,1);//end of line

	$pdf->Cell(30	,7, 'Office Location:',1,0);//end of line
	$pdf->Cell(160	,7,$data2['officelocation_fr'],1,0);

	//make a dummy empty cell as a vertical spacer
	$pdf->Cell(179	,7,'',0,1);//end of line

}



$pdf->Cell(80	,7,'Is this user being replacing? If so, by whom?',1,0);
$pdf->Cell(110	,7,$data2['replacename_fr'],1,0);

//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->SetFont('Arial','b',10);

$pdf->Cell(190 ,10,'List of Seminary Owned Assets that were used with this position:',0,0,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

$pdf->SetFont('Arial','b',10);

$pdf->Cell(30	,7,'Asset',1,0);
$pdf->Cell(60	,7,'Asset Tag #',1,0);
$pdf->Cell(100	,7, 'Description',1,0);//end of line
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->SetFont('Arial','',10);

$pdf->Cell(30	,7,'Desktop',1,0);
$pdf->Cell(60	,7,$desktop_tag,1,0);
$pdf->Cell(100	,7,$desktop_desc,1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'Monitor(s)',1,0);
$pdf->Cell(60	,7,$monitor_tag,1,0);
$pdf->Cell(100	,7,$monitor_desc,1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'Desk Phone',1,0);
$pdf->Cell(60	,7,$desk_phone_tag,1,0);
$pdf->Cell(100	,7,$desk_phone_desc,1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'Laptop',1,0);
$pdf->Cell(60	,7,$laptop_tag,1,0);
$pdf->Cell(100	,7,$laptop_desc,1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'Cell Phone',1,0);
$pdf->Cell(60	,7,$cell_phone_tag,1,0);
$pdf->Cell(100	,7,$cell_phone_desc,1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'Tablet',1,0);
$pdf->Cell(60	,7,$tablet_tag,1,0);
$pdf->Cell(100	,7,$tablet_desc,1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'Printer',1,0);
$pdf->Cell(60	,7,$printer_tag,1,0);
$pdf->Cell(100	,7,$printer_desc,1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'Others',1,0);
$pdf->Cell(60	,7,$others_tag,1,0);
$pdf->Cell(100	,7,$others_desc,1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->SetFont('Arial','',10);

$pdf->Cell(65	,7,'Print Name of Authorizing Supervisor:',1,0);
$pdf->Cell(125	,7,$data2['authname_fe'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(65	,7,'Signature of Authorizing Supervisor:',1,0);
$pdf->Cell(125	,7,'',1,0);
$pdf->Image($authsign_fe_img,70, 203, 40, 0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(179	,7,'',0,1);//end of line
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->SetFont('Arial','B',10);

$pdf->Cell(179	,7,'For Office Use Only',0,0,'C');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

$pdf->SetFont('Arial','',10);

$pdf->Cell(30	,7,'Date Received:',1,0);
$pdf->Cell(160	,7,$data2['date_recieved_o'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(65	,7,'Asset Verified:',1,0);
$pdf->Cell(30	,7,'',1,0);
$pdf->Image($asset_verified_o_img,85, 226, 4, 0);
$pdf->Cell(30	,7, 'Date Verified:',1,0);//end of line
$pdf->Cell(65	,7,$data2['date_verified_o'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(65	,7,'Updated Inventory List:',1,0);
$pdf->Cell(30	,7,'',1,0);
$pdf->Image($update_inventory_list_o_img,85, 233, 4, 0);
$pdf->Cell(30	,7, 'Date Updated:',1,0);//end of line
$pdf->Cell(65	,7,$data2['date_updated_o'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line


$pdf->Cell(30	,7,'Signed off by:',1,0);
$pdf->Cell(160	,7,$data2['signed_off_by_o'],1,0);

//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'Signature:',1,0);
$pdf->Cell(160	,7,'',1,0);
$pdf->Image($sign_office_img,40, 263, 45, 0);

//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line


//$pdf->Output();
$pdf->Output('Asset Return Form.pdf', 'I');
?>
