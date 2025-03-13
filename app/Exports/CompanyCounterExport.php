<?php

namespace App\Exports;
use App\user;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing; 
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Session;
 
class CompanyCounterExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents  
  {
	 
	   protected $id;

        function __construct(int $id){
		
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
                $event-> sheet->mergeCells('A1:B5'); 
                   
              $event->sheet->getStyle('A6:F6')->applyFromArray ([
				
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
				
			  $event->sheet->getStyle('A10:I10')->applyFromArray ([
				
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
            $user_id=Session::get('user_id');
			$get_data =DB::table('tbl_route_invoice_header')
			->leftJoin('tbl_trading_center', 'tbl_route_invoice_header.trading_center_id', '=', 'tbl_trading_center.id')
			->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_customer', 'tbl_route_invoice_header.customer_name', '=', 'tbl_customer.id')
			->leftJoin('tbl_warehouse', 'tbl_route_invoice_header.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_currency_type', 'tbl_route_invoice_header.currency_id', '=', 'tbl_currency_type.id')
			->leftJoin('tbl_salesman', 'tbl_route_invoice_header.salesman_id', '=', 'tbl_salesman.id')
			->select('tbl_route_invoice_header.*',
			 'tbl_trading_center.trading_name',
			  'tbl_trading_center.trading_center_code',
			   'tbl_route.route_name',
			   'tbl_route.route_code',
			   'tbl_customer.*',
			   'tbl_customer.customer_name',
			   'tbl_customer.customer_code',
			   'tbl_warehouse.warehouse_name',
			   'tbl_warehouse.warehouse_code',
			   'tbl_salesman.salesman_name',
			   'tbl_salesman.salesman_code',
			   'tbl_currency_type.currency_notation')
			->where('tbl_route_invoice_header.id', '=',$this->id)->get()->first();
			// dd($get_data);
	
		    $get_data_details =DB::table('tbl_route_invoice_details')
			->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_route_invoice_details.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_route_invoice_details.*',
			'tbl_material_master.material_name',
			'tbl_material_master.material_code as mat_code',
			'tbl_unit_of_measurement.unit_notation')
			->where('tbl_route_invoice_details.header_id', '=', $this->id)->get()->all();

		    		  
        return view('export.company_counter_sales_export', 
		                  ['header' => $get_data],
		                  ['details' => $get_data_details]
						  
		            );
           } 
	
		  
           
    /**
    * @return \Illuminate\Support\Collection
    */
      
        
}
