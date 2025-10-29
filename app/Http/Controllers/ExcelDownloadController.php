<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Sheet;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx; 
use Symfony\Component\HttpFoundation\StreamedResponse; 


class ExcelDownloadController extends Controller 
{
   public function index(){


    return view('welcome');

   }

   public function store(){

    return view('reexport');

    

   }

   





    public function downloadExcel()
    {
        // Create new spreadsheet
        $spreadsheet = new Spreadsheet();
          
        $sheet = $spreadsheet->getActiveSheet(); //This calls the method getActiveSheet() on the Spreadsheet object, which returns the currently active Worksheet object. GitHub PhpSpreadsheet You then store that worksheet in the variable $sheet
        //This just stores that sheet (tab) in a new variable named $sheet.
       // $sheet = $spreadsheet->getSheet(0);    getActiveSheet and getSheet are same



        



        // --- 🔧 You can modify this section to set your own data dynamically ---
    
        $sheet->setCellValue('A1', 'Br Code');    //$sheet refers to a worksheet (a sheet/tab) object in a spreadsheet file.
        $sheet->setCellValue('B1', 'Name of Branch');//setCellValue(...) is a method on that worksheet which assigns a value to a particular cell
        $sheet->setCellValue('C1', 'NBFC Name'); 
        $sheet->setCellValue('D1', 'Debit BGL A/c no');
        $sheet->setCellValue('E1', 'CBS Acc');
        $sheet->setCellValue('F1', 'Sector');
        $sheet->setCellValue('G1', 'Middleware Balance Date');
        $sheet->setCellValue('H1', 'NPA Amt August 25');
        $sheet->setCellValue('I1', 'NPA Acc Interest Outstanding 30.08.2025');
        $sheet->setCellValue('J1', 'Interest Reversal till 31.07.25');
        $sheet->setCellValue('K1', 'Interest Reversal to be done 30.08.25');
         $sheet->getStyle('A1:K1')->getFont()->setBold(true); 
        

        // Row 2
$sheet->setCellValue('A2', 2);
$sheet->setCellValue('B2', 'MUMBAI FORT');
$sheet->setCellValue('C2', 'CAPRI GLOBAL CAPITAL LIMITED');
$sheet->setCellValue('D2', '76500000020');
$sheet->setCellValue('E2', '60506006079');
$sheet->setCellValue('F2', 'Agri');
$sheet->setCellValue('G2', '');  // Middleware Balance Date (if any)
$sheet->setCellValue('H2', 1135078.37);
$sheet->setCellValue('I2', 53467.33);
$sheet->setCellValue('J2', 62317.63);
$sheet->setCellValue('K2', -8850.30);



// Row 3
$sheet->setCellValue('A3', 2);
$sheet->setCellValue('B3', 'MUMBAI FORT');
$sheet->setCellValue('C3', 'CAPRI GLOBAL CAPITAL LIMITED');
$sheet->setCellValue('D3', '76500000020');
$sheet->setCellValue('E3', '60507039294');
$sheet->setCellValue('F3', 'Agri');
$sheet->setCellValue('G3', '');
$sheet->setCellValue('H3', 213924.56);
$sheet->setCellValue('I3', 13509.07);
$sheet->setCellValue('J3', 18996.74);
$sheet->setCellValue('K3', -5487.67);


// Row 4
$sheet->setCellValue('A4', 2);
$sheet->setCellValue('B4', 'MUMBAI FORT');
$sheet->setCellValue('C4', 'CAPRI GLOBAL CAPITAL LIMITED');
$sheet->setCellValue('D4', '76500000020');
$sheet->setCellValue('E4', '60515419464');
$sheet->setCellValue('F4', 'Agri');
$sheet->setCellValue('G4', '');

$sheet->setCellValue('H4', 1554752.64);
$sheet->setCellValue('I4', 47254.30);
$sheet->setCellValue('J4', 16695.92);
$sheet->setCellValue('K4', 30558.38);



// Row 5
$sheet->setCellValue('A5', 2);
$sheet->setCellValue('B5', 'MUMBAI FORT');
$sheet->setCellValue('C5', 'CAPRI GLOBAL CAPITAL LIMITED');
$sheet->setCellValue('D5', '76500000020');
$sheet->setCellValue('E5', '60519560525');
$sheet->setCellValue('F5', 'Agri');
$sheet->setCellValue('G5', '');
$sheet->setCellValue('H5', 7499573.60);
$sheet->setCellValue('I5', 275669.48);
$sheet->setCellValue('J5', 142879.29);
$sheet->setCellValue('K5', 132790.19);




// Row 6
$sheet->setCellValue('A6', 2);
$sheet->setCellValue('B6', 'MUMBAI FORT');
$sheet->setCellValue('C6', 'CAPRI GLOBAL CAPITAL LIMITED');
$sheet->setCellValue('D6', '76500000020');
$sheet->setCellValue('E6', '60523667734');
$sheet->setCellValue('F6', 'Agri');
$sheet->setCellValue('G6', '');
$sheet->setCellValue('H6', 3001598.63);
$sheet->setCellValue('I6', 127772.56);
$sheet->setCellValue('J6', 157042.91);
$sheet->setCellValue('K6', -29270.35);

// Row 7
$sheet->setCellValue('A7', 2);
$sheet->setCellValue('B7', 'MUMBAI FORT');
$sheet->setCellValue('C7', 'CAPRI GLOBAL CAPITAL LIMITED');
$sheet->setCellValue('D7', '76500000020');
$sheet->setCellValue('E7', '60527144663');
$sheet->setCellValue('F7', 'Agri');
$sheet->setCellValue('G7', '');
$sheet->setCellValue('H7', 6692793.66);
$sheet->setCellValue('I7', 262798.56);
$sheet->setCellValue('J7', 45858.95);
$sheet->setCellValue('K7', 216939.61);


// Row 8
$sheet->setCellValue('A8', 2);
$sheet->setCellValue('B8', 'MUMBAI FORT');
$sheet->setCellValue('C8', 'CAPRI GLOBAL CAPITAL LIMITED');
$sheet->setCellValue('D8', '76500000020');
$sheet->setCellValue('E8', '60507560867');
$sheet->setCellValue('F8', 'Msme');
$sheet->setCellValue('G8', '');
$sheet->setCellValue('H8', 0.00);
$sheet->setCellValue('I8', 0.00);
$sheet->setCellValue('J8', 0.00);
$sheet->setCellValue('K8', 0.00);

// Row 9
$sheet->setCellValue('A9', 2);
$sheet->setCellValue('B9', 'MUMBAI FORT');
$sheet->setCellValue('C9', 'CAPRI GLOBAL CAPITAL LIMITED');
$sheet->setCellValue('D9', '76500000020');
$sheet->setCellValue('E9', '60510656363');
$sheet->setCellValue('F9', 'Agri');
$sheet->setCellValue('G9', '');
$sheet->setCellValue('H9', 1875971.95);
$sheet->setCellValue('I9', 63141.85);
$sheet->setCellValue('J9', 84252.43);
$sheet->setCellValue('K9', -21110.58);

// Row 10
$sheet->setCellValue('A10', 2);
$sheet->setCellValue('B10', 'MUMBAI FORT');
$sheet->setCellValue('C10', 'CAPRI GLOBAL CAPITAL LIMITED');
$sheet->setCellValue('D10', '76500000020');
$sheet->setCellValue('E10', '60515702124');
$sheet->setCellValue('F10', 'MSME');
$sheet->setCellValue('G10', '');
$sheet->setCellValue('H10', 39999.87);
$sheet->setCellValue('I10', 140.57);
$sheet->setCellValue('J10', 106.37);
$sheet->setCellValue('K10', 34.20);

// Row 11
$sheet->setCellValue('A11', 2);
$sheet->setCellValue('B11', 'MUMBAI FORT');
$sheet->setCellValue('C11', 'CAPRI GLOBAL CAPITAL LIMITED');
$sheet->setCellValue('D11', '76500000020');
$sheet->setCellValue('E11', '60519572949');
$sheet->setCellValue('F11', 'MSME');
$sheet->setCellValue('G11', '');
$sheet->setCellValue('H11', 691231.81);
$sheet->setCellValue('I11', 3564.88);
$sheet->setCellValue('J11', 571.18);
$sheet->setCellValue('K11', 2993.70);

// Row 12
$sheet->setCellValue('A12', 2);
$sheet->setCellValue('B12', 'MUMBAI FORT');
$sheet->setCellValue('C12', 'CAPRI GLOBAL CAPITAL LIMITED');
$sheet->setCellValue('D12', '76500000020');
$sheet->setCellValue('E12', '60523670327');
$sheet->setCellValue('F12', 'MSME');
$sheet->setCellValue('G12', '');
$sheet->setCellValue('H12', 5332352.94);
$sheet->setCellValue('I12', 104238.95);
$sheet->setCellValue('J12', 1965.28);
$sheet->setCellValue('K12', 102273.67);


// Row 13
$sheet->setCellValue('A13', 2);
$sheet->setCellValue('B13', 'MUMBAI FORT');
$sheet->setCellValue('C13', 'CAPRI GLOBAL CAPITAL LIMITED');
$sheet->setCellValue('D13', '76500000020');
$sheet->setCellValue('E13', '60532831068');
$sheet->setCellValue('F13', 'Agri');
$sheet->setCellValue('G13', '');
$sheet->setCellValue('H13', 1159910.00);
$sheet->setCellValue('I13', 38806.83);
$sheet->setCellValue('J13', 0.00);
$sheet->setCellValue('K13', 38806.83);

// Grand Total row (row 14)
$sheet->setCellValue('B14', 'Grand Total');
$sheet->setCellValue('H14', '=SUM(H2:H13)');
$sheet->setCellValue('I14', '=SUM(I2:I13)');
$sheet->setCellValue('J14', '=SUM(J2:J13)');
$sheet->setCellValue('K14', '=SUM(K2:K13)');


















         //Don’t save it to a file — just send it directly to the browser.”


        // ----------------------------------------------------------------------

        // Prepare file name
        $fileName = 'DynamicExcel_' . now()->format('Y_m_d_H_i_s') . '.xlsx';

        
       

        // Create a streamed response (no saving to disk)
        $response = new StreamedResponse(function () use ($spreadsheet) {  //A response is what Laravel sends back to the browser when someone visits a route.
            $writer = new Xlsx($spreadsheet);     //object that knows how to save your $spreadsheet as an Excel .xlsx file.
            $writer->save('php://output');  //php in xls file
          //Don’t save it to a file — just send it directly to the browser.” So the browser will start downloading the Excel file
        });  




        // Set headers for download
        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');   //This line tells the browser that the file being sent is an Excel (.xlsx) file.
        $response->headers->set('Content-Disposition', "attachment;filename=\"{$fileName}\"");   //This line tells the browser to download the file (not open it) and name it using the value of $fileName.
        $response->headers->set('Cache-Control', 'max-age=0');
         
        

        
        return $response;
    }
}
    