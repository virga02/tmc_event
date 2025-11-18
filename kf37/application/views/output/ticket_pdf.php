<?php
// require(base_url('assets/plugins/fpdf/fpdf.php'));


// Instanciation of inherited class
// $pdf = new PDF();
$pdf = new FPDF('P','mm',array(210,297));
// $pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Times','',12);
for($i=1;$i<=1;$i++)
	$pdf->Image('blank-ticket.png', 15, 2, 70, 0, 'PNG');
	$pdf->Image('https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=Example', 25, 70, 50, 0, 'PNG');
	
	$pdf->SetFont('Helvetica');
	$pdf->SetTextColor(255, 255, 255);
	$pdf->SetXY(22, 30); 
	$pdf->Write(0, 'ANNATA RAHADIYAN');

	$pdf->SetFontSize(10);

	$pdf->SetFont('Helvetica');
	$pdf->SetTextColor(255, 255, 255);
	$pdf->SetXY(22, 34); 
	$pdf->Write(0, 'PT. PAKOAKUINA');

	$pdf->SetFont('Helvetica');
	$pdf->SetTextColor(255, 255, 255);
	$pdf->SetXY(22, 38); 
	$pdf->Write(0, 'PESERTA CIRCLE');

	$pdf->SetXY(10,40);
	$pdf->SetFontSize(12);
    $pdf->Cell(80,10,'Stream : CRYSTAL 1',0,0,'C');

	$pdf->SetFontSize(10);
	$pdf->SetTextColor(0, 0, 0);

	$pdf->SetXY(10, 55); 
	$pdf->SetFontSize(10);
    $pdf->Cell(80,10,'Integrity Convention Center',0,0,'C');

    $pdf->SetXY(10, 60); 
	$pdf->SetFontSize(10);
    $pdf->Cell(80,10,'10 DESEMBER 2022',0,0,'C');

    $pdf->SetXY(10, 119); 	
	$pdf->SetFont('Helvetica','B',12);
    $pdf->Cell(80,10,'KF39-095948',0,0,'C');



	// $pdf->Image('https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=Example', 60, 30, 90, 0, 'PNG');
	// $pdf->Cell(0,10,'Printing line number '.$i,0,300);
// $pdf->Output('D','filename.pdf');
$pdf->Output();
?>
