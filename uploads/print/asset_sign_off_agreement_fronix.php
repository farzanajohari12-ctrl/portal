<?php
require('fpdf17/fpdf.php');
include ('../database/db.php');

$user = $_GET['user'];

$check = "check.png";

$query=mysqli_query($link,"SELECT * FROM form_1 JOIN signature ON form_1.user_id_f1=signature.user_id_s WHERE user_id_f1 = '$user'");
$data=mysqli_fetch_array($query);

$data_firstname = $data['firstname_f1'];
$data_lastname = $data['lastname_f1'];
$fullname = $data_firstname . ' ' . $data_lastname;

// $fname = $data['firstname_f1'];
// $sname = $data['lastname_f1'];
// $fullname = .$fname. .$sname.;

$select_sign_s = "SELECT * FROM signature WHERE user_id_s='$user' AND status='1' ORDER BY id_s DESC LIMIT 1";
$sql_sign_s = mysqli_query($link, $select_sign_s);
$row_sign_s= mysqli_fetch_assoc($sql_sign_s);

if($row_sign_s['user_id_s'] == $user){

    $logo = "../signatures/" . $row_sign_s['signature_name'];

}else{
	$logo = "blank_page.png";
}

$select_sign_a = "SELECT * FROM signature WHERE user_id_s='$user' AND status='2' ORDER BY id_s DESC LIMIT 1";
$sql_sign_a = mysqli_query($link, $select_sign_a);
$row_sign_a= mysqli_fetch_assoc($sql_sign_a);

if($row_sign_a['user_id_s'] == $user){

    $logo_a = "../signatures/" . $row_sign_a['signature_name'];

}else{
	$logo_a = "blank_page.png";
}

class PDF extends FPDF {
	function Header(){
		$this->SetFont('Arial','B',10);
		
		//dummy cell to put logo
		//$this->Cell(12,0,'',0,0);
		//is equivalent to:
		$this->Cell(12);
		
		//put logo
		$this->Image('fronix_logo.png',10,10,35);
		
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

		if($company['c_id'] == "1"){

		//width = 0 means the cell is extended up to the right margin

		// $this->Cell(0,10,'Fronix Sdn Bhd | For Internal Use Only',0,0,'R');
		
		}else{
			//width = 0 means the cell is extended up to the right margin
			
			// $this->Cell(0,10,'Intra Logyc Sdn Bhd | For Internal Use Only',0,0,'R');
			
		}
		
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
$pdf->Cell(190, 8,$company['c_name'],0,1,'C');

//set font to arial, bold, 12pt
// $pdf->SetFont('Arial','B',12);
// $pdf->Cell(190	,0,'PERSONAL DETAILS',0,1,'C');

//set font to arial, regular, 12pt
// $pdf->SetFont('Arial','',12);

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->SetFont('Arial','b',12);

$pdf->Cell(190 ,10,'ASSET SIGN OFF AGREEMENT',1,0,'C');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,15,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'1. I undertake to use the asset only for the business and work of FRONIX SDN BHD and shall not use it for any unlawful',0,1,'L');
$pdf->Cell(10,5,' or prohibited purpose.',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,2,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'2. I undertake not to load/ use any unauthorized data (movies, songs, portable games, portable software, etc.) during use',0,1,'L');
$pdf->Cell(10,5,'of the asset.',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,2,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'3. I undertake to take proper and reasonable care of the asset at all the times, shall not misuse the same and take all ',0,1,'L');
$pdf->Cell(10,5,'necessary and adequate safeguard to protect the asset of FRONIX SDN BHD.',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,2,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'4.	I agree that the asset shall be the property of FRONIX SDN BHD at all times and that I will not have any right, FRONIX   ',0,1,'L');
$pdf->Cell(10,5,'SDN BHD or interest in the said asset except using such asset during my employment with FRONIX SDN BHD or for such ',0,1,'L');
$pdf->Cell(10,5,'duration as may be decided by FRONIX SDN BHD. Provided that FRONIX SDN BHD will have the right to take back the  ',0,1,'L');
$pdf->Cell(10,5,'asset at any time it deems fit without assigning any reason for the same. ',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,2,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'5.	I agree, in case of a loss of the laptop, the employee-user has to immediately report the loss, with all the relevant ',0,1,'L');
$pdf->Cell(10,5,'Information relating to the loss, to the relevant HR & IT Head. ',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,2,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'6.	I agree, in case of the loss of laptop - be it on, or off Company premises, due to negligence of the employee- user, the ',0,1,'L');
$pdf->Cell(10,5,'company will recover the cost of the laptop from the employee- user (current market value). It is the companys .',0,1,'L');
$pdf->Cell(10,5,'discretion to impose further penalties on account of loss of sensitive company information ',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,2,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'7.	I agree to submit myself to random audit by FRONIX SDN BHD, to check the physical presence as well as the functional ',0,1,'L');
$pdf->Cell(10,5,'usability of the asset.',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,2,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'8.	I undertake to maintain the secrecy and the confidentiality, at all times, with respect to all the data and information ',0,1,'L');
$pdf->Cell(10,5,'relating to FRONIX SDN BHD and or used in relation to my employment with FRONIX SDN BHD, contained in the asset, ',0,1,'L');
$pdf->Cell(10,5,'whether past, present or future, in whatever form. I shall not delete any data from the asset or official email.  ',0,1,'L');


//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,2,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'9.	I understand that I should not exchange my laptop with any other employee within the organization.  ',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,2,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'10.	I understand that I cannot format, install, or change any settings of the given laptop unless the necessary approvals   ',0,1,'L');
$pdf->Cell(190,5,'are taken.',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,2,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'11.	I agree to defend and indemnify FRONIX SDN BHD against, and hold FRONIX SDN BHD harmless from, all claims, ',0,1,'L');
$pdf->Cell(190,5,'damages and losses, and expenses of any kind arising from or connected with the use of asset.',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,2,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'12.	In case of my leaving the employment or being terminated for any reason, I will hand over the asset to FRONIX SDN ',0,1,'L');
$pdf->Cell(190,5,'BHD to the IT Administrator (or HR in case of Administrator absence) in good condition before leaving the office premises ',0,1,'L');
$pdf->Cell(190,5,'failing which FRONIX SDN BHD is authorized to file legal action or penalty against me.',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,2,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'13.	The equipment will always remain FRONIX SDN BHDs property.',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,4,'',0,1);//end of line


$pdf->SetFont('Arial','',10);
$pdf->Cell(190,3,'The term of this agreement will be enforced till the last day of working in the organization',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,3,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Image($check,10, 222, 4, 0);
$pdf->Cell(190,3,' 				I have received all the above stated items and I am satisfied with their working condition.',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,3,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Image($check,10, 227, 4, 0);
$pdf->Cell(190,3,'				I, acknowledge that I have read and understood the terms and conditions of this agreement and further agree to abide',0,1,'L');
$pdf->Cell(190,5,' by all the terms and conditions set forth herein:',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->SetFont('Arial','',8);

$pdf->Cell(30	,7,'Name:',1,0);
$pdf->Cell(65	,7,$fullname,1,0);
$pdf->Cell(30	,7, 'IC Number:',1,0);//end of line
$pdf->Cell(65	,7,$data['ic_passport_f1'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'Sign:',1,0);
$pdf->Cell(65	,7,'',1,0);
$pdf->Image($logo,40, 248, 38, 0);
$pdf->Cell(30	,7, 'Date:',1,0);//end of line
$pdf->Cell(65	,7,$row_sign_s['date_sign'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(190,5,'Manager / HR :',0,1,'L');
// $pdf->Cell(189	,5,'',0,1);//end of line

$pdf->Cell(30	,7,'Name:',1,0);
$pdf->Cell(65	,7,$row_sign_a['ap_name_f2'],1,0);
$pdf->Cell(30	,7, 'IC Number:',1,0);//end of line
$pdf->Cell(65	,7,$row_sign_a['ap_ic_f2'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line

$pdf->Cell(30	,7,'Sign:',1,0);
$pdf->Cell(65	,7,'',1,0);
$pdf->Image($logo_a,40, 268, 38, 0);
$pdf->Cell(30	,7, 'Date:',1,0);//end of line
$pdf->Cell(65	,7,$row_sign_a['date_sign'],1,0);
//make a dummy empty cell as a vertical spacer
$pdf->Cell(179	,7,'',0,1);//end of line




//$pdf->Output();
$pdf->Output('Asset Sign Off Agreement.pdf', 'I');
?>


