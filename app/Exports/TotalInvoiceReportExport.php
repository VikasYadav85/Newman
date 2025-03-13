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
class TotalInvoiceReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents   
   {
	
	protected $fromdate1;
	protected $todate1;
	protected $type1;
	protected $v_type1;
	  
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
	
    function __construct($fromdate1,$todate1,$type1,$v_type1) {
           $this->fromdate1  = $fromdate1 ;
           $this->todate1    = $todate1 ;
           $this->type1      = $type1 ;
           $this->v_type1    = $v_type1 ;
	  }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
		$fromdate1=$this->fromdate1;
		$todate1=$this->todate1;
		$type1=$this->type1;
		$v_type1= $this->v_type1;
		if($type1==1)
			  {
			     $get_invoice=DB::table('tbl_company_invoice_header as invoice_header')
			        ->leftJoin('tbl_company_order_header as header','invoice_header.order_id','=','header.id')
			        ->leftJoin('tbl_company_invoice_details as details','invoice_header.id','=','details.header_id')
			        ->leftJoin('tbl_customer','header.customer_id','=','tbl_customer.id')
					->select('invoice_header.company_invoice_number','invoice_header.total_invoice_value','tbl_customer.customer_code','tbl_customer.customer_name',DB::raw("'Direct' as type1"),DB::raw('SUM(details.base_qty) as base_qty'),'invoice_header.created_at')
					->whereDate('header.created_at','>=',$fromdate1)
					->whereDate('header.created_at','<=',$todate1)
					->orderBy('header.id','DESC')
					->groupBy('details.header_id')
					->get();
					  
			  }
			 if($type1==2)
			  {
			     $get_invoice=DB::table('tbl_route_invoice_header as invoice_header')
			        ->leftJoin('tbl_route_invoice_details as details','invoice_header.id','=','details.header_id')
			        ->leftJoin('tbl_customer','invoice_header.customer_name','=','tbl_customer.id')
					->select('invoice_header.invoice_number as company_invoice_number','invoice_header.total_invoice_value','tbl_customer.customer_code','tbl_customer.customer_name',DB::raw("'Route Invoice' as type1"),DB::raw('SUM(details.base_qty) as base_qty'),'invoice_header.created_at')
					->where('invoice_header.is_counter','=','0')
					->whereDate('invoice_header.created_at','>=',$fromdate1)
					->whereDate('invoice_header.created_at','<=',$todate1)
					->orderBy('invoice_header.id','DESC')
					->groupBy('details.header_id')
                    ->get();
					 
			  }
			 if($type1==3)
			  {
				$get_invoice=DB::table('tbl_route_invoice_header as invoice_header')
			        ->leftJoin('tbl_route_invoice_details as details','invoice_header.id','=','details.header_id')
					->leftJoin('tbl_customer','invoice_header.customer_name','=','tbl_customer.id')
					->select('invoice_header.counter_sales_code as company_invoice_number','invoice_header.total_invoice_value','tbl_customer.customer_code','tbl_customer.customer_name',DB::raw("'Counter Sale' as type1"),DB::raw('SUM(details.base_qty) as base_qty'),'invoice_header.created_at')
					->where('invoice_header.is_counter','=','1')
					->whereDate('invoice_header.created_at','>=',$fromdate1)
					->whereDate('invoice_header.created_at','<=',$todate1)
					->orderBy('invoice_header.id','DESC')
					->groupBy('details.header_id')
					->get();
					 
			  }
			  if($type1==0){

				$get_invoice = DB::table('tbl_company_invoice_header as invoice_header')
					->leftJoin('tbl_company_order_header as header', 'invoice_header.order_id', '=', 'header.id')
			        ->leftJoin('tbl_company_invoice_details as details','invoice_header.id','=','details.header_id')
					->leftJoin('tbl_customer', 'header.customer_id', '=', 'tbl_customer.id')
					->select(
						'invoice_header.company_invoice_number',
						'invoice_header.total_invoice_value',
						'tbl_customer.customer_code',
						'tbl_customer.customer_name',
						DB::raw("'Direct' as type1"),DB::raw('SUM(details.base_qty) as base_qty'),'invoice_header.created_at'
					)
					->whereDate('header.created_at', '>=', $fromdate1)
					->whereDate('header.created_at', '<=', $todate1)
					->groupBy('details.header_id')

					->union(DB::table('tbl_route_invoice_header as invoice_header')
			        ->leftJoin('tbl_route_invoice_details as details','invoice_header.id','=','details.header_id')
					->leftJoin('tbl_customer', 'invoice_header.customer_name', '=', 'tbl_customer.id')
						->select(
							'invoice_header.invoice_number as company_invoice_number',
							'invoice_header.total_invoice_value',
							'tbl_customer.customer_code',
							'tbl_customer.customer_name',
							DB::raw("'Route Invoice' as type1"),DB::raw('SUM(details.base_qty) as base_qty'),'invoice_header.created_at'
						)
						->where('invoice_header.is_counter', '=', '0')
						->whereDate('invoice_header.created_at', '>=', $fromdate1)
						->whereDate('invoice_header.created_at', '<=', $todate1)
					    ->groupBy('details.header_id')
					)

					->union(DB::table('tbl_route_invoice_header as invoice_header')
			        ->leftJoin('tbl_route_invoice_details as details','invoice_header.id','=','details.header_id')
					->leftJoin('tbl_customer', 'invoice_header.customer_name', '=', 'tbl_customer.id')
						->select(
							'invoice_header.counter_sales_code as company_invoice_number',
							'invoice_header.total_invoice_value',
							'tbl_customer.customer_code',
							'tbl_customer.customer_name',
							DB::raw("'Counter Sale' as type1"),DB::raw('SUM(details.base_qty) as base_qty'),'invoice_header.created_at'
						)
						->where('invoice_header.is_counter', '=', '1')
						->whereDate('invoice_header.created_at', '>=', $fromdate1)
						->whereDate('invoice_header.created_at', '<=', $todate1)
					    ->groupBy('details.header_id')
					)
                    ->orderBy('company_invoice_number', 'DESC')
					->get();
				 
			  }
			  
	  return view('export.report.total_invoice_report_export_data',compact('get_invoice','v_type1'));
				 
    }
	
 }
