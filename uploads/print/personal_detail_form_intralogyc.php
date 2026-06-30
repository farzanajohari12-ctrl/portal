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

if($data['religion_f1'] == 'Other'){
	$input_religion = $data['other_religion_f1'];
}else{
	$input_religion = $data['religion_f1'];
}

if($data['relationship_f1'] == 'Other'){
	$input_relationship = $data['other_relationship_f1'];
}else{
	$input_relationship = $data['relationship_f1'];
}


$queryc=mysqli_query($link,"SELECT * FROM register JOIN company ON register.company_id=company.c_id WHERE user_id = '24'");
$company=mysqli_fetch_array($queryc);

$company_img=mysqli_query($link,"SELECT * FROM user WHERE form_userid = '$user'");
$row=mysqli_fetch_array($company_img);

$c_id = $row['companyidd']; 

class PDF extends FPDF {
	function Header(){
		global $pdf;
		$this->SetFont('Arial','B',15);
		
		// Ensure a fixed header size on the first page
		$headerHeight = 10; // You can adjust this value as needed
		if ($pdf->PageNo() == 1) {
			// Dummy cell to put logo
			$pdf->Cell(12);
			
			// Put logo
			$pdf->Image('intralogyc.png', 10, 10, 30);
			
			// Ensure the header doesn't overlap with the content
			$this->SetY($headerHeight);
			
			// If you want to add a line below the header, you can use this code
			// $this->Line(10, $headerHeight, 200, $headerHeight); // Adjust the coordinates as needed
			
			// Add any other header content here
			$pdf->Cell(0, $headerHeight, '', 0, 1, 'C');
		}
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
$pdf->Cell(190	,0,'PERSONAL DETAILS',0,1,'C');

//set font to arial, regular, 12pt
$pdf->SetFont('Arial','',12);

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->SetFont('Arial','',12);

$pdf->Cell(60	,10,'Staff Id',1,0);
$pdf->Cell(130	,10,$data['staffid_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Full Name',1,0);
$pdf->Cell(130	,10,$fullname,1,1,'L');//end of line
// $pdf->Cell(65	,10,$data['lastname_f1'],1,0,'L');//end of line

//make a dummy empty cell as a vertical spacer
// $pdf->Cell(189	,10,'',0,1);//end of line

$pdf->Cell(60	,10,'IC / Passport',1,0);
$pdf->Cell(130	,10,$data['ic_passport_f1'],1,1,'L');//end of line

$address = $data['address_f1'];
$lineHeight = 10; // Adjust this value as needed
$addressLines = explode("\n", $address);
$lines = count($addressLines);

// Calculate the required cell height based on the line count and line height
$cellHeight = $lineHeight * $lines;

$pdf->Cell(60, $cellHeight, 'Address', 1, 0);
$pdf->SetXY(70, $pdf->GetY());
$pdf->MultiCell(130, $lineHeight, implode("\n", $addressLines), 1, 'L');


// Reset the font size to the original
$pdf->SetFont('Arial', '', $originalFontSize);

$pdf->Cell(60	,10,'Contact Numbers',1,0);
$pdf->Cell(17	,10,'HOME#',1,0);
$pdf->Cell(48	,10, $data['hphome_f1'],1,0);//end of line
$pdf->Cell(17	,10,'HP#',1,0);
$pdf->Cell(48	,10,$data['hp_f1'],1,0,'L');//end of line

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

$pdf->Cell(60	,10,'Email Address (Personal)',1,0);
$pdf->Cell(130	,10,$data['emailp_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Email Address (Company)',1,0);
$pdf->Cell(130	,10,$data['emailc_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Gender',1,0);
$pdf->Cell(130	,10,$data['gender_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Age',1,0);
$pdf->Cell(130	,10,$data['age_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'DOB',1,0);
$pdf->Cell(130	,10,$datec,1,1,'L');//end of line

$pdf->Cell(60	,10,'Nationality',1,0);
$pdf->Cell(130	,10,$data['nationality_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Place Of Birth',1,0);
$pdf->Cell(130	,10,$data['pob_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Race',1,0);
$pdf->Cell(130	,10,$data['race_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Religion',1,0);
$pdf->Cell(130	,10,$input_religion,1,1,'L');//end of line

$pdf->Cell(60	,10,'Marital Status',1,0);
$pdf->Cell(130	,10,$data['status_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Vehicle No',1,0);
$pdf->Cell(130	,10,$data['vehicle_no_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Vehicle Type',1,0);
$pdf->Cell(130	,10,$data['vehicle_type_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Home-Work Distance',1,0);
$pdf->Cell(130	,10,$data['hwd_f1'],1,1,'L');//end of line

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

//set font to arial, bold, 12pt
$pdf->SetFont('Arial','B',12);

$pdf->Cell(130	,0,'DEPENDANT',0,0);

//set font to arial, regular, 12pt
$pdf->SetFont('Arial','',12);

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->SetFont('Arial','',12);

$pdf->Cell(60	,10,'Spouse Name',1,0);
$pdf->Cell(130	,10,$data['sn_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Spouse Identification No',1,0);
$pdf->Cell(130	,10,$data['sin_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Number of Children',1,0);
$pdf->Cell(130	,10,$data['noc_f1'],1,1,'L');//end of line

//make a dummy empty cell as a vertical spacer
// $pdf->Cell(189	,10,'',0,1);//end of line

// $pdf->AddPage();

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

// //set font to arial, bold, 14pt
// $pdf->SetFont('Arial','',12);

//set font to arial, bold, 14pt
// $pdf->SetFont('Arial','',14);
// $pdf->Cell(190, 25,$company['c_name'],0,1,'C');

//set font to arial, bold, 12pt
$pdf->SetFont('Arial','B',12);

$pdf->Cell(130	,0,'EDUCATION',0,0);

//set font to arial, regular, 12pt
$pdf->SetFont('Arial','',12);

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->SetFont('Arial','',12);

$pdf->Cell(60	,10,'Certificate Level',1,0);
$pdf->Cell(130	,10,$data['cl_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Field Of Study',1,0);
$pdf->Cell(130	,10,$data['fos_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'School',1,0);
$pdf->Cell(130	,10,$data['school_f1'],1,1,'L');//end of line

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

//set font to arial, bold, 12pt
$pdf->SetFont('Arial','B',12);

$pdf->Cell(130	,0,'EMERGENCY CONTACT',0,0);

//set font to arial, regular, 12pt
$pdf->SetFont('Arial','',12);

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->SetFont('Arial','',12);

$pdf->Cell(60	,10,'Contact Name',1,0);
$pdf->Cell(130	,10,$data['contact_name_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Contact Number',1,0);
$pdf->Cell(130	,10,$data['contact_number_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Relationship',1,0);
$pdf->Cell(130	,10,$input_relationship,1,1,'L');//end of line

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

//set font to arial, bold, 12pt
$pdf->SetFont('Arial','B',12);

$pdf->Cell(130	,0,'BANK DETAILS',0,0);

//set font to arial, regular, 12pt
$pdf->SetFont('Arial','',12);

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->SetFont('Arial','',12);

$pdf->Cell(60	,10,'Name of Bank',1,0);
$pdf->Cell(130	,10,$data['bank_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Account Name',1,0);
$pdf->Cell(130	,10,$data['acc_name_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Account Number',1,0);
$pdf->Cell(130	,10,$data['acc_no_f1'],1,1,'L');//end of line

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

//set font to arial, bold, 12pt
$pdf->SetFont('Arial','B',12);

$pdf->Cell(130	,0,'EPF FUND DETAILS',0,0);

//set font to arial, regular, 12pt
$pdf->SetFont('Arial','',12);

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->SetFont('Arial','',12);

$pdf->Cell(60	,10,'Account Name',1,0);
$pdf->Cell(130	,10,$data['epf_name_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Member Number',1,0);
$pdf->Cell(130	,10,$data['epf_num_f1'],1,1,'L');//end of line

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

//set font to arial, bold, 12pt
$pdf->SetFont('Arial','B',12);

$pdf->Cell(130	,0,'SOCSO DETAILS',0,0);

//set font to arial, regular, 12pt
$pdf->SetFont('Arial','',12);

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->SetFont('Arial','',12);

$pdf->Cell(60	,10,'Account Name',1,0);
$pdf->Cell(130	,10,$data['socso_name_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Member Number',1,0);
$pdf->Cell(130	,10,$data['socso_num_f1'],1,1,'L');//end of line

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,10,'',0,1);//end of line

//set font to arial, bold, 12pt
$pdf->SetFont('Arial','B',12);

$pdf->Cell(130	,0,'TAX DETAILS',0,0);

//set font to arial, regular, 12pt
$pdf->SetFont('Arial','',12);

//make a dummy empty cell as a vertical spacer
$pdf->Cell(189	,5,'',0,1);//end of line

$pdf->SetFont('Arial','',12);

$pdf->Cell(60	,10,'Account Name',1,0);
$pdf->Cell(130	,10,$data['tax_name_f1'],1,1,'L');//end of line

$pdf->Cell(60	,10,'Member Number',1,0);
$pdf->Cell(130	,10,$data['tax_num_f1'],1,1,'L');//end of line


// $pdf->Output();
$pdf->Output('Personal Detail Form.pdf', 'I');
?>
