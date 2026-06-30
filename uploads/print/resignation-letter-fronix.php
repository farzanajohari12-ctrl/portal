<?php
require('fpdf17/fpdf.php');
include ('../database/db.php');

//A4 width : 219mm
//default margin : 10mm each side
//writable horizontal : 219-(10*2)=189mm
$user = $_GET['user'];

$queryf1=mysqli_query($link,"SELECT * FROM form_1 WHERE user_id_f1='$user'");
$dataf1= mysqli_fetch_assoc($queryf1);
$firstname = $dataf1['firstname_f1'];
$lastname = $dataf1['lastname_f1'];
$fullname = $firstname. ' ' .$lastname;
$fullnames = '(' .$firstname. ' ' .$lastname . ')';

$queryletter=mysqli_query($link,"SELECT * FROM resignation_letter WHERE useridform_rl='$user'");
$dataletter= mysqli_fetch_assoc($queryletter);

$querycompany=mysqli_query($link,"SELECT * FROM user JOIN company ON user.companyidd=company.c_id WHERE form_userid='$user' AND companyidd='1'");
$datacompany= mysqli_fetch_assoc($querycompany);

$select_sign_a = "SELECT * FROM signature WHERE user_id_s='$user' AND status='1' ORDER BY id_s DESC LIMIT 1";
$sql_sign_a = mysqli_query($link, $select_sign_a);
$row_sign_a= mysqli_fetch_assoc($sql_sign_a);

if($row_sign_a['user_id_s'] == $user){

    $logo_a = "../signatures/" . $row_sign_a['signature_name'];

}else{
	$logo_a = "blank_page.png";
}

class PDF extends FPDF {
	// function Header(){
	// 	$this->SetFont('Arial','B',10);
		
	// 	//dummy cell to put logo
	// 	//$this->Cell(12,0,'',0,'L');
	// 	//is equivalent to:
	// 	$this->Cell(12);
		
	// 	//put logo
	// 	$this->Image('fronix_logo.png',10,10,35);
		
	// 	// $this->Cell(100,10,'Student Scoring Report',0,1);
		
	// 	//dummy cell to give line spacing
	// 	//$this->Cell(0,5,'',0,1);
	// 	//is equivalent to:
	// 	$this->Ln(5);
		
	// }
	function Footer(){
		
		//Go to 1.5 cm from bottom
		$this->SetY(-15);
				
		$this->SetFont('Arial','',8);

		if($company['c_id'] == "1"){

		//width = 0 means the cell is extended up to the right margin

		// $this->Cell(0,10,'Fronix Sdn Bhd | For Internal Use Only',0,'L','R');
		
		}else{
			//width = 0 means the cell is extended up to the right margin
			
			// $this->Cell(0,10,'Intra Logyc Sdn Bhd | For Internal Use Only',0,'L','R');
			
		}
		
	}

    function ChapterBody($content) {
        $this->SetFont('Arial', '', 12);
        $this->MultiCell(0, 10, $content);
    }

    function ImageBasedOnTextLength($text, $imagePath) {
        $textLength = strlen($text);
        $imageWidth = 50; // Width of the image

        if ($textLength > 100) {
            $imageWidth = 100; // Adjust the image width based on the text length
        }

        $this->Image($imagePath, 10, $this->GetY(), $imageWidth);
    }
}

$pdf = new PDF('P','mm','A4');

// Set the left margin to 20mm
$pdf->SetLeftMargin(20);


$pdf->AddPage();

//set font to arial, regular, 12pt
$pdf->SetFont('Arial','',12);

//make a dummy empty MultiCell as a vertical spacer
$pdf->MultiCell(120	,5,'',0,1);//end of line
//make a dummy empty MultiCell as a vertical spacer
$pdf->MultiCell(120	,25,'',0,1);//end of line

$pdf->MultiCell(120	,5,$fullname,0,'L');
$pdf->MultiCell(120	,5,$dataf1['ic_passport_f1'],0,'L');
$pdf->MultiCell(120	,5,$dataf1['address_f1'],0,'L');

//make a dummy empty MultiCell as a vertical spacer
$pdf->MultiCell(120	,5,'',0,1);//end of line

$pdf->MultiCell(120	,5,$dataletter['date_letter'],0,'L');
$pdf->MultiCell(120	,5,'',0,1);//end of line

$pdf->MultiCell(120	,5,$dataletter['manager_name'],0,'L');
$pdf->MultiCell(120	,5,$dataletter['manager_title'],0,'L');
$pdf->MultiCell(120	,5,$datacompany['c_name'],0,'L');
$pdf->MultiCell(120, 5, $datacompany['company_address'],0,'L');

//make a dummy empty cell as a vertical spacer
$pdf->MultiCell(120	,10,'',0,1);//end of line

$pdf->cell(10,5,'Dear',0,'L');
$pdf->cell(120	,5,$dataletter['manager_first_name'],0,'L');

//make a dummy empty cell as a vertical spacer
$pdf->MultiCell(120	,10,'',0,1);//end of line

$content = $dataletter['content_letter'];
$pdf->ChapterBody($content);

//make a dummy empty cell as a vertical spacer
$pdf->MultiCell(120	,10,'',0,1);//end of line

$pdf->MultiCell(180, 5, 'Yours Sincerely,');

//make a dummy empty cell as a vertical spacer
$pdf->MultiCell(120	,5,'',0,1);//end of line

$imagePath = $logo_a;
$pdf->ImageBasedOnTextLength($content, $imagePath);

//make a dummy empty cell as a vertical spacer
$pdf->MultiCell(120	,10,'',0,1);//end of line


$pdf->MultiCell(120	,5,$fullnames,0,'L');




$pdf->Output('Resignation Letter.pdf', 'I');
?>
