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

class CreditExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents
{
  
    protected $collection;

    
    function __construct($collection)
    {
      $this->collection = $collection;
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
      
        $result = DB::table('tbl_company_credit_note_header')				
		->leftJoin('tbl_customer', 'tbl_company_credit_note_header.customer', '=', 'tbl_customer.id')
		->leftJoin('tbl_warehouse', 'tbl_company_credit_note_header.warehouse', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_customer_type', 'tbl_company_credit_note_header.distribution_type', '=', 'tbl_customer_type.id')
		//->join('tbl_warehouse', 'tbl_company_order_header.warehouse', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_currency_type', 'tbl_company_credit_note_header.currency', '=', 'tbl_currency_type.id')
		->select('tbl_company_credit_note_header.*','tbl_customer.customer_name','tbl_customer.customer_code',
		'tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_customer_type.customer_type_name','tbl_customer_type.customer_type_code','tbl_currency_type.currency_notation')->where('tbl_company_credit_note_header.id', '=',$this->collection)->get()->first();
                
                

            
            $get_data_details =DB::table('tbl_company_credit_note_details')	  
            ->leftJoin('tbl_material_master','tbl_company_credit_note_details.material_id', '=', 'tbl_material_master.id')
            ->leftJoin('tbl_unit_of_measurement', 'tbl_company_credit_note_details.uom', '=', 'tbl_unit_of_measurement.id')
            ->leftJoin('tbl_reason_type', 'tbl_company_credit_note_details.resion', '=', 'tbl_reason_type.id') 
            ->select('tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code','tbl_unit_of_measurement.unit_notation','tbl_reason_type.reasion_type','tbl_reason_type.return_type','tbl_company_credit_note_details.quantity','tbl_company_credit_note_details.unite_price','tbl_company_credit_note_details.total')
            
            ->where('tbl_company_credit_note_details.header_id','=',$this->collection)
        ->get()
        ->all();
        // dd($result,$get_data_details);
        return view('export.credit_export', 
                            ['header' => $result],
                            ['details' => $get_data_details]
                            
                    );

    }
}











