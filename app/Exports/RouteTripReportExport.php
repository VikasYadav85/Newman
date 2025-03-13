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
use Session;

class RouteTripReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents   
   {
	
	protected $distributor;
	protected $route;
	protected $fromdate;
	protected $todate;
	public $agent_name     = array();
	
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
                   
                $event->sheet->getStyle('A6:S6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                        
                    ]
				 
				    
				]); 
				
				
			/* 	$event->sheet->getStyle('A11:K11')->applyFromArray ([
				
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
				 
				    
				]); */
				 
            
	 }
        ];
    }
	
    function __construct($distributor,$route,$fromdate,$todate) {
          
          $this->distributor = $distributor;
		   $this->route = $route;
          $this->fromdate = $fromdate;
         $this->todate = $todate;
		
		
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
		   $final_array=array();
			$where = " ";
		
			if($this->route != 's'){
			  $where .= " AND trip.route_id  IN ($this->route) ";
			
			}

			// dd($where);
			$get_data = DB::SELECT("SELECT trip.trip_code,trip.id as trip_id,trip.start_time, trip.end_time, route.route_code,route.route_name,warehouse.warehouse_code,warehouse.warehouse_name,salesman.salesman_code,salesman.salesman_name,vehicle.vehicle_number
			
		    FROM tbl_trip_code as trip
			LEFT JOIN tbl_route as route on   route.id =trip.route_id
			LEFT JOIN tbl_warehouse as warehouse on warehouse.id  = route.warehouse_id 
			LEFT JOIN tbl_vehicle as vehicle on vehicle.id = route.vehicle_id  
			LEFT JOIN tbl_salesman as salesman on salesman.id  = trip.salesman_id 
			
		    WHERE date(trip.created_at) >= '".$this->fromdate."' AND  date(trip.created_at) <= '".$this->todate."' 
			AND trip.distributor_id IN (".$this->distributor.") ".$where."
			GROUP BY trip_id");
       
		
			foreach($get_data as $key=> $load){
				
				$load_info = DB::SELECT("SELECT COUNT(sload.id) as load_count,SUM(sload.total_load_value) as load_value
				FROM tbl_route_salesmanload_header as sload
				WHERE sload.trip_id=".$load->trip_id."
		    	GROUP BY sload.trip_id ");
				
				 
				 if($load_info){
				 $final_array[$key][$load->trip_id]['load_total']= $load_info[0]->load_value;
				 $final_array[$key][$load->trip_id]['load_count']= $load_info[0]->load_count;
				}else{
					$final_array[$key][$load->trip_id]['load_total']= 0;
				    $final_array[$key][$load->trip_id]['load_count']= 0;
				}
			
			}
			
			
			foreach($get_data as $key=> $unload){
				
				$unload_info = DB::SELECT("SELECT SUM(unload.unload_total) as unload_total
				FROM tbl_route_unload_header as unload
				WHERE unload.trip_id=".$unload->trip_id."
		    	GROUP BY unload.trip_id ");
				if($unload_info){
				 $final_array[$key][$unload->trip_id]['unload_total']= $unload_info[0]->unload_total;
				}else{
					$final_array[$key][$unload->trip_id]['unload_total']= 0;
				}
			
			}
		
			foreach($get_data as $key=> $expense){
				
				$expense_info = DB::SELECT("SELECT sum(expense.expense_amount) as expense_amount
				FROM tbl_route_expenses as expense
				WHERE expense.trip_id=".$expense->trip_id."
		    	GROUP BY expense.trip_id ");
				
				 if($expense_info){
				  $final_array[$key][$expense->trip_id]['expense_total']= $expense_info[0]->expense_amount;
				}else{
					 $final_array[$key][$expense->trip_id]['expense_total']= 0;
				}
				
			
			}
			
			
			foreach($get_data as $key=> $collection){
				
				$collection_info = DB::SELECT("SELECT SUM(details_collection.paid_amt) as collection_amt 
				FROM tbl_route_collection_header as collection
				LEFT JOIN tbl_route_collection_details as details_collection on details_collection.header_id  = collection.id
				WHERE collection.trip_id=".$collection->trip_id."
		    	GROUP BY collection.trip_id");
				
				if($collection_info){
				  $final_array[$key][$collection->trip_id]['collection_total']= $collection_info[0]->collection_amt;
				}else{
					 $final_array[$key][$collection->trip_id]['collection_total']= 0;
				}
			
			}
		 
	
	 
	  return view('export.report.route_trip_report_export',compact('get_data','final_array'));
					
              
  }
	
 }
