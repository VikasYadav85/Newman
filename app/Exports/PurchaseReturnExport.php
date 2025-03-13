<?php
namespace App\Exports;
use App\user;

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

class PurchaseReturnExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents
   {
  
	  protected $id;

	  
	  function __construct($id)
	  {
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
                $event-> sheet->mergeCells('A1:E5');
                   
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
		
       $get_data = DB::table('tbl_purchase_return_header')
		         ->leftjoin('tbl_customer','tbl_purchase_return_header.customer_id','=','tbl_customer.id')
		         ->leftJoin('tbl_supplier', 'tbl_purchase_return_header.supplier_id', '=', 'tbl_supplier.id')
		         ->leftjoin('tbl_warehouse','tbl_purchase_return_header.warehouse_id','=','tbl_warehouse.id')
		         ->leftjoin('tbl_currency_type','tbl_purchase_return_header.currency_id','=','tbl_currency_type.id')
		       ->select( 'tbl_customer.*','tbl_purchase_return_header.*', 'tbl_customer.customer_name','tbl_customer.customer_code','tbl_customer.address as addressh','tbl_customer.contact_no','tbl_customer.email',
				  'tbl_supplier.address','tbl_supplier.email_id','tbl_supplier.contact_number',
				  'tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name',
				  'tbl_currency_type.currency_notation','tbl_supplier.supplier_name' )
				  ->where('tbl_purchase_return_header.id','=',$this->id)
				 ->get()->first();
				  
			$get_data_details =DB::table('tbl_purchase_return_detail')

	   ->leftJoin('tbl_material_master', 'tbl_purchase_return_detail.material_id', '=', 'tbl_material_master.id')
	   ->leftJoin('tbl_unit_of_measurement', 'tbl_purchase_return_detail.uom_id', '=', 'tbl_unit_of_measurement.id')
	   ->leftJoin('tbl_reason_type', 'tbl_purchase_return_detail.resion_id', '=', 'tbl_reason_type.id')

	   ->select('tbl_purchase_return_detail.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation', 'tbl_reason_type.reasion_type','tbl_reason_type.return_type')
	    ->where('tbl_purchase_return_detail.header_id','=',$this->id)
	   ->get()->all();
	  // dd($get_data_details);
	 return view('export.purchase_return_export', 
		                  ['header' => $get_data],
		                  ['details' => $get_data_details]
						  
		            );
  
  }
  }
