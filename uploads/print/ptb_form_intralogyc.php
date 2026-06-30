<?php
require('fpdf17/fpdf.php');
include ('../database/db.php');

$user = $_GET['user'];

$query=mysqli_query($link,"SELECT * FROM form_1 WHERE user_id_f1 = '$user'");
$data=mysqli_fetch_array($query);

$data_firstname = $data['firstname_f1'];
$data_lastname = $data['lastname_f1'];
$fullname = $data_firstname . ' ' . $data_lastname;

$var = $data['dob_f1'];
$datec = date("d M Y", strtotime($var) );

$queryptb=mysqli_query($link,"SELECT * FROM form_ptb WHERE form_ptb_userid = '$user'");
$dataptb=mysqli_fetch_array($queryptb);

$queryc=mysqli_query($link,"SELECT * FROM register JOIN company ON register.company_id=company.c_id WHERE user_id = '24'");
$company=mysqli_fetch_array($queryc);

$company_img=mysqli_query($link,"SELECT * FROM user WHERE form_userid = '$user'");
$row=mysqli_fetch_array($company_img);

$c_id = $row['companyidd']; 

class PDF extends FPDF {
	function Header(){
		$this->SetFont('Arial','B',15);
		
		//dummy cell to put logo
		//$this->Cell(12,0,'',0,0);
		//is equivalent to:
		$this->Cell(12);
	

		//put logo
		$this->Image('intralogyc.png',10,10,30);
		// if($c_id == '1'){
		// 	$this->Image('fronix_logo.png',10,10,30);

		// }else if($c_id == '2'){
		// 	$this->Image('intralogyc.png',10,10,30);
		// }
		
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
			$this->Cell(0,0,'__________________________________________________________________________________________________________________________',0,0,'C');
			$this->Cell(189	,0,'',0,1);//end of line
			$this->Cell(0,10,'Intra Logyc Sdn Bhd | Unit F-69-2, Zenith Corporate Park, Jalan SS 7/26, Kelana Jaya, 47301 Petaling Jaya, Selangor, Malaysia.',0,0,'C');
			$this->Cell(189	,5,'',0,1);//end of line
			$this->Cell(0,10,'Tel: +603 7802 8472 | Helpline: +60 12 757 6654| Email. support@intralogyc.com.my | Web. www.intralogyc.com ',0,0,'C');
		
		
		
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
$pdf->Cell(190, 20,'INTRALOGYC SDN BHD',0,1,'C');

//set font to arial, bold, 12pt
$pdf->SetFont('Arial','B',12);
$pdf->Cell(190	,0,'PTB FORM',0,1,'C');

//set font to arial, regular, 12pt
$pdf->SetFont('Arial','',12);

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

$pdf->SetFont('Arial','',12);

$pdf->Cell(60	,10,'Year:',1,0);
$pdf->Cell(130	,10,$dataptb['ptb_year'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Employee Name:',1,0);
$pdf->Cell(130	,10,$fullname,1,1,'L');//end of line
// $pdf->Cell(65	,10,$data['lastname_f1'],1,0,'L');//end of line

$pdf->Cell(60	,10,'EPF Number:',1,0);
$pdf->Cell(130	,10,$data['epf_num_f1'],1,1,'L');//end of line
// $pdf->Cell(65	,10,$data['lastname_f1'],1,0,'L');//end of line


//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

//set font to arial, bold, 12pt
$pdf->SetFont('Arial','U',12);

$pdf->Cell(130	,0,'From Jan till the last drawn salary',0,0);

//set font to arial, regular, 12pt
$pdf->SetFont('Arial','',12);

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->SetFont('Arial','',12);

$pdf->Cell(110	,10,'Total gross taxable salary/remuneration received: ',1,0);
$pdf->Cell(80	,10,$dataptb['Total_gross_taxable_salary'],1,1,'L');//end of line

$pdf->Cell(110	,10,'Total EPF (Employees portion) Contributed:',1,0);
$pdf->Cell(80	,10,$dataptb['Total_EPF'],1,1,'L');//end of line

$pdf->Cell(110	,10,'Total PCB deducted: ',1,0);
$pdf->Cell(80	,10,$dataptb['Total_PCB'],1,1,'L');//end of line

$pdf->Cell(110	,10,'Total Zakat Paid (if any): ',1,0);
$pdf->Cell(80	,10,$dataptb['Total_Zakat_Paid'],1,1,'L');//end of line


//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

//set font to arial, bold, 12pt
$pdf->SetFont('Arial','B',12);


// $pdf->Output();
$pdf->Output('PTB Form.pdf', 'I');
?>
