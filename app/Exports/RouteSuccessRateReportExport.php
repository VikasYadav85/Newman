<?php

namespace App\Exports;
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
use Session;
 
class RouteSuccessRateReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
{
   
 
	//protected $report_with;
	protected $route;
	protected $region;
	protected $subregion;
	protected $warehouse;  
	protected $fromdate;
	protected $todate;
	 
	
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
                   
                $event->sheet->getStyle('A6:M6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                        
                    ]  
				]); 
				 
	 }
        ];
    }
    function __construct($route1,$region1,$subregion1,$warehouse1,$fromdate1,$todate1) 
	{
          $this->route1 = $route1;
          $this->region1 = $region1;
		  $this->subregion1 = $subregion1;
		  $this->warehouse1 = $warehouse1;
          $this->fromdate1 = $fromdate1;
          $this->todate1 = $todate1; 
    } 
    /** 
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
          
        $excludeId = 25;
        $query = DB::table('tbl_daily_route_plans as d')
            ->select('d.id as daily_id','d.route_id','d.salesman_id','d.customer_id','salesman_id1.salesman_name','d.plan_visite','d.shop_open',DB::raw('DATE(d.created_at) as date'),'d.sold_customer','d.total_planned_customer','route1.route_name','route1.route_code','warehouse1.warehouse_name','salesman_id1.salesman_type_id') 
            ->leftjoin('tbl_route as route1','d.route_id','=','route1.id')
            ->leftjoin('tbl_warehouse as warehouse1','route1.warehouse_id','=','warehouse1.id')
            ->leftjoin('tbl_salesman as salesman_id1','d.salesman_id','=','salesman_id1.id');
             
                if ($this->fromdate1 && $this->todate1) {
                    $query->whereBetween(DB::raw("(STR_TO_DATE(d.created_at,'%Y-%m-%d'))"),[$this->fromdate1,$this->todate1]);
                }  
                if ($this->region1) {
                    $query->whereIn('d.region_id', explode(",",$this->region1));
                }
                if ($this->subregion1) {
                    $query->whereIn('d.sub_region_id', explode(",",$this->subregion1));
                }
                if ($this->route1) {
                    $query->whereIn('d.route_id', explode(",",$this->route1));
                }
                if ($this->warehouse1) {
                    $query->where('route1.warehouse_id', explode(",",$this->warehouse1));
                }
                if ($excludeId) {
                    $query->whereNotIn('salesman_id1.salesman_type_id', [$excludeId]);
                }

                $get_route_success = $query->groupBy('d.salesman_id','date')->get();				
             					 
                $final_data   = array();          
                $success_rate_total =0;	
                $call_comp_rate_total =0;			
                $totalCost=[];
                $planCost=[];
                $unplaneCost=[];
                $closedCost=[];
                $soldCost=[];		

                foreach($get_route_success as $key => $row) 
	                 {
						  
						$salesman_id = $row->salesman_id ?? null;
						$data1 = $row->total_planned_customer ?? null;
						$plan_visite = $row->plan_visite ?? null;
					    $total_unvisited = $row->plan_visite ?? null;
						$closed = $row->shop_open ?? null;
						$sold = $row->sold_customer ?? null;
 

							$query = DB::table('tbl_daily_route_plans as d')
								->select(DB::raw('COUNT(d.shop_open) as shop_open_count'),DB::raw('DATE(d.created_at) as date')) 
								->where('d.salesman_id',$salesman_id)
								->where('d.shop_open','=',1)
								->whereBetween(DB::raw("(STR_TO_DATE(d.created_at,'%Y-%m-%d'))"),[$this->fromdate1,$this->todate1]);
								if ($this->region1) {
									$query->whereIn('d.region_id', explode(",",$this->region1));
								}
								if ($this->subregion1) {
									$query->whereIn('d.sub_region_id', explode(",",$this->subregion1));
								}
								if ($this->route1) {
									$query->whereIn('d.route_id', explode(",",$this->route1));
								}
								$close_shop =$query->groupBy('d.customer_id','date')->get();

								// $count3 = count($close_shop);
								$count3 = $close_shop->sum('shop_open_count');

								 

							 $query = DB::table('tbl_daily_route_plans as d')
								->select(DB::raw('COUNT(d.plan_visite) as plan_visite_count1'),DB::raw('DATE(d.created_at) as date')) 
								->where('d.salesman_id',$salesman_id)
								->where('d.plan_visite','=',1)
								->whereBetween(DB::raw("(STR_TO_DATE(d.created_at,'%Y-%m-%d'))"),[$this->fromdate1,$this->todate1]);
								if ($this->region1) {
									$query->whereIn('d.region_id', explode(",",$this->region1));
								}
								if ($this->subregion1) {
									$query->whereIn('d.sub_region_id', explode(",",$this->subregion1));
								}
								if ($this->route1) {
									$query->whereIn('d.route_id', explode(",",$this->route1));
								}
								
								$visit=$query->groupBy('d.customer_id','date')->get();
								$count1 = count($visit);

							 $query = DB::table('tbl_daily_route_plans as d')
								->select(DB::raw('COUNT(d.plan_visite) as plan_visite_count1'),DB::raw('DATE(d.created_at) as date')) 
								->where('d.salesman_id',$salesman_id)
								->where('d.plan_visite','=',0)
								->whereBetween(DB::raw("(STR_TO_DATE(d.created_at,'%Y-%m-%d'))"),[$this->fromdate1,$this->todate1]);
								if ($this->region1) {
									$query->whereIn('d.region_id', explode(",",$this->region1));
								}
								if ($this->subregion1) {
									$query->whereIn('d.sub_region_id', explode(",",$this->subregion1));
								}
								if ($this->route1) {
									$query->whereIn('d.route_id', explode(",",$this->route1));
								}
								
								$unvisit=$query->groupBy('d.customer_id','date')->get();
								// $count1 = count($visit);
							 $unplannecount1 = $unvisit->sum('plan_visite_count1');
                                
						    $query = DB::table('tbl_daily_route_plans as d')
								->select(DB::raw('COUNT(d.sold_customer) as sold_customer_count1'),DB::raw('DATE(d.created_at) as date'),'d.customer_id') 
								->where('d.salesman_id',$salesman_id)
								->where('d.sold_customer','=',1)
								->whereBetween(DB::raw("(STR_TO_DATE(d.created_at,'%Y-%m-%d'))"),[$this->fromdate1,$this->todate1]);
								if ($this->region1) {
									$query->whereIn('d.region_id', explode(",",$this->region1));
								}
								if ($this->subregion1) {
									$query->whereIn('d.sub_region_id', explode(",",$this->subregion1));
								}
								if ($this->route1) {
									$query->whereIn('d.route_id', explode(",",$this->route1));
								}
								$sol_customer =$query->groupBy('d.customer_id','date')->get();
                                
								$count2 = count($sol_customer);
							 
								if ($salesman_id != null) {
									$totalCost[$salesman_id] = isset($totalCost[$salesman_id]) ? $totalCost[$salesman_id] + $data1 : $data1;
							  }
	 
							  $notvis=$totalCost[$salesman_id]-$count1;
							  $total_visite=$count1+$unplannecount1;
  
							  if($count1 != 0)
							  {    
								  $success_rate_total = ($count2/$total_visite)*100 ;							
							  }
							 else
							  {    
								  $success_rate_total = 0;
							  }
					  
							 if($row->total_planned_customer != 0)
							  {    
								  $call_comp_rate_total = ($count1 / $totalCost[$salesman_id])*100;
							  }
							 else
							  {    
								  $call_comp_rate_total = 0;
							  }
	  
	 
							  if($row->total_planned_customer != 0)
							  {    
								  $call_comp_rate_total1 = ($total_visite / $totalCost[$salesman_id])*100;
							  }
							 else
							  {    
								  $call_comp_rate_total1 = 0;
							  }
  
							 $data                                         = $row->salesman_id;
							 $final_data['salesman_id'][$data]             = $row->salesman_id;	
							 $final_data['total_unvisited'][$data]         = abs($notvis);
							 $final_data['closed'][$data]                  = $count3;
							 $final_data['plan_visite'][$data]             = $count1; 
							 $final_data['unplanne'][$data]                = $unplannecount1; 
							 $final_data['total_visite'][$data]            = $total_visite; 
							 $final_data['total_planned_customer'][$data]  = $totalCost[$salesman_id];
							 $final_data['sold_customer'][$data]           = $count2;
							 $final_data['salesman_name'] [$data]          = $row->salesman_name;
							 $final_data['route_name'][$data]              = $row->route_name;
							 $final_data['warehouse_name'][$data]          = $row->warehouse_name;
							 $final_data['route_code'][$data]              = $row->route_code;	
							 $final_data['daily_id'][$data]                = $row->daily_id;	
							 $final_data['route_id'][$data]                = $row->route_id;	
							// $final_data['region_id'][$data]               = $row->region_id;	
							// $final_data['sub_region_id'][$data]           = $row->sub_region_id;	
							 $final_data['success_rate_total'][$data]      = round($success_rate_total,2);	
							 $final_data['call_comp_rate_total'][$data]    = round($call_comp_rate_total,2);	
							 $final_data['call_comp_rate_total1'][$data]   = round($call_comp_rate_total1,2);	

	               }
				   
	 return view('export.report.route_success_rate_report_export',compact('final_data','total_unvisited','success_rate_total','call_comp_rate_total','unplaneCost','closedCost','planCost','totalCost','soldCost')); 
  }
	
 }  