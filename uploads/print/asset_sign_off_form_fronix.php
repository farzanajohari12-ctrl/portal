<?php
require('fpdf17/fpdf.php');
include ('../database/db.php');

$user = $_GET['user'];

$today = date("d/m/Y"); 

############# select form 1 ######################################
$query=mysqli_query($link,"SELECT * FROM form_1 WHERE user_id_f1 = '$user'");
$data=mysqli_fetch_array($query);

$data_firstname = $data['firstname_f1'];
$data_lastname = $data['lastname_f1'];
$fullname = $data_firstname . ' ' . $data_lastname;

#####################################################

#################### select form 2 #################################
$query1=mysqli_query($link,"SELECT * FROM form_2 WHERE user_id_f2 = '$user'");
$data1=mysqli_fetch_array($query1);

$date_f2 = $data1['datesignoff_f2'];
$date_f2_a = date("d/m/Y", strtotime($date_f2) );

#######################################################

################ select company asset ###############################
// $other_asset=mysqli_query($link,"SELECT * FROM form_2 JOIN company_asset ON form_2.others_f2=company_asset.id_asset WHERE user_id_f2a = '$user'");
// $other_assetss=mysqli_fetch_array($other_asset);
#######################################################



############ date of birth #########################################
$var = $data['dob_f1'];
$datec = date("d M Y", strtotime($var) );
################################

################# company name ###########################
$queryc=mysqli_query($link,"SELECT * FROM register JOIN company ON register.company_id=company.c_id WHERE user_id = '24'");
$company=mysqli_fetch_array($queryc);
###############################

################### sign user ##########################
$select_sign_s = "SELECT * FROM signature WHERE user_id_s='$user' AND status='1' ORDER BY id_s DESC LIMIT 1";
$sql_sign_s = mysqli_query($link, $select_sign_s);
$row_sign_s= mysqli_fetch_assoc($sql_sign_s);

if($row_sign_s['user_id_s'] == $user){

    $logo = $domainURL . "signatures/" . $row_sign_s['signature_name'];

}else{
	$logo = $domainURL . "signatures/blank_page.png";
}
#####################################

################ sign issued by ####################
$select_sign_ib = "SELECT * FROM signature WHERE user_id_s='$user' AND status='3' ORDER BY id_s DESC LIMIT 1";
$sql_sign_ib = mysqli_query($link, $select_sign_ib);
$row_sign_ib= mysqli_fetch_assoc($sql_sign_ib);

if($row_sign_ib['user_id_s'] == $user){

    $logo_ib = $domainURL . "signatures/" . $row_sign_ib['signature_name'];

}else{
	$logo_ib = $domainURL . "signatures/blank_page.png";
}
##################################################

################ sign approved by ####################
$select_sign_ab = "SELECT * FROM signature WHERE user_id_s='$user' AND status='2' ORDER BY id_s DESC LIMIT 1";
$sql_sign_ab = mysqli_query($link, $select_sign_ab);
$row_sign_ab= mysqli_fetch_assoc($sql_sign_ab);

if($row_sign_ab['user_id_s'] == $user){

    $logo_ab = $domainURL . "signatures/" . $row_sign_ab['signature_name'];

}else{
	$logo_ab= $domainURL . "signatures/blank_page.png";
}
##################################################


class PDF extends FPDF {
	function Header(){
		$this->SetFont('Arial','B',15);
		
		//dummy cell to put logo
		//$this->Cell(12,0,'',0,0);
		//is equivalent to:
		$this->Cell(12);
		
		//put logo
		$this->Image('fronix_logo.png',10,10,30);
		
		// $this->Cell(100,10,'Student Scoring Report',0,1);
		
		//dummy cell to give line spacing
		//$this->Cell(0,5,'',0,1);
		//is equivalent to:
		$this->Ln(5);
		
	}
	function Footer(){
		
		//Go to 1.5 cm from bottom
		$this->SetY(-15);
				
		$this->SetFont('Arial','',8);

		

		//width = 0 means the cell is extended up to the right margin

		$this->Cell(0,10,'Fronix Sdn Bhd | For Internal Use Only',0,0,'R');
		
		
		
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
$pdf->Cell(190, 20,'FRONIX SDN BHD',0,1,'C');

//set font to arial, bold, 12pt
// $pdf->SetFont('Arial','B',12);
// $pdf->Cell(190	,0,'PERSONAL DETAILS',0,1,'C');

//set font to arial, regular, 12pt
// $pdf->SetFont('Arial','',12);

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->SetFont('Arial','b',12);

$pdf->Cell(190 ,10,'ASSET SIGN OFF FORM',1,0,'C');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

$pdf->SetFont('Arial','',8);

$pdf->Cell(20	,7,'DATE:',1,0);
$pdf->Cell(170	,7,$date_f2_a,1,0,'L');//end of line

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,7,'',0,1);//end of line

$pdf->SetFont('Arial','b',10);

$pdf->Cell(190 ,10,'GENERAL DETAILS',1,0,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

$pdf->SetFont('Arial','',8);

$pdf->Cell(30	,7,'EMPLOYEE:',1,0);
$pdf->Cell(65	,7,$fullname,1,0);
$pdf->Cell(30	,7, 'PHONE:',1,0);//end of line
$pdf->Cell(65	,7,$data['hp_f1'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'IC NUMBER:',1,0);
$pdf->Cell(65	,7,$data['ic_passport_f1'],1,0);
$pdf->Cell(30	,7, 'DESIGNATION:',1,0);//end of line
$pdf->Cell(65	,7,$data1['designation_f2'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'DEPARTMENT:',1,0);
$pdf->Cell(65	,7,$data1['department_f2'],1,0);
$pdf->Cell(30	,7, 'EMAIL:',1,0);//end of line
$pdf->Cell(65	,7,$data['emailc_f1'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->SetFont('Arial','b',10);

$pdf->Cell(190 ,10,'ASSET DETAILS',1,0,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

$pdf->SetFont('Arial','',8);

$pdf->Cell(30	,7,'ASSET # :',1,0);
$pdf->Cell(65	,7,$data1['assetno_f2'],1,0);
$pdf->Cell(30	,7, 'MODEL # :',1,0);//end of line
$pdf->Cell(65	,7,$data1['model_f2'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'SERIAL # :',1,0);
$pdf->Cell(65	,7,$data1['serial_f2'],1,0);
$pdf->Cell(30	,7, 'BRAND:',1,0);//end of line
$pdf->Cell(65	,7,$data1['brand_f2'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'PROCESSOR:',1,0);
$pdf->Cell(160	,7,$data1['processor_f2'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'OS:',1,0);
$pdf->Cell(35	,7,$data1['os_f2'],1,0);
$pdf->Cell(27	,7, 'HD SPACE:',1,0);//end of line
$pdf->Cell(35	,7,$data1['hd_space_f2'],1,0);
$pdf->Cell(27	,7, 'MEMORY:',1,0);//end of line
$pdf->Cell(36	,7,$data1['memory_f2'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'SOFTWARE:',1,0);
$pdf->Cell(160	,7,$data1['software_f2'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->SetFont('Arial','',8);

$pdf->Cell(30	,7,'TOOLS & UTILITIES:',1,0);
$pdf->Cell(160	,7,$data1['tnu_f2'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->SetFont('Arial','',8);

$pdf->Cell(30	,7,'OTHERS:',1,0);
$pdf->Cell(160	,7,$data1['others_f2'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'REMARKS:',1,0);
$pdf->Cell(160	,7,$data1['remarks_f2'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->SetFont('Arial','b',10);

$pdf->Cell(190 ,10,'SETTINGS',1,0,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,10,'',0,1);//end of line

$pdf->SetFont('Arial','',8);

$pdf->Cell(30	,7,'DOMAIN USER:',1,0);
$pdf->Cell(160	,7,$data1['domain_user_f2'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'LAN MAC ID:',1,0);
$pdf->Cell(160	,7,$data1['lan_mac_id_f2'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'WIFI MAC ID:',1,0);
$pdf->Cell(160	,7,$data1['wifi_mac_id_f2'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->SetFont('Arial','b',10);

$pdf->Cell(190 ,10,'ISSUED BY',1,0,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,10,'',0,1);//end of line

$pdf->SetFont('Arial','',8);

$pdf->Cell(30	,7,'NAME:',1,0);
$pdf->Cell(65	,7,$row_sign_ib['ib_name_f2'],1,0);
$pdf->Cell(30	,7, 'DESIGNATION:',1,0);//end of line
$pdf->Cell(65	,7,$row_sign_ib['ib_d_f2'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'DATE:',1,0);
$pdf->Cell(65	,7,$row_sign_ib['date_sign'],1,0);
$pdf->Cell(30	,7, 'SIGN:',1,0);//end of line
$pdf->Cell(65	,7,'',1,0);
$pdf->Image($logo_ib,133, 201, 38, 0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->SetFont('Arial','b',10);

$pdf->Cell(190 ,10,'APPROVED BY',1,0,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

$pdf->SetFont('Arial','',8);

$pdf->Cell(30	,7,'NAME:',1,0);
$pdf->Cell(65	,7,$row_sign_ab['ap_name_f2'],1,0);
$pdf->Cell(30	,7, 'DESIGNATION:',1,0);//end of line
$pdf->Cell(65	,7,$row_sign_ab['ap_d_f2'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'DATE:',1,0);
$pdf->Cell(65	,7,$row_sign_ab['date_sign'],1,0);
$pdf->Cell(30	,7, 'SIGN:',1,0);//end of line
$pdf->Cell(65	,7,'',1,0);
$pdf->Image($logo_ab,130, 227, 38, 0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'REMARKS:',1,0);
$pdf->Cell(160	,7,$row_sign_ab['ap_remarks_f2'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->SetFont('Arial','b',10);

$pdf->Cell(190 ,10,'ACKNOWLEDGMENT',1,0,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,10,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190	,8,'I have received all the above stated items and I am satisfied with their working condition. :',1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(190	,8,'',0,1);//end of line

$pdf->SetFont('Arial','',8);

$pdf->Cell(30	,7,'NAME:',1,0);
$pdf->Cell(160	,7,$fullname,1,0);
// $pdf->Cell(30	,7, 'SIGN:',1,0);//end of line
// $pdf->Cell(65	,7,'',1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'SIGNATURE:',1,0);
$pdf->Cell(65	,7,'',1,0);
$pdf->Image($logo,40, 266, 38, 0);
$pdf->Cell(30	,7, 'RECEIVED DATE:',1,0);//end of line
$pdf->Cell(65	,7,$today,1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line












// $pdf->Output();
$pdf->Output('Asset Sign Off Form.pdf', 'I');
?>
