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
use App\Models\OutstandingModel;
use App\Models\CustomerModel;
use Carbon\Carbon;

use Session;
class PurchaseRegisterReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents   
   {
	
	protected $purchase_id1;
	protected $from_date1;
	protected $to_date1;
	  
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
                $event-> sheet->mergeCells('A1:C5');
                   
                $event->sheet->getStyle('A6:D6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                        
                    ]
				 
				    
				]); 
				 
	 }
        ];
    }
	
    function __construct($purchase_id1,$from_date1,$to_date1) {
           $this->purchase_id1  = $purchase_id1;
           $this->from_date1    = $from_date1;
           $this->to_date1  = $to_date1;
	  }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
		$purchase_id1=$this->purchase_id1;
		$from_date1=$this->from_date1;
		$to_date1=$this->to_date1;
		  
        $query = DB::table('tbl_purchase_order_header as header')
            ->select('header.id','header.purchase_order_number','header.created_at','tbl_supplier_type.supplier_type_name','tbl_supplier.supplier_name','details.material_id',
            'tbl_material_master.material_code',
            'tbl_material_master.material_name',
            'tbl_unit_of_measurement.unit_notation',
            DB::raw('SUM(details.unite_price) as unite_price'),
            DB::raw('SUM(details.quantity) as quantity'))
            ->leftJoin('tbl_supplier', 'header.supplier_id', '=', 'tbl_supplier.id')
            ->leftJoin('tbl_supplier_type', 'tbl_supplier.supplier_type_id', '=', 'tbl_supplier_type.id')
            ->leftJoin('tbl_purchase_order_details as details', 'header.id', '=', 'details.header_id')
            ->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
            ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
            ->whereBetween('header.created_at', [$from_date1, $to_date1]);
            if ($from_date1) {
                $query->whereDate('header.created_at', '>=', $from_date1);
            }

            if ($to_date1) {
                $query->whereDate('header.created_at', '<=', $to_date1);
            }

            if ($purchase_id1) {
                $query->whereIn('header.id', explode(",", $purchase_id1));
            }

        $purchase = $query->orderBy('header.created_at','desc')->groupBy('details.material_id','header.id')->get();

	  return view('export.report.purchase_register_report_export',compact('purchase'));
				  
    }
	
 }
