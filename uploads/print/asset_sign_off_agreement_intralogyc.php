<?php
require('fpdf17/fpdf.php');
include ('../database/db.php');

$user = $_GET['user'];

$query=mysqli_query($link,"SELECT * FROM form_1 JOIN signature ON form_1.user_id_f1=signature.user_id_s WHERE user_id_f1 = '$user'");
$data=mysqli_fetch_array($query);

$data_firstname = $data['firstname_f1'];
$data_lastname = $data['lastname_f1'];
$fullname = $data_firstname . ' ' . $data_lastname;

$select_sign_s = "SELECT * FROM signature WHERE user_id_s='$user' AND status='1' ORDER BY id_s DESC LIMIT 1";
$sql_sign_s = mysqli_query($link, $select_sign_s);
$row_sign_s= mysqli_fetch_assoc($sql_sign_s);

if($row_sign_s['user_id_s'] == $user){

    $logo = "../signatures/" . $row_sign_s['signature_name'];

}else{
	$logo = "../signatures/blank_page.png";
}

$select_sign_a = "SELECT * FROM signature WHERE user_id_s='$user' AND status='2' ORDER BY id_s DESC LIMIT 1";
$sql_sign_a = mysqli_query($link, $select_sign_a);
$row_sign_a= mysqli_fetch_assoc($sql_sign_a);

if($row_sign_a['user_id_s'] == $user){

    $logo_a = "../signatures/" . $row_sign_a['signature_name'];

}else{
	$logo_a = "../signatures/blank_page.png";
}

$check = "check.png";

class PDF extends FPDF {
	function Header(){
		$this->SetFont('Arial','B',10);
		
		//dummy cell to put logo
		//$this->Cell(12,0,'',0,0);
		//is equivalent to:
		$this->Cell(12);
		
		//put logo
		$this->Image('intralogyc.png',10,10,20);
		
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

		// $this->Cell(0,10,'INTRA LOGYC Sdn Bhd | For Internal Use Only',0,0,'R');
		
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
$pdf->Cell(190,5,'1. I undertake to use the asset only for the business and work of INTRA LOGYC SDN BHD and shall not use it for any ',0,1,'L');
$pdf->Cell(10,5,' unlawful or prohibited purpose.',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,2,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'2. I undertake not to load/ use any unauthorized data (movies, songs, portable games, portable software, etc.) during use',0,1,'L');
$pdf->Cell(10,5,'of the asset.',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,2,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'3. I undertake to take proper and reasonable care of the asset at all the times, shall not misuse the same and take all ',0,1,'L');
$pdf->Cell(10,5,'necessary and adequate safeguard to protect the asset of INTRA LOGYC SDN BHD.',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,2,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'4.	I agree that the asset shall be the property of INTRA LOGYC SDN BHD at all times and that I will not have any right,    ',0,1,'L');
$pdf->Cell(10,5,'INTRA LOGYC SDN BHD or interest in the said asset except using such asset during my employment with INTRA LOGYC  ',0,1,'L');
$pdf->Cell(10,5,'SDN BHD or for such duration as may be decided by INTRA LOGYC SDN BHD. Provided that INTRA LOGYC SDN BHD   ',0,1,'L');
$pdf->Cell(10,5,'will have the right to take back the asset at any time it deems fit without assigning any reason for the same. ',0,1,'L');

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
$pdf->Cell(190,5,'7.	I agree to submit myself to random audit by INTRA LOGYC SDN BHD, to check the physical presence as well as  ',0,1,'L');
$pdf->Cell(10,5,'the functional usability of the asset.',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,2,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'8.	I undertake to maintain the secrecy and the confidentiality, at all times, with respect to all the data and information ',0,1,'L');
$pdf->Cell(10,5,'relating to INTRA LOGYC SDN BHD and or used in relation to my employment with INTRA LOGYC SDN BHD, contained',0,1,'L');
$pdf->Cell(10,5,' in , the asset whether past, present or future, in whatever form. I shall not delete any data from the asset or official email.  ',0,1,'L');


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
$pdf->Cell(190,5,'11.	I agree to defend and indemnify INTRA LOGYC SDN BHD against, and hold INTRA LOGYC SDN BHD harmless from, ',0,1,'L');
$pdf->Cell(190,5,' all claims, damages and losses, and expenses of any kind arising from or connected with the use of asset.',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,2,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'12.	In case of my leaving the employment or being terminated for any reason, I will hand over the asset to INTRA LOGYC  ',0,1,'L');
$pdf->Cell(190,5,'SDN BHD to the IT Administrator (or HR in case of Administrator absence) in good condition before leaving the office  ',0,1,'L');
$pdf->Cell(190,5,'premises failing which INTRA LOGYC SDN BHD is authorized to file legal action or penalty against me.',0,1,'L');

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,2,'',0,1);//end of line

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'13.	The equipment will always remain INTRA LOGYC SDN BHDs property.',0,1,'L');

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
$pdf->Image($logo,40, 246, 38, 0);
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



// $pdf->AddPage();
// Insert a logo in the top-left corner at 300 dpi

// Insert a dynamic image from a URL
// $pdf->Image('http://chart.googleapis.com/chart?cht=p3&chd=t:60,40&chs=250x100&chl=Hello|World', 60, 30, 90, 0, 'PNG');
// $pdf->Output();
$pdf->Output('Asset Sign Off Agreement.pdf', 'I');
?>


