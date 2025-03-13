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

class PurchaseDebitNoteExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents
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
				
				$event->sheet->getStyle('A10:H10')->applyFromArray ([
				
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
		
       $get_data =DB::table('tbl_purchase_debit_note_header')				
			->leftJoin('tbl_supplier', 'tbl_purchase_debit_note_header.supplier_id', '=', 'tbl_supplier.id')
			->leftJoin('tbl_purchase_return_header as header', 'tbl_purchase_debit_note_header.purchase_order_id', '=', 'header.id')
			->leftJoin('tbl_customer', 'tbl_purchase_debit_note_header.distributor_id', '=', 'tbl_customer.id')
			->leftJoin('tbl_warehouse', 'tbl_purchase_debit_note_header.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_currency_type', 'tbl_purchase_debit_note_header.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_purchase_debit_note_header.*','tbl_supplier.supplier_name','tbl_supplier.supplier_code','tbl_customer.customer_code','tbl_customer.customer_name','tbl_warehouse.warehouse_code','tbl_customer.customer_name','tbl_warehouse.warehouse_name',
			 'tbl_currency_type.currency_notation')->where('tbl_purchase_debit_note_header.id', '=',$this->id)->get()->first();
				 
				 

			 
			$get_data_details =DB::table('tbl_purchase_debit_note_details')
  
			   ->leftJoin('tbl_material_master', 'tbl_purchase_debit_note_details.material_id', '=', 'tbl_material_master.id')
			   ->leftJoin('tbl_unit_of_measurement', 'tbl_purchase_debit_note_details.uom', '=', 'tbl_unit_of_measurement.id')
			   ->leftJoin('tbl_reason_type', 'tbl_purchase_debit_note_details.resion_id', '=', 'tbl_reason_type.id')
			     
			  ->select('tbl_purchase_debit_note_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation','tbl_reason_type.reasion_type')->where('tbl_purchase_debit_note_details.header_id', '=', $this->id)->get()->all();
	   //dd($get_data_details);
	 return view('export.purchase_debit_note_export', 
		                  ['header' => $get_data],
		                  ['details' => $get_data_details]
						  
		            );
  
  }
  }
