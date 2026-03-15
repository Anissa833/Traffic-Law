<?php
require_once('../../tcpdf_6_3_2/tcpdf.php'); // Adjust the path

class PDFGenerator
{
    public function generateInscriptionPDF($eventId, $firstname, $lastname)
    {
        // Create a new PDF instance
        $pdf = new TCPDF();

        // Set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Your Event Organizer');
        $pdf->SetTitle('Inscription Confirmation');
        $pdf->SetSubject('Confirmation PDF');
        $pdf->SetKeywords('Inscription, Confirmation, PDF');

        // Set default header data
        $pdf->SetHeaderData('', 0, 'Inscription Thank u', "Event ID: $eventId");

        // Set header and footer fonts
        $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
        $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

        // Set default monospaced font
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // Set margins
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
        $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

        // Set auto page breaks
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // Add a page
        $pdf->AddPage();

        // Set content
        $html = "
            <h1>Inscription Confirmation</h1>
            <p><strong>Event ID:</strong> $eventId</p>
            <p><strong>First Name:</strong> $firstname</p>
            <p><strong>Last Name:</strong> $lastname</p>
            <br>
            <p>Thank you for registering for our event!</p>
        ";

        // Write the HTML content to the PDF
        $pdf->writeHTML($html, true, false, true, false, '');

        // Output the PDF for download
        $pdf->Output("inscription_$eventId.pdf", 'D'); // 'D' for download
    }
}
?>
