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
use Session;

class MRNReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents
{ 
	protected $year1;
	protected $month1;
	protected $region1;
	protected $subregion_id1;
	  
	public $agent_name     = array();
	
	public function drawings()
    {
		$company_details = DB::table('tbl_company')
        ->select('tbl_company.company_logo')->where('tbl_company.id',Session::get('company_id'))->first();
            
        if(isset($company_details->company_logo)) {
            $drawing = new Drawing();
            $drawing->setName('Logo');
            $drawing->setDescription('This is my logo');
            $drawing->setPath('storage/app/'.$company_details->company_logo);
            $drawing->setHeight(100);
            $drawing->setCoordinates('A1');
           }else{
            $drawing = new Drawing();
            $drawing->setName('Logo');
            $drawing->setDescription('This is my logo');
            $drawing->setPath(public_path('elitesotlab.png'));
            $drawing->setHeight(100);
            $drawing->setCoordinates('A1');
           }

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
                $event-> sheet->mergeCells('A1:N5');
                   
                $event->sheet->getStyle('A6:N6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                     ]
				  
				]); 
				 
	 }
        ];
    }
	
    function __construct($fromdate1,$todate1,$department1,$material1) {
        $this->fromdate1 = $fromdate1;
        $this->todate1 = $todate1;
        $this->department1 = $department1;
        $this->material1 = $material1;
       
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
		$query = DB::table('tbl_issue_reservation_details')
		->leftJoin('tbl_issue_reservation_header', 'tbl_issue_reservation_details.header_id', '=', 'tbl_issue_reservation_header.id')
		->leftJoin('tbl_material_master', 'tbl_issue_reservation_details.material_id', '=', 'tbl_material_master.id')
		->leftJoin('tbl_unit_of_measurement', 'tbl_issue_reservation_details.uom_id', '=', 'tbl_unit_of_measurement.id')
		->select('tbl_issue_reservation_header.*', 'tbl_material_master.material_name', 'tbl_material_master.uom_id', 'tbl_material_master.unit_price','tbl_unit_of_measurement.unit_notation','tbl_issue_reservation_details.issue_qty');

		if (is_array( $this->material1) && count( $this->material1) > 0) {         
			$query->whereIn('tbl_issue_reservation_details.material_id',  $this->material1);
		}
		if (is_array($this->department1) && count($this->department1) > 0) {         
			$query->whereIn('tbl_issue_reservation_header.department', $this->department1);
		}        
		if (!empty($this->fromdate1) && !empty($this->todate1)) {
			$query->whereBetween('tbl_issue_reservation_header.created_at', [$this->fromdate1, $this->todate1]);
		}
		$get_data = $query->get();

	    return view('export.report.mrn_report_export',compact('get_data'));			    
     
    }
	
 }
