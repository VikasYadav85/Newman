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
use Carbon\Carbon;

use Session;
class MaterialWiseSaleReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents   
   {
	
	protected $fromdate1;
	protected $todate1;
	protected $type1;
	protected $v_type1;
	protected $group_type1;
	protected $brand_type1;
	protected $material_type1;
	protected $category_type1;
	  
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
	
    function __construct($fromdate1,$todate1,$type1,$v_type1,$group_type1,$brand_type1,$material_type1,$category_type1) {
           $this->fromdate1      = $fromdate1 ;
           $this->todate1        = $todate1 ;
           $this->type1          = $type1 ;
           $this->v_type1        = $v_type1 ;
           $this->group_type1    = $group_type1 ;
           $this->brand_type1    = $brand_type1 ;
           $this->material_type1 = $material_type1 ;
           $this->category_type1 = $category_type1 ;
	  }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
		$fromdate1      = $this->fromdate1;
		$todate1        = $this->todate1;
		$type1          = $this->type1;
		$v_type1        = $this->v_type1;
		$group_type1    = $this->group_type1;
		$brand_type1    = $this->brand_type1;
		$material_type1 = $this->material_type1;
		$category_type1 = $this->category_type1;

		if($type1==1)
		 {
			$query = DB::table('tbl_company_invoice_details as details')
			->leftJoin('tbl_company_invoice_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
			->leftJoin('tbl_company_order_header as header', 'invoice_header.order_id', '=', 'header.id')
			->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
			->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
			->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
			->select('invoice_header.id as ids', 'invoice_header.company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code', 'tbl_material_master.material_name', DB::raw("'sale_id' as id"), DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'),DB::raw("'Invoice' as record_type"));
		
			if ($fromdate1) {
				$query->whereDate('header.created_at', '>=', $fromdate1);
			}
			if ($todate1) {
				$query->whereDate('header.created_at', '<=', $todate1);
			}
			if ($group_type1 != 0) {
				$query->whereIn('tbl_material_master.material_category_id', explode(",", $group_type1));
			}
			if ($brand_type1 != 0) {
				$query->whereIn('tbl_material_master.brand', explode(",", $brand_type1));
			}
			if ($material_type1 != 0) {
				$query->whereIn('details.material_id', explode(",", $material_type1));
			}
			if ($category_type1 != 0) {
				$query->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type1));
			}
			$query->groupBy('details.material_id', 'details.header_id');
			
		$query1 = DB::table('tbl_return_order_detail as details')
			->leftJoin('tbl_return_order_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
			->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
			->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
			->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
			->select('invoice_header.id as ids', 'invoice_header.return_order_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'sale_id' as id"), DB::raw('SUM(details.total) as total'), DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Return' as record_type"));
		
			if ($fromdate1) {
				$query1->whereDate('invoice_header.created_at', '>=', $fromdate1);
			}
			if ($todate1) {
				$query1->whereDate('invoice_header.created_at', '<=', $todate1);
			}
			if ($group_type1 != 0) {
				$query1->whereIn('tbl_material_master.material_category_id', explode(",", $group_type1));
			}
			if ($brand_type1 != 0) {
				$query1->whereIn('tbl_material_master.brand', explode(",", $brand_type1));
			}
			if ($material_type1 != 0) {
				$query1->whereIn('details.material_id', explode(",", $material_type1));
			}
			if ($category_type1 != 0) {
				$query1->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type1));
			}
		   $query1->groupBy('details.material_id', 'details.header_id');
	
		$query2 = DB::table('tbl_company_order_detail as details')
			->leftJoin('tbl_company_order_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
			->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
			->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
			->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
			->select('invoice_header.id as ids','invoice_header.company_order_number as company_invoice_number','invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'sale_id' as id"),DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Sale' as record_type"));
		
			if ($fromdate1) {
				$query2->whereDate('invoice_header.created_at', '>=', $fromdate1);
			}
			if ($todate1) {
				$query2->whereDate('invoice_header.created_at', '<=', $todate1);
			}
			if ($group_type1 != 0) {
				$query2->whereIn('tbl_material_master.material_category_id', explode(",", $group_type1));
			}
			if ($brand_type1 != 0) {
				$query2->whereIn('tbl_material_master.brand', explode(",", $brand_type1));
			}
			if ($material_type1 != 0) {
				$query2->whereIn('details.material_id', explode(",", $material_type1));
			}
			if ($category_type1 != 0) {
				$query2->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type1));
			}
			$query2->groupBy('details.material_id', 'details.header_id');
			
			$finalQuery = $query->union($query1)->union($query2);
			$result = $finalQuery->get();
					  
		 }
			 if($type1==2)
			  {
			    $query = DB::table('tbl_route_invoice_details as details')
				    ->leftJoin('tbl_route_invoice_header as invoice_header','details.header_id','=','invoice_header.id')
                    ->leftJoin('tbl_material_master', 'details.material_code', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.invoice_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code', 'tbl_material_master.material_name', DB::raw("'sale_id' as id"), DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'),DB::raw("'Invoice' as record_type"))
					->where('invoice_header.is_counter','=','0');
				
					if ($fromdate1) {
						$query->whereDate('invoice_header.created_at', '>=', $fromdate1);
					}
					if ($todate1) {
						$query->whereDate('invoice_header.created_at', '<=', $todate1);
					}
					if ($group_type1 != 0) {
						$query->whereIn('tbl_material_master.material_category_id', explode(",", $group_type1));
					}
					if ($brand_type1 != 0) {
						$query->whereIn('tbl_material_master.brand', explode(",", $brand_type1));
					}
					if ($material_type1 != 0) {
						$query->whereIn('details.material_code', explode(",", $material_type1));
					}
					if ($category_type1 != 0) {
						$query->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type1));
					}
					$query->groupBy('details.material_code', 'details.header_id');
					
			    $query1 = DB::table('tbl_return_sales_details as details')
					->leftJoin('tbl_return_sales_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.return_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'sale_id' as id"), DB::raw('SUM(details.total) as total'), DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Return' as record_type"));
				 
					if ($fromdate1) {
						$query1->whereDate('invoice_header.created_at', '>=', $fromdate1);
					}
					if ($todate1) {
						$query1->whereDate('invoice_header.created_at', '<=', $todate1);
					}
					if ($group_type1 != 0) {
						$query1->whereIn('tbl_material_master.material_category_id', explode(",", $group_type1));
					}
					if ($brand_type1 != 0) {
						$query1->whereIn('tbl_material_master.brand', explode(",", $brand_type1));
					}
					if ($material_type1 != 0) {
						$query1->whereIn('details.material_id', explode(",", $material_type1));
					}
					if ($category_type1 != 0) {
						$query1->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type1));
					}
			       $query1->groupBy('details.material_id', 'details.header_id');
			
			    $query2 = DB::table('tbl_route_order_details as details')
					->leftJoin('tbl_route_order_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids','invoice_header.order_number as company_invoice_number','invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'sale_id' as id"),DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Sale' as record_type"));
				
					if ($fromdate1) {
						$query2->whereDate('invoice_header.created_at', '>=', $fromdate1);
					}
					if ($todate1) {
						$query2->whereDate('invoice_header.created_at', '<=', $todate1);
					}
					if ($group_type1 != 0) {
						$query2->whereIn('tbl_material_master.material_category_id', explode(",", $group_type1));
					}
					if ($brand_type1 != 0) {
						$query2->whereIn('tbl_material_master.brand', explode(",", $brand_type1));
					}
					if ($material_type1 != 0) {
						$query2->whereIn('details.material_id', explode(",", $material_type1));
					}
					if ($category_type1 != 0) {
						$query2->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type1));
					}
					$query2->groupBy('details.material_id', 'details.header_id');
					
					$finalQuery = $query->union($query1)->union($query2);
					$result = $finalQuery->get();
			  }
			 if($type1==3)
			  {
				$query = DB::table('tbl_route_invoice_details as details')
				    ->leftJoin('tbl_route_invoice_header as invoice_header','details.header_id','=','invoice_header.id')
                    ->leftJoin('tbl_material_master', 'details.material_code', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.invoice_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code', 'tbl_material_master.material_name', DB::raw("'sale_id' as id"), DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'),DB::raw("'Invoice' as record_type"))
					->where('invoice_header.is_counter','=','1');
				
					if ($fromdate1) {
						$query->whereDate('invoice_header.created_at', '>=', $fromdate1);
					}
					if ($todate1) {
						$query->whereDate('invoice_header.created_at', '<=', $todate1);
					}
					if ($group_type1 != 0) {
						$query->whereIn('tbl_material_master.material_category_id', explode(",", $group_type1));
					}
					if ($brand_type1 != 0) {
						$query->whereIn('tbl_material_master.brand', explode(",", $brand_type1));
					}
					if ($material_type1 != 0) {
						$query->whereIn('details.material_code', explode(",", $material_type1));
					}
					if ($category_type1 != 0) {
						$query->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type1));
					}
					$query->groupBy('details.material_code', 'details.header_id');
					
			    $query1 = DB::table('tbl_return_sales_details as details')
					->leftJoin('tbl_return_sales_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.return_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'sale_id' as id"), DB::raw('SUM(details.total) as total'), DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Return' as record_type"));
				 
					if ($fromdate1) {
						$query1->whereDate('invoice_header.created_at', '>=', $fromdate1);
					}
					if ($todate1) {
						$query1->whereDate('invoice_header.created_at', '<=', $todate1);
					}
					if ($group_type1 != 0) {
						$query1->whereIn('tbl_material_master.material_category_id', explode(",", $group_type1));
					}
					if ($brand_type1 != 0) {
						$query1->whereIn('tbl_material_master.brand', explode(",", $brand_type1));
					}
					if ($material_type1 != 0) {
						$query1->whereIn('details.material_id', explode(",", $material_type1));
					}
					if ($category_type1 != 0) {
						$query1->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type1));
					}
			       $query1->groupBy('details.material_id', 'details.header_id');
			
			    $query2 = DB::table('tbl_route_order_details as details')
					->leftJoin('tbl_route_order_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids','invoice_header.order_number as company_invoice_number','invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'sale_id' as id"),DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Sale' as record_type"));
				
					if ($fromdate1) {
						$query2->whereDate('invoice_header.created_at', '>=', $fromdate1);
					}
					if ($todate1) {
						$query2->whereDate('invoice_header.created_at', '<=', $todate1);
					}
					if ($group_type1 != 0) {
						$query2->whereIn('tbl_material_master.material_category_id', explode(",", $group_type1));
					}
					if ($brand_type1 != 0) {
						$query2->whereIn('tbl_material_master.brand', explode(",", $brand_type1));
					}
					if ($material_type1 != 0) {
						$query2->whereIn('details.material_id', explode(",", $material_type1));
					}
					if ($category_type1 != 0) {
						$query2->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type1));
					}
					$query2->groupBy('details.material_id', 'details.header_id');
					
					$finalQuery = $query->union($query1)->union($query2);
					$result = $finalQuery->get();
			  }
			  if($type1==0){

				
				$query = DB::table('tbl_company_invoice_details as details')
					->leftJoin('tbl_company_invoice_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_company_order_header as header', 'invoice_header.order_id', '=', 'header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code', 'tbl_material_master.material_name', DB::raw("'sale_id' as id"), DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'),DB::raw("'Invoice' as record_type"));
				
					if ($fromdate1) {
						$query->whereDate('header.created_at', '>=', $fromdate1);
					}
					if ($todate1) {
						$query->whereDate('header.created_at', '<=', $todate1);
					}
					if ($group_type1 != 0) {
						$query->whereIn('tbl_material_master.material_category_id', explode(",", $group_type1));
					}
					if ($brand_type1 != 0) {
						$query->whereIn('tbl_material_master.brand', explode(",", $brand_type1));
					}
					if ($material_type1 != 0) {
						$query->whereIn('details.material_id', explode(",", $material_type1));
					}
					if ($category_type1 != 0) {
						$query->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type1));
					}
					$query->groupBy('details.material_id', 'details.header_id');
					
			    $query1 = DB::table('tbl_return_order_detail as details')
					->leftJoin('tbl_return_order_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.return_order_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'sale_id' as id"), DB::raw('SUM(details.total) as total'), DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Return' as record_type"));
				
					if ($fromdate1) {
						$query1->whereDate('invoice_header.created_at', '>=', $fromdate1);
					}
					if ($todate1) {
						$query1->whereDate('invoice_header.created_at', '<=', $todate1);
					}
					if ($group_type1 != 0) {
						$query1->whereIn('tbl_material_master.material_category_id', explode(",", $group_type1));
					}
					if ($brand_type1 != 0) {
						$query1->whereIn('tbl_material_master.brand', explode(",", $brand_type1));
					}
					if ($material_type1 != 0) {
						$query1->whereIn('details.material_id', explode(",", $material_type1));
					}
					if ($category_type1 != 0) {
						$query1->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type1));
					}
			       $query1->groupBy('details.material_id', 'details.header_id');
			
			    $query2 = DB::table('tbl_company_order_detail as details')
					->leftJoin('tbl_company_order_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids','invoice_header.company_order_number as company_invoice_number','invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'sale_id' as id"),DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Sale' as record_type"));
				
					if ($fromdate1) {
						$query2->whereDate('invoice_header.created_at', '>=', $fromdate1);
					}
					if ($todate1) {
						$query2->whereDate('invoice_header.created_at', '<=', $todate1);
					}
					if ($group_type1 != 0) {
						$query2->whereIn('tbl_material_master.material_category_id', explode(",", $group_type1));
					}
					if ($brand_type1 != 0) {
						$query2->whereIn('tbl_material_master.brand', explode(",", $brand_type1));
					}
					if ($material_type1 != 0) {
						$query2->whereIn('details.material_id', explode(",", $material_type1));
					}
					if ($category_type1 != 0) {
						$query2->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type1));
					}
					$query2->groupBy('details.material_id', 'details.header_id');
					
					$finalQuery1 = $query->union($query1)->union($query2);
					// $result = $finalQuery->get();


					$query3 = DB::table('tbl_route_invoice_details as details')
				    ->leftJoin('tbl_route_invoice_header as invoice_header','details.header_id','=','invoice_header.id')
                    ->leftJoin('tbl_material_master', 'details.material_code', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.invoice_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code', 'tbl_material_master.material_name', DB::raw("'sale_id' as id"), DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'),DB::raw("'Invoice' as record_type"))
					->where('invoice_header.is_counter','=','0');
				
					if ($fromdate1) {
						$query3->whereDate('invoice_header.created_at', '>=', $fromdate1);
					}
					if ($todate1) {
						$query3->whereDate('invoice_header.created_at', '<=', $todate1);
					}
					if ($group_type1 != 0) {
						$query3->whereIn('tbl_material_master.material_category_id', explode(",", $group_type1));
					}
					if ($brand_type1 != 0) {
						$query3->whereIn('tbl_material_master.brand', explode(",", $brand_type1));
					}
					if ($material_type1 != 0) {
						$query3->whereIn('details.material_code', explode(",", $material_type1));
					}
					if ($category_type1 != 0) {
						$query3->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type1));
					}
					$query3->groupBy('details.material_code', 'details.header_id');
					
			    $query4 = DB::table('tbl_return_sales_details as details')
					->leftJoin('tbl_return_sales_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.return_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'sale_id' as id"), DB::raw('SUM(details.total) as total'), DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Return' as record_type"));
				 
					if ($fromdate1) {
						$query4->whereDate('invoice_header.created_at', '>=', $fromdate1);
					}
					if ($todate1) {
						$query4->whereDate('invoice_header.created_at', '<=', $todate1);
					}
					if ($group_type1 != 0) {
						$query4->whereIn('tbl_material_master.material_category_id', explode(",", $group_type1));
					}
					if ($brand_type1 != 0) {
						$query4->whereIn('tbl_material_master.brand', explode(",", $brand_type1));
					}
					if ($material_type1 != 0) {
						$query4->whereIn('details.material_id', explode(",", $material_type1));
					}
					if ($category_type1 != 0) {
						$query4->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type1));
					}
			       $query4->groupBy('details.material_id', 'details.header_id');
			
			    $query5 = DB::table('tbl_route_order_details as details')
					->leftJoin('tbl_route_order_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids','invoice_header.order_number as company_invoice_number','invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'sale_id' as id"),DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Sale' as record_type"));
				
					if ($fromdate1) {
						$query5->whereDate('invoice_header.created_at', '>=', $fromdate1);
					}
					if ($todate1) {
						$query5->whereDate('invoice_header.created_at', '<=', $todate1);
					}
					if ($group_type1 != 0) {
						$query5->whereIn('tbl_material_master.material_category_id', explode(",", $group_type1));
					}
					if ($brand_type1 != 0) {
						$query5->whereIn('tbl_material_master.brand', explode(",", $brand_type1));
					}
					if ($material_type1 != 0) {
						$query5->whereIn('details.material_id', explode(",", $material_type1));
					}
					if ($category_type1 != 0) {
						$query5->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type1));
					}
					$query5->groupBy('details.material_id', 'details.header_id');
					
					$finalQuery2 = $query3->union($query4)->union($query5);
					// $result1 = $finalQuery1->get();
				 

					$query6 = DB::table('tbl_route_invoice_details as details')
				    ->leftJoin('tbl_route_invoice_header as invoice_header','details.header_id','=','invoice_header.id')
                    ->leftJoin('tbl_material_master', 'details.material_code', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.invoice_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code', 'tbl_material_master.material_name', DB::raw("'sale_id' as id"), DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'),DB::raw("'Invoice' as record_type"))
					->where('invoice_header.is_counter','=','1');
				
					if ($fromdate1) {
						$query6->whereDate('invoice_header.created_at', '>=', $fromdate1);
					}
					if ($todate1) {
						$query6->whereDate('invoice_header.created_at', '<=', $todate1);
					}
					if ($group_type1 != 0) {
						$query6->whereIn('tbl_material_master.material_category_id', explode(",", $group_type1));
					}
					if ($brand_type1 != 0) {
						$query6->whereIn('tbl_material_master.brand', explode(",", $brand_type1));
					}
					if ($material_type1 != 0) {
						$query6->whereIn('details.material_code', explode(",", $material_type1));
					}
					if ($category_type1 != 0) {
						$query6->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type1));
					}
					$query6->groupBy('details.material_code', 'details.header_id');
					
			    $query7 = DB::table('tbl_return_sales_details as details')
					->leftJoin('tbl_return_sales_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.return_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'sale_id' as id"), DB::raw('SUM(details.total) as total'), DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Return' as record_type"));
				 
					if ($fromdate1) {
						$query7->whereDate('invoice_header.created_at', '>=', $fromdate1);
					}
					if ($todate1) {
						$query7->whereDate('invoice_header.created_at', '<=', $todate1);
					}
					if ($group_type1 != 0) {
						$query7->whereIn('tbl_material_master.material_category_id', explode(",", $group_type1));
					}
					if ($brand_type1 != 0) {
						$query7->whereIn('tbl_material_master.brand', explode(",", $brand_type1));
					}
					if ($material_type1 != 0) {
						$query7->whereIn('details.material_id', explode(",", $material_type1));
					}
					if ($category_type1 != 0) {
						$query7->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type1));
					}
			       $query7->groupBy('details.material_id', 'details.header_id');
			
			    $query8 = DB::table('tbl_route_order_details as details')
					->leftJoin('tbl_route_order_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids','invoice_header.order_number as company_invoice_number','invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'sale_id' as id"),DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Sale' as record_type"));
				
					if ($fromdate1) {
						$query8->whereDate('invoice_header.created_at', '>=', $fromdate1);
					}
					if ($todate1) {
						$query8->whereDate('invoice_header.created_at', '<=', $todate1);
					}
					if ($group_type1 != 0) {
						$query8->whereIn('tbl_material_master.material_category_id', explode(",", $group_type1));
					}
					if ($brand_type1 != 0) {
						$query8->whereIn('tbl_material_master.brand', explode(",", $brand_type1));
					}
					if ($material_type1 != 0) {
						$query8->whereIn('details.material_id', explode(",", $material_type1));
					}
					if ($category_type1 != 0) {
						$query8->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type1));
					}
					$query8->groupBy('details.material_id', 'details.header_id');
					
					$finalQuery3 = $query6->union($query7)->union($query8);
					$finaldata=$finalQuery1->union($finalQuery2)->union($finalQuery3);
				    $result = $finaldata->get();
    
			  }
			  
	  return view('export.report.material_wise_sale_report_export_data',compact('result','v_type1'));
				 
    }
	
 }
