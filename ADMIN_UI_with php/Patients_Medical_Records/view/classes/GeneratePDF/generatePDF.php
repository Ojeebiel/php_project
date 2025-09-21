<?php 

// if(empty($_POST))
// {
//  var_dump($_GET);
// }

require ('fpdf.php');

if (empty($_POST)) {
    include '../Patient_Information/controller/empty_POST_PDF.php';
    $pdf = new FPDF(); 
    $pdf->AddPage () ; 
    $pdf->SetFont ('Arial', 'B', 14); 
    $pdf->Image ('logo.png', 10, 10, 50); 
    // $pdf->Cell (0, 10, $content, 0, 1, 'C'); 
    // $pdf->Cell (0, 10, $textareaContent, 0, 1, 'C'); 

    /* MEDICAL PRESCRIPTION*/

    $cellWidth = 60;
    $cellHeight = 15;
    

    $pdf->SetFont('Arial', 'B', 18); // Bold, larger font
    $pdf->SetTextColor(0, 0, 0);     // Black text
    $pdf->SetY(60);                  // Move up a bit for the title
    $pdf->SetX(15);
    $pdf->Cell(0, 10, 'Medical Prescription', 0, 1, 'C');

    $pdf->SetDrawColor(255, 0, 0); // 🔴 Red border color
    
    $pdf->SetY(80);
    $pdf->SetX(30);
    
    $xStart = 25;
    $yStart = $pdf->GetY();
    
    // Row 1
    $pdf->SetXY($xStart, $yStart);
    $pdf->SetFont('Arial', 'B', 14); // Bold for left
    $pdf->Cell($cellWidth, $cellHeight, 'Diagnosis', 1, 0, 'C');
    $pdf->SetFont('Arial', 'I', 14); // Italic for right
    $pdf->Cell($cellWidth + 40, $cellHeight, $textAreaContent, 1, 1, 'C');
    
    // Prescription Section
    $yStart += $cellHeight;
    $pdf->SetXY($xStart, $yStart);
    $pdf->SetFont('Arial', 'B', 14); // Bold for left
    $pdf->Cell($cellWidth, $cellHeight * 4, 'Prescription', 1, 0, 'C');
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    
    // Right column entries - italic
    $pdf->SetFont('Arial', 'I', 14);
    $pdf->Cell($cellWidth + 40, $cellHeight, $content, 1, 1, 'C');
    $pdf->SetX($x);
    $pdf->Cell($cellWidth + 40, $cellHeight, $content_2, 1, 1, 'C');
    $pdf->SetX($x);
    $pdf->Cell($cellWidth + 40, $cellHeight, $content_3, 1, 1, 'C');
    $pdf->SetX($x);
    $pdf->Cell($cellWidth + 40, $cellHeight, $content_4, 1, 1, 'C');
    $pdf->SetX($x);
    $pdf->Cell($cellWidth + 40, $cellHeight, $content_5, 1, 1, 'C');
    $pdf->SetX($x);
    $pdf->Cell($cellWidth + 40, $cellHeight, $content_9 ?? '', 1, 1, 'C');
    $pdf->SetX($x);
    $pdf->Cell($cellWidth + 40, $cellHeight, $content_6, 1, 1, 'C');
    $pdf->SetX($x);
    $pdf->Cell($cellWidth + 40, $cellHeight, $content_7, 1, 1, 'C');
    $pdf->SetX($x);
    $pdf->Cell($cellWidth + 40, $cellHeight, $content_8, 1, 1, 'C');
    
    // Bottom label rows
    $pdf->SetFont('Arial', 'B', 14); // Bold for left column labels
    $pdf->SetXY($xStart, $y + $cellHeight * 4);
    $pdf->Cell($cellWidth, $cellHeight, 'Identifier', 1, 1, 'C');
    $pdf->SetXY($xStart, $y + $cellHeight * 5);
    $pdf->Cell($cellWidth, $cellHeight, 'Date of Check-up', 1, 1, 'C');
    $pdf->SetXY($xStart, $y + $cellHeight * 6);
    $pdf->Cell($cellWidth, $cellHeight, 'Validity', 1, 1, 'C');
    $pdf->SetXY($xStart, $y + $cellHeight * 7);
    $pdf->Cell($cellWidth, $cellHeight, 'Doctor', 1, 1, 'C');
    $pdf->SetXY($xStart, $y + $cellHeight * 8);
    $pdf->Cell($cellWidth, $cellHeight, 'Clinic', 1, 1, 'C');
    
    $pdf->SetY(-60); // a bit higher to fit the image above
    $pdf->SetX(120);

    // Add the signature image (adjust width/height as needed)
    $pdf->Image('signature.png', $pdf->GetX() + 10, $pdf->GetY(), 50); // X, Y, Width


        // Positioning for signature and name (lower right)
    $pdf->SetY(-50); // 60 units from the bottom
    $pdf->SetX(120); // move to the right

    // Signature line
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(70, 10, '_____________________________', 0, 2, 'C'); // Signature line

    // Name under the line
    $pdf->Cell(70, 10, 'Dr. Juan Dela Cruz', 0, 2, 'C'); // Replace with dynamic name if needed
    $pdf->Cell(70, 5, 'Physician', 0, 2, 'C');
    
    $pdf->Output(); 
}
else{
    $textAreaContent = isset($_POST['textAreaContent']) ? htmlspecialchars($_POST['textAreaContent']) : '';
    $content         = isset($_POST['content']) ? htmlspecialchars($_POST['content']) : '';
    $content_2       = isset($_POST['content_2']) ? htmlspecialchars($_POST['content_2']) : '';
    $content_3       = isset($_POST['content_3']) ? htmlspecialchars($_POST['content_3']) : '';
    $content_4       = isset($_POST['content_4']) ? htmlspecialchars($_POST['content_4']) : '';
    $content_5       = isset($_POST['content_5']) ? htmlspecialchars($_POST['content_5']) : '';
    $content_6       = isset($_POST['content_6']) ? htmlspecialchars($_POST['content_6']) : '';
    $content_7       = isset($_POST['content_7']) ? htmlspecialchars($_POST['content_7']) : '';
    $content_8       = isset($_POST['content_8']) ? htmlspecialchars($_POST['content_8']) : '';
    $content_9       = isset($_POST['content_9']) ? htmlspecialchars($_POST['content_9']) : '';


   


    // echo "$textAreaContent";


    $pdf = new FPDF(); 
    $pdf->AddPage () ; 
    $pdf->SetFont ('Arial', 'B', 14); 
    $pdf->Image ('logo.png', 10, 10, 50); 
    // $pdf->Cell (0, 10, $content, 0, 1, 'C'); 
    // $pdf->Cell (0, 10, $textareaContent, 0, 1, 'C'); 

    /* MEDICAL PRESCRIPTION*/

    $cellWidth = 60;
    $cellHeight = 15;
    

    $pdf->SetFont('Arial', 'B', 18); // Bold, larger font
    $pdf->SetTextColor(0, 0, 0);     // Black text
    $pdf->SetY(60);                  // Move up a bit for the title
    $pdf->SetX(15);
    $pdf->Cell(0, 10, 'Medical Prescription', 0, 1, 'C');

    $pdf->SetDrawColor(255, 0, 0); // 🔴 Red border color
    
    $pdf->SetY(80);
    $pdf->SetX(30);
    
    $xStart = 25;
    $yStart = $pdf->GetY();
    
    // Row 1
    $pdf->SetXY($xStart, $yStart);
    $pdf->SetFont('Arial', 'B', 14); // Bold for left
    $pdf->Cell($cellWidth, $cellHeight, 'Diagnosis', 1, 0, 'C');
    $pdf->SetFont('Arial', 'I', 14); // Italic for right
    $pdf->Cell($cellWidth + 40, $cellHeight, $textAreaContent, 1, 1, 'C');
    
    // Prescription Section
    $yStart += $cellHeight;
    $pdf->SetXY($xStart, $yStart);
    $pdf->SetFont('Arial', 'B', 14); // Bold for left
    $pdf->Cell($cellWidth, $cellHeight * 4, 'Prescription', 1, 0, 'C');
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    
    // Right column entries - italic
    $pdf->SetFont('Arial', 'I', 14);
    $pdf->Cell($cellWidth + 40, $cellHeight, $content, 1, 1, 'C');
    $pdf->SetX($x);
    $pdf->Cell($cellWidth + 40, $cellHeight, $content_2, 1, 1, 'C');
    $pdf->SetX($x);
    $pdf->Cell($cellWidth + 40, $cellHeight, $content_3, 1, 1, 'C');
    $pdf->SetX($x);
    $pdf->Cell($cellWidth + 40, $cellHeight, $content_4, 1, 1, 'C');
    $pdf->SetX($x);
    $pdf->Cell($cellWidth + 40, $cellHeight, $content_5, 1, 1, 'C');
    $pdf->SetX($x);
    $pdf->Cell($cellWidth + 40, $cellHeight, $content_9 ?? '', 1, 1, 'C');
    $pdf->SetX($x);
    $pdf->Cell($cellWidth + 40, $cellHeight, $content_6, 1, 1, 'C');
    $pdf->SetX($x);
    $pdf->Cell($cellWidth + 40, $cellHeight, $content_7, 1, 1, 'C');
    $pdf->SetX($x);
    $pdf->Cell($cellWidth + 40, $cellHeight, $content_8, 1, 1, 'C');
    
    // Bottom label rows
    $pdf->SetFont('Arial', 'B', 14); // Bold for left column labels
    $pdf->SetXY($xStart, $y + $cellHeight * 4);
    $pdf->Cell($cellWidth, $cellHeight, 'Identifier', 1, 1, 'C');
    $pdf->SetXY($xStart, $y + $cellHeight * 5);
    $pdf->Cell($cellWidth, $cellHeight, 'Date of Check-up', 1, 1, 'C');
    $pdf->SetXY($xStart, $y + $cellHeight * 6);
    $pdf->Cell($cellWidth, $cellHeight, 'Validity', 1, 1, 'C');
    $pdf->SetXY($xStart, $y + $cellHeight * 7);
    $pdf->Cell($cellWidth, $cellHeight, 'Doctor', 1, 1, 'C');
    $pdf->SetXY($xStart, $y + $cellHeight * 8);
    $pdf->Cell($cellWidth, $cellHeight, 'Clinic', 1, 1, 'C');
    
    $pdf->SetY(-60); // a bit higher to fit the image above
    $pdf->SetX(120);

    // Add the signature image (adjust width/height as needed)
    $pdf->Image('signature.png', $pdf->GetX() + 10, $pdf->GetY(), 50); // X, Y, Width


        // Positioning for signature and name (lower right)
    $pdf->SetY(-50); // 60 units from the bottom
    $pdf->SetX(120); // move to the right

    // Signature line
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(70, 10, '_____________________________', 0, 2, 'C'); // Signature line

    // Name under the line
    $pdf->Cell(70, 10, 'Dr. Juan Dela Cruz', 0, 2, 'C'); // Replace with dynamic name if needed
    $pdf->Cell(70, 5, 'Physician', 0, 2, 'C');
    
    $pdf->Output(); 
}


?>