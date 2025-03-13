<?php
namespace App\Exports;
use App\user;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
 use PDF;
use Illuminate\Support\Facades\DB;
class PrintAttendanceReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {
 
	protected $employee_name1;
	protected $month1;
	  
	public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        $drawing->setPath(public_path('elitesotlab.png'));
        $drawing->setHeight(87);
        $drawing->setCoordinates('A1');

        return $drawing;
    }
	
	public function startCell(): string
    {
        return 'A6';

    }
	
 public function registerEvents(): array
    {
        return [
            AfterSheet::class=> function(AfterSheet $event) {
                $event-> sheet->mergeCells('A1:C5');
                   
                $event->sheet->getStyle('A6:K6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                        
                    ]
				 
				    
				]); 
				 
	 }
        ];
    }
	
    function __construct($employee_name1,$month1) {
           $this->employee_name1 = $employee_name1;
           $this->month1 = $month1;
         
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
     {

		  $currentYear = date('Y');
      
		  $holidays = DB::table('processa_attendances')
		  ->select(
			  'process_attendance_details.date',
			  'process_attendance_details.days',
			  'process_attendance_details.First_half',
			  'process_attendance_details.Second_alf',
			  'process_attendance_details.header_id',
			  'hr_employees.emp_name',
              'hr_employees.emp_id as emp_code',
			  'process_attendance_details.emp_id',
			  'processa_attendances.year',
			  'processa_attendances.id as head_id',
			  'process_attendance_details.id as p_id',
			  'processa_attendances.month'
		  )
		  ->leftJoin('process_attendance_details', 'processa_attendances.id', '=', 'process_attendance_details.header_id')
		  ->leftJoin('hr_employees', 'process_attendance_details.emp_id', '=', 'hr_employees.id')
		  ->whereYear('processa_attendances.created_at', $currentYear)
		  ->where('processa_attendances.month', $this->month1)
		  ->whereIn('process_attendance_details.emp_id', explode(',', $this->employee_name1))
		  ->where('process_attendance_details.status', 'post')
		  ->orderBy('process_attendance_details.id', 'asc')
		  ->groupBy('p_id')
		  ->get();

		 return view('export.report.print_attendance_report_export',compact('holidays'));	
     }
             
		
     }
