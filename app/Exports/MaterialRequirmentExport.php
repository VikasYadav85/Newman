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

class MaterialRequirmentExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
{   
    protected $material1;
    protected $from_date1; 
    protected $to_date1;
    protected $material_type1;
    protected $material_group1; 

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
                   
                $event->sheet->getStyle('A8:K8')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                        'color' => ['argb' => '#000011'],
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
	
   
    function __construct($material1,$from_date1,$to_date1,$material_type1,$material_group1) { 

          $this->material = $material1; 
          $this->from_date = $from_date1;
          $this->to_date = $to_date1; 
          $this->material_type = $material_type1; 
          $this->material_group = $material_group1;
        
        }  
    public function view(): View
    { 

            $get_opening_stock = DB::table('tbl_stock_ledger_details as details')
			->select('details.material_stock as opening_qty', 'details.id as details_id', 'details.material_id', DB::raw('DATE(details.created_at) as created_at'))
			->leftJoin('tbl_stock_ledger_header as header', 'details.header_id', '=', 'header.id')
			->where('details.material_id',  $this->material)
			->whereBetween(DB::raw('DATE(details.created_at)'), [$this->from_date, $this->to_date])
			->groupBy('details.material_id')
			->get();
	
			 
			$route_order_details = DB::table('tbl_route_order_details as order_details')
			->select('order_details.material_id', 'header.order_number', 'header.id', 'header.customer_id', 'customer.customer_name', DB::raw('SUM(ABS(order_details.base_qty)) as base_qty'), DB::raw('DATE(order_details.created_at) as created_at'))
			->leftJoin('tbl_route_order_header as header', 'order_details.header_id', '=', 'header.id')
			->leftJoin('tbl_customer as customer', 'header.customer_id', '=', 'customer.id')
			->where('order_details.material_id', $this->material)
			->whereBetween(DB::raw('DATE(order_details.created_at)'), [$this->from_date, $this->to_date])
			->groupBy('order_details.material_id', 'header.id')
			->get();
			 

			$prodcution_details = DB::table('tbl_production_order_header')
			->select('product', DB::raw('SUM(abs(qty_to_produced)) as qty_to_produced'), DB::raw('DATE(created_at) as created_at'), 'production_order')
			->whereDate('created_at', '>=', $this->from_date)
			->whereDate('created_at', '<=', $this->to_date)
			->where('product', $this->material)
			->groupBy('product', 'id')
			->get();
			 
            $purchase_requisiton_details = DB::table('tbl_purchase_requisition_details as requisiton_details')
            ->select(
                'requisiton_details.material_id',
                DB::raw('SUM(abs(requisiton_details.base_qty)) as base_qty'),
                DB::raw('DATE(requisiton_details.created_at) as created_at'),
                'header.purchase_requisition_number',
                'header.id'
            )
            ->leftJoin('tbl_purchase_requisition_header as header', 'requisiton_details.header_id', '=', 'header.id')
            ->leftJoin('tbl_purchase_order_header', 'header.id', '=', 'tbl_purchase_order_header.p_rquisition_no')
            ->whereDate('requisiton_details.created_at', '>=', $this->from_date)
            ->whereDate('requisiton_details.created_at', '<=', $this->to_date)
            ->where('requisiton_details.material_id', $this->material)
            ->where(function ($query) {
                $query->where('tbl_purchase_order_header.grn_status', 'pending')
                    ->orWhereNull('tbl_purchase_order_header.p_rquisition_no');
            }) 
            ->groupBy('requisiton_details.material_id', 'header.id')
            ->get();
  
			$sales_order_details = DB::table('tbl_company_order_detail as sales_details')
			->select('sales_details.material_id', DB::raw('SUM(abs(sales_details.base_qty)) as base_qty'), DB::raw('DATE(sales_details.created_at) as created_at'), 'header.company_order_number', 'header.id', 'header.customer_id', 'customer.customer_name')
			->leftJoin('tbl_company_order_header as header', 'sales_details.header_id', '=', 'header.id')
			->leftJoin('tbl_customer as customer', 'header.customer_id', '=', 'customer.id')
			->whereDate('sales_details.created_at', '>=', $this->from_date)
			->whereDate('sales_details.created_at', '<=', $this->to_date)
			->where('sales_details.material_id', $this->material)
			->groupBy('sales_details.material_id', 'header.id')			 
			->get();

            $stock_reservation_details = DB::table('tbl_stock_reservation_details as stock_rese_details')
			->select('stock_rese_details.material_id', DB::raw('SUM(abs(stock_rese_details.requested_qty)) as requested_qty'), DB::raw('DATE(stock_rese_details.created_at) as created_at'), 'header.reservation_no', 'header.id')
			->leftJoin('tbl_stock_reservation_header as header', 'stock_rese_details.header_id', '=', 'header.id')
			->whereDate('stock_rese_details.created_at', '>=', $this->from_date)
			->whereDate('stock_rese_details.created_at', '<=', $this->to_date)
			->where('stock_rese_details.material_id', $this->material)
			->where('header.is_stock_res', '2') 
			->groupBy('stock_rese_details.material_id', 'header.id')			 
			->get(); 
		
     
              
	 return view('export.material_requiriment_export',compact('get_opening_stock','prodcution_details','route_order_details','purchase_requisiton_details','sales_order_details','stock_reservation_details'));   
  }
}
 
   