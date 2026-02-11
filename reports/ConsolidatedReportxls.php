<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

// Set headers for file download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Consolidated.xlsx"');
header('Cache-Control: max-age=0');

// Get and decode data
$data = json_decode($_POST['data'] ?? file_get_contents("php://input"), true);
if (!$data) {
    die('Invalid JSON');
}


list($start, $end) = explode(' - ', $data['duration']);
$startDate = DateTime::createFromFormat('m/d/Y h:i A', trim($start));
$endDate = DateTime::createFromFormat('m/d/Y h:i A', trim($end));
$formattedStart = $startDate->format('d-F-Y h:i A');
$formattedEnd = $endDate->format('d-F-Y h:i A');

$spreadsheet = new Spreadsheet();
$spreadsheet->removeSheetByIndex(0); // Remove default sheet
 
foreach ($data['data'] as $vehicleId => $vehicle) {
    $sheet = $spreadsheet->createSheet();
    $sheet->setTitle(substr($vehicle['Reg'], 0, 31));

    // Page setup
    $sheet->getPageSetup()
        ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
        ->setFitToPage(true)
        ->setFitToWidth(1);
    $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(7, 7);

    // Row heights for header and title
    $sheet->getRowDimension('1')->setRowHeight(40);
    $sheet->getRowDimension('2')->setRowHeight(40);
    $sheet->getRowDimension('3')->setRowHeight(20);

    // ==== LOGOS ====
    // === LEFT LOGO ===
    $logoLeft = new Drawing();
    $logoLeft->setName('Logo Left');
    $logoLeft->setPath('./assets/Images/download.png');
    $logoLeft->setHeight(100);
    $logoLeft->setCoordinates('A1');
    $logoLeft->setOffsetX(30); // match the offset for symmetry
    $logoLeft->setOffsetY(10); // vertical offset to help center it
    $logoLeft->setWorksheet($sheet);

    // === RIGHT LOGO ===
    $logoRight = new Drawing();
    $logoRight->setName('Logo Right');
    $logoRight->setPath('./assets/Images/download 1.png');
    $logoRight->setHeight(100);
    $logoRight->setOffsetX(20); // match the offset for symmetry
    $logoRight->setOffsetY(10); // match the offset for symmetry
    $logoRight->setCoordinates('J1');
    $logoRight->setWorksheet($sheet);
    
    // === MERGE FOR TITLE AREA ===
    // Merge from B1 to G2 (spans two rows)
    $sheet->mergeCells('B1:I2');
    $sheet->mergeCells('A1:A3');
    $sheet->mergeCells('J1:J3');
    $sheet->setCellValue('B1', 'Consolidated Report');

    // Style title
    $sheet->getStyle('B1')->applyFromArray([
        'font' => ['bold' => true, 'size' => 22],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER
        ]
    ]);
    

    $sheet->mergeCells('B3:I3');
    $sheet->setCellValue('B3', 'Report Period: '.$formattedStart.' to '.$formattedEnd.'');
    $sheet->getStyle('B3')->applyFromArray([
        'font' => [
            'size' => '9',
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER
        ]
    ]);
    $sheet->getColumnDimension('B')->setWidth(200);
    $sheet->getColumnDimension('C')->setWidth(200);
    // === Empty Row After Title (Row 4)
    $sheet->mergeCells('A4:J4');

    // // === VEHICLE INFO (Rows 5–7)
    $sheet->fromArray(['Vehicle No.', 'Make / Model', 'Engine No.'], null, 'A5');
    $sheet->fromArray([$vehicle['Reg'], $vehicle['Make'] .'/'. $vehicle['Model'] , $vehicle['Engine']], null, 'A6');

    $sheet->fromArray(['Chassis No.', 'Year', 'Color'], null, 'A7');
    $sheet->fromArray([$vehicle['Chassis'], $vehicle['Year'], $vehicle['Color']], null, 'A8');

    // Style vehicle info
    $sheet->getStyle('A5:C5')->applyFromArray([
        'font' => [
            'bold' => true,
            'color' => ['rgb' => 'FFFFFF'] // White text color
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '538dd5']
        ],
    ]);
    $sheet->getStyle('A5:C6')->applyFromArray([
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
    ]);
    $sheet->getStyle('A7:C7')->applyFromArray([
        'font' => [
            'bold' => true,
            'color' => ['rgb' => 'FFFFFF'] // White text color
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '538dd5']
        ],
    ]);

    $sheet->getStyle('A7:C8')->applyFromArray([
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
    ]);

    // === Empty Row After Vehicle Info (Row 9)
    $sheet->mergeCells('A9:J9');

    // === SUMMARY INFO (Rows 10–11)
    $sheet->fromArray(['Distance KM', 'Max Speed Km/Hr', 'Average Speed Km/Hr'], null, 'A10');
    //    "$vehicle['Distance']",
    $sheet->fromArray([
        $vehicle['distance'],
        $vehicle['max_speed'],
        $vehicle['avg_speed'],
    ], null, 'A11');

    $sheet->getStyle('A10:C10')->applyFromArray([
        'font' => [
            'bold' => true,
            'color' => ['rgb' => 'FFFFFF'] // White text color
        ],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '538dd5']
        ],
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
    ]);
    $sheet->getStyle('A10:C11')->applyFromArray([
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
    ]);

    // // === Empty Row Before Table (Row 12)
    $sheet->mergeCells('A12:J12');

    // === TABLE HEADER START (Row 13)
    $headers = ['Date', 'First Ignition', 'Last Ignition', 'First Location','Last Location','Stop Duration','Movement Duration','Avg Speed','Max Speed','Distance'];
    $sheet->fromArray($headers, null, 'A13');

    $sheet->getStyle('A13:J13')->applyFromArray([
        'font' => [
            'bold' => true,
            'color' => ['rgb' => 'FFFFFF'] // White text color
        ],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '538dd5']
        ],
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
    ]);

    // === VEHICLE DATA (from Row 14 onwards)
    $row = 14;
    foreach ($vehicle['data'] as $v) {
        $sheet->fromArray([
            $v['Date'],
            $v['First Ignition'],
            $v['Last Ignition'],
            $v['First location'],
            $v['last location'],
            $v['stop Duration'],
            $v['Movement Duration'],
            $v['Avg Speed'],
            $v['Max Speed'],
            $v['Distance'],
        ], null, "A$row");

        $sheet->getStyle("A$row:J$row")->applyFromArray([
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
        ]);
        $row++;
    }

    // Auto-width columns
    foreach (range('A', 'D') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }
}

$spreadsheet->setActiveSheetIndex(0);
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
