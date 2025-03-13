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

class StockAdujestmentExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents
   {
	   protected $salesman_load;
	 
    /**
    * @return \Illuminate\Support\Collection
    */
	 function __construct($id) {
        $this->id = $id;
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
                $event-> sheet->mergeCells('A1:D5');
                   
                $event->sheet->getStyle('A6:G6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                        'color' => ['argb' => '#000000'],
                    ],
					'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => 'dff0d8',
                         ],           
                    ]
				 
				    
				]); 
				
				$event->sheet->getStyle('A10:G10')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                        'color' => ['argb' => '#000000'],
                    ],
					'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => 'dff0d8',
                         ],           
                    ]
				 
				    
				]);
				 
            
	 }
        ];
    }
 
      
	
	 public function view(): View  
    { 
			$get_data =DB::table('tbl_stock_adjust_header')
		->leftJoin('tbl_warehouse', 'tbl_stock_adjust_header.warehouse_id', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_customer', 'tbl_stock_adjust_header.distibutor', '=', 'tbl_customer.id')
		  ->leftJoin('tbl_user', 'tbl_stock_adjust_header.entered_by', '=', 'tbl_user.id')
		  ->leftJoin('tbl_pi_count_header', 'tbl_stock_adjust_header.pi_count_no', '=', 'tbl_pi_count_header.id')
		->select('tbl_stock_adjust_header.*','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_customer.customer_code','tbl_customer.customer_name','tbl_user.user_code','tbl_user.user_name','tbl_pi_count_header.pi_count_no as pi_numner')
		->where('tbl_stock_adjust_header.id', '=', $this->id)->get();
		 

		$get_data_details =DB::table('tbl_stock_adjust_details')
        ->leftJoin('tbl_material_master', 'tbl_stock_adjust_details.material_id', '=', 'tbl_material_master.id')
	    ->leftJoin('tbl_unit_of_measurement', 'tbl_stock_adjust_details.uom_id', '=', 'tbl_unit_of_measurement.id')

	    ->select('tbl_stock_adjust_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation','tbl_unit_of_measurement.uom_code')
		->where('tbl_stock_adjust_details.header_id', '=', $this->id)->get()->all();	  
		 
        return view('export.stock_adjustment_export', 
		                  ['header' => $get_data],
		                  ['details' => $get_data_details]
						  
		            );
    } 
	
 }
