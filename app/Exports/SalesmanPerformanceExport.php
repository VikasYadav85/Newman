<?php

namespace App\Exports;
use App\user;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing; 
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Session;

class SalesmanPerformanceExport implements FromView,ShouldAutoSize,WithDrawings,WithCustomStartCell,WithEvents 
  {
	
	protected $year;
    protected $month;
	protected $region;
	protected $subregion;

    function __construct($year,$month,$region,$subregion) {
        $this->year = $year;
        $this->month = $month;
		$this->region = $region;
        $this->subregion = $subregion;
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
                   
                 $event->sheet->getStyle('A6:D6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                        
                    ],
				 'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => 25,25,112 ,
                         ],           
                    ]
				    
				]); 
				 
	 }
        ];
    }
	 
    /**
    * @return \Illuminate\Support\Collection
    */
     public function view(): View
    {
		if($this->region=='')
		  { 
		  if($this->month=='0')
		    {
			  
			  $get_data1 = DB::table('tbl_route_invoice_header')
				->leftJoin('tbl_salesman', 'tbl_route_invoice_header.salesman_id', '=', 'tbl_salesman.id')
				->leftJoin('tbl_warehouse', 'tbl_route_invoice_header.warehouse_id', '=', 'tbl_warehouse.id')
				->leftJoin('tbl_route_invoice_details', 'tbl_route_invoice_header.id', '=', 'tbl_route_invoice_details.header_id')
		        ->select(DB::raw('SUM(tbl_route_invoice_header.total_invoice_value) as total_invoice'),DB::raw('sum(tbl_route_invoice_details.base_qty) as base_quantity'),'tbl_salesman.salesman_name as sales_name','tbl_salesman.id as salesman_id','tbl_salesman.salesman_code','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name')
				
				->groupBy('tbl_route_invoice_header.salesman_id','tbl_route_invoice_header.warehouse_id') 
				->whereYear('tbl_route_invoice_header.created_at', $this->year)
				->get();  
		      //dd($get_data1);
		      	
	        }	
         else
	        {	
               $get_data1 = DB::table('tbl_route_invoice_header')
				    ->leftJoin('tbl_salesman', 'tbl_route_invoice_header.salesman_id', '=', 'tbl_salesman.id')
					->leftJoin('tbl_warehouse', 'tbl_route_invoice_header.warehouse_id', '=', 'tbl_warehouse.id')
					->leftJoin('tbl_route_invoice_details', 'tbl_route_invoice_header.id', '=', 'tbl_route_invoice_details.header_id')
					->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) as total_invoice'),DB::raw('sum(tbl_route_invoice_details.base_qty) as base_quantity'),'tbl_salesman.salesman_name as sales_name','tbl_salesman.id as salesman_id','tbl_salesman.salesman_code','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name')
					->orderBy(DB::raw('sum(tbl_route_invoice_header.total_invoice_value)'),'desc')
					->groupBy('tbl_route_invoice_header.salesman_id','tbl_route_invoice_header.warehouse_id') 
					->whereYear('tbl_route_invoice_header.created_at', $this->year)
					->whereMonth('tbl_route_invoice_header.created_at', $this->month)
					->get();	  
		     
		  }
	}
else{
	
	 if($this->sub_region='')
	  {
		if($this->sub_region!='0')
		{
		  $agent_name     = array(); 
		  $agent_id     = array(); 
		  $get_data1 = DB::table('tbl_sub_region')
		  ->select('tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_sub_region.id')
		  ->where('tbl_sub_region.status','=','active')
		  ->where('tbl_sub_region.id','=',$this->sub_region)->get();
		  foreach($get_data1 as $key=> $sub_region)
			{
			  $agent_id[]=$sub_region->id;
			}
		 }
	    else  
		{
			$agent_name     = array(); 
			$agent_id     = array(); 
			$get_data1 = DB::table('tbl_sub_region')
			 
			->select('tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_sub_region.id')
			->where('tbl_sub_region.status','=','active')
			->get();
			foreach($get_data1 as $key=> $sub_region)
			  {
				 $agent_id[]=$sub_region->id;
			  }
		}
		
		if($this->month== '0')
			 {
			   $get_data1 = DB::table('tbl_route_invoice_header')
				->leftJoin('tbl_salesman', 'tbl_route_invoice_header.salesman_id', '=', 'tbl_salesman.id')
				->leftJoin('tbl_warehouse', 'tbl_route_invoice_header.warehouse_id', '=', 'tbl_warehouse.id')
				->leftJoin('tbl_route_invoice_details', 'tbl_route_invoice_header.id', '=', 'tbl_route_invoice_details.header_id')
		        ->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) as total_invoice'),DB::raw('sum(tbl_route_invoice_details.base_qty) as base_quantity'),'tbl_salesman.salesman_name as sales_name','tbl_salesman.id as salesman_id','tbl_salesman.salesman_code','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name')
				->orderBy(DB::raw('sum(tbl_route_invoice_header.total_invoice_value)'),'desc')
				->groupBy('tbl_route_invoice_header.salesman_id','tbl_route_invoice_header.warehouse_id') 
				->whereYear('tbl_route_invoice_header.created_at', $this->year)
				->whereIn('tbl_route_invoice_header.subregion_id',$agent_id)
			    ->get();	  
		       
				 }
		     else{
			       $get_data1 = DB::table('tbl_route_invoice_header')
					->leftJoin('tbl_salesman', 'tbl_route_invoice_header.salesman_id', '=', 'tbl_salesman.id')
					->leftJoin('tbl_warehouse', 'tbl_route_invoice_header.warehouse_id', '=', 'tbl_warehouse.id')
					->leftJoin('tbl_route_invoice_details', 'tbl_route_invoice_header.id', '=', 'tbl_route_invoice_details.header_id')
					->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) as total_invoice'),DB::raw('sum(tbl_route_invoice_details.base_qty) as base_quantity'),'tbl_salesman.salesman_name as sales_name','tbl_salesman.id as salesman_id','tbl_salesman.salesman_code','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name')
					->orderBy(DB::raw('sum(tbl_route_invoice_header.total_invoice_value)'),'desc')
					->groupBy('tbl_route_invoice_header.salesman_id','tbl_route_invoice_header.warehouse_id') 
					->whereYear('tbl_route_invoice_header.created_at', $this->year)
					->whereMonth('tbl_route_invoice_header.created_at', $this->month)
					->whereIn('tbl_route_invoice_header.subregion_id', $this->agent_id)
					->get();
			 }	  
	    }
     else{
	        if($this->region!='0')
		    {
			  $agent_name     = array(); 
			  $agent_id     = array(); 
			  $get_data1 = DB::table('tbl_region')
			  ->select('tbl_region.region_code','tbl_region.region_name','tbl_region.id')
			  ->where('tbl_region.status','=','active')
			  ->where('tbl_region.id','=',$this->region)->get();
			  foreach($get_data1 as $key=> $region)
				{
				  $agent_id[]=$region->id;
				}
		    }
	      else  
		    {
				$agent_name     = array(); 
				$this->agent_id     = array(); 
				$get_data1 = DB::table('tbl_region')
				 
				->select('tbl_region.region_code','tbl_region.region_name','tbl_region.id')
				->where('tbl_region.status','=','active')
				->get();
				foreach($get_data1 as $key=> $region)
				  {
					 $agent_id[]=$region->id;
				  }
		    }
	       if($this->month=='0')
			{
			   $get_data1 = DB::table('tbl_route_invoice_header')
				->leftJoin('tbl_salesman', 'tbl_route_invoice_header.salesman_id', '=', 'tbl_salesman.id')
				->leftJoin('tbl_warehouse', 'tbl_route_invoice_header.warehouse_id', '=', 'tbl_warehouse.id')
				->leftJoin('tbl_route_invoice_details', 'tbl_route_invoice_header.id', '=', 'tbl_route_invoice_details.header_id')
		        ->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) as total_invoice'),DB::raw('sum(tbl_route_invoice_details.base_qty) as base_quantity'),'tbl_salesman.salesman_name as sales_name','tbl_salesman.id as salesman_id','tbl_salesman.salesman_code','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name')
				->orderBy(DB::raw('sum(tbl_route_invoice_header.total_invoice_value)'),'desc')
				->groupBy('tbl_route_invoice_header.salesman_id','tbl_route_invoice_header.warehouse_id') 
				->whereYear('tbl_route_invoice_header.created_at', $this->year)
				->whereIn('tbl_route_invoice_header.region_id', $agent_id)
			    ->get();	  
		        
			}
		    else{
			       $get_data1 = DB::table('tbl_route_invoice_header')
					->leftJoin('tbl_salesman', 'tbl_route_invoice_header.salesman_id', '=', 'tbl_salesman.id')
					->leftJoin('tbl_warehouse', 'tbl_route_invoice_header.warehouse_id', '=', 'tbl_warehouse.id')
					->leftJoin('tbl_route_invoice_details', 'tbl_route_invoice_header.id', '=', 'tbl_route_invoice_details.header_id')
					->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) as total_invoice'),DB::raw('sum(tbl_route_invoice_details.base_qty) as base_quantity'),'tbl_salesman.salesman_name as sales_name','tbl_salesman.id as salesman_id','tbl_salesman.salesman_code','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name')
					->orderBy(DB::raw('sum(tbl_route_invoice_header.total_invoice_value)'),'desc')
					->groupBy('tbl_route_invoice_header.salesman_id','tbl_route_invoice_header.warehouse_id') 
					->whereYear('tbl_route_invoice_header.created_at', $this->year)
					->whereMonth('tbl_route_invoice_header.created_at', $this->month)
					->whereIn('tbl_route_invoice_header.region_id', $agent_id)
					->get();	  
		            
				}
	   }
		  
    }
	  return view('export.report.salesman_performance_report_exports', 
		                  ['header' => $get_data1] 
		                   
						  
		            );
  
  }
}
