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
 
class RouteDeliveryExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents  
  {
	 
	   protected $id;

        function __construct(int $id){
		
          $this->id = $id;
		
	        }
			
			   
	 public function drawings()
    {   $company_details = DB::table('tbl_company')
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
                 $event-> sheet->mergeCells('A1:C5'); 
                   
                  $event->sheet->getStyle('A6:K6')->applyFromArray ([
				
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
				
				  $event->sheet->getStyle('A10:K10')->applyFromArray ([
				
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
		
		    $get_data =DB::table('tbl_route_delivery_header')				
			->leftJoin('tbl_customer', 'tbl_route_delivery_header.customer_id', '=', 'tbl_customer.id')
			->leftJoin('tbl_warehouse', 'tbl_route_delivery_header.warehouse_id', '=', 'tbl_warehouse.id')
			//->leftJoin('tbl_customer_type', 'tbl_route_delivery_header.distribution_type', '=', 'tbl_customer_type.id')
			//->join('tbl_warehouse', 'tbl_company_order_header.warehouse', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_currency_type', 'tbl_route_delivery_header.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_route_delivery_header.*','tbl_customer.customer_name','tbl_customer.customer_code',
			'tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code', 'tbl_currency_type.currency_notation')->where('tbl_route_delivery_header.id', '=',$this->id)->get()->first();
			
			$get_data_details =DB::table('tbl_route_delivery_details')
                 ->leftJoin('tbl_material_master', 'tbl_route_delivery_details.material_id', '=', 'tbl_material_master.id')
			     ->leftJoin('tbl_unit_of_measurement', 'tbl_route_delivery_details.uom_id', '=', 'tbl_unit_of_measurement.id')
				  ->leftJoin('tbl_reason_type', 'tbl_route_delivery_details.resion', '=', 'tbl_reason_type.id')
			    ->select('tbl_route_delivery_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation','tbl_reason_type.reasion_type')->where('tbl_route_delivery_details.header_id', '=',$this->id)->get()->all();
		      
		    
        return view('export.route_delivery_export', 
		                  ['header' => $get_data],
		                  ['details' => $get_data_details]
						  
		            );
           } 
	
		  
           
    /**
    * @return \Illuminate\Support\Collection
    */
      
        
}
