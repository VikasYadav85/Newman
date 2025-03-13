<?php
namespace App\Exports;
use App\Models\SupplierModel;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Session;

class CostCenterWiseReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents
   {
    protected $year1;
    protected $costcenter1;
	 
    /**
    * @return \Illuminate\Support\Collection
    */
	 function __construct($year1,$costcenter1) {
        $this->year1 = $year1;
        $this->costcenter1 = $costcenter1;
        
       }
	   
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
                $event-> sheet->mergeCells('A1:E5');
                   
                $event->sheet->getStyle('A6:E6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                     ]
				  
				 
				    
				]); 
				
				// $event->sheet->getStyle('A6:E6')->applyFromArray ([
				
                //     'font' => [
                //         'name'      =>  'Calibri',
                //         'size'      =>  13,
                //         'bold'      =>  true,
                //         'color' => ['argb' => '#000000'],
                //     ],
				// 	'fill' => [
                //         'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                //         'startColor' => [
                //             'rgb' => 'dff0d8',
                //          ],           
                //     ]
				 
				    
				// ]);
				 
            
	 }
        ];
    }
	

	   
    public function view(): View
    {
		$year = $this->year1;
        $query = DB::table('tbl_purchase_order_header as header')
        ->leftJoin('tbl_cost_center', 'header.cost_center_id', '=', 'tbl_cost_center.id')
        ->leftJoin('tbl_budget_allocation', 'header.cost_center_id', '=', 'tbl_budget_allocation.cost_center_id')
        ->select('header.cost_center_id', DB::raw('SUM(header.total_invoice_value) as total_invoice_value_sum'), 'tbl_cost_center.cost_center_code', 'tbl_cost_center.cost_center_name','tbl_budget_allocation.budget_amount')            
        ->whereIn('header.status', [6,8])
        ->whereYear('header.created_at', '=', $this->year1)             
        ->whereIn('header.cost_center_id', explode(",", $this->costcenter1))
        ->groupBy('header.cost_center_id');  

             $get_data = $query->get();
		 // dd($get_data); 
        
	 return view('export.report.cost_center_wise_report_export',compact('get_data','year')); 

    } 
	
	
	
    
	
 }
