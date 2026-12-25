<?php

namespace App\Services;

use TCPDF;

class CustomPDF extends TCPDF
{
    // Custom configurations
    public function __construct()
    {
        parent::__construct();

        // Set default settings
        $this->SetCreator(PDF_CREATOR);
        $this->SetAuthor('Your Company');
        $this->SetTitle('Custom PDF');
        $this->SetSubject('PDF Generation');
        $this->SetKeywords('TCPDF, PDF, Laravel, Example');

        // Set default header data
        $this->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

        // Set header and footer fonts
        $this->setHeaderFont([PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN]);
        $this->setFooterFont([PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA]);

        // Set default monospaced font
        $this->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // Set margins
        $this->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $this->SetHeaderMargin(PDF_MARGIN_HEADER);
        $this->SetFooterMargin(PDF_MARGIN_FOOTER);

        // Set auto page breaks
        $this->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // Set image scale factor
        $this->setImageScale(PDF_IMAGE_SCALE_RATIO);

        // Set default font subsetting mode
        $this->setFontSubsetting(true);
    }

    // Custom header
    public function Header()
    {
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 15, 'Custom PDF Header', 0, false, 'C', 0, '', 0, false, 'M', 'M');
    }

    // Custom footer
    public function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }

    // Utility method to add a title
    public function addTitle($title)
    {
        $this->SetFont('helvetica', 'B', 16);
        $this->Cell(0, 10, $title, 0, 1, 'C');
        $this->Ln(10);
    }

    // Utility method to add some text
    public function addText($text)
    {
        $this->SetFont('helvetica', '', 12);
        $this->MultiCell(0, 10, $text, 0, 'L', false, 1, '', '', true, 0, false, true, 0, 'T', false);
    }

    // Utility method to add a table
    public function addTable($header, $data)
    {
        $this->SetFont('helvetica', 'B', 12);
        foreach ($header as $col) {
            $this->Cell(45, 7, $col, 1);
        }
        $this->Ln();
        $this->SetFont('helvetica', '', 12);
        foreach ($data as $row) {
            foreach ($row as $col) {
                $this->Cell(45, 6, $col, 1);
            }
            $this->Ln();
        }
    }
}
