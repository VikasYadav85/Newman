<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing; 
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use DateTime;
use DateInterval;
use PDF;
use Illuminate\Support\Facades\DB;
use Session;
class CustomerVisitReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
{ 
    


    protected $fromdate1;
    protected $todate1; 
    protected $region1;
    protected $subregion1;
    // protected $distributor1;
	protected $warehouse1;
	protected $route1;



	public function drawings()
    {  $company_details = DB::table('tbl_company')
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
                $event-> sheet->mergeCells('A1:Z5');
                   
                $event->sheet->getStyle('A6:Z6')->applyFromArray ([ 
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true, 
							]  
					]);  
				}
        ];
    } 
  
    function __construct($fromdate1,$todate1,$region1,$subregion1,$warehouse1,$route1) { 

          $this->fromdate = $fromdate1; 
          $this->todate = $todate1;
          $this->region = $region1; 
          $this->subregion = $subregion1; 
        //   $this->all_distributor = $distributor1;
          $this->all_warehouse = $warehouse1;
          $this->route = $route1; 

    }  
    public function view(): View
    { 
 
        $region_explode = explode(',',$this->region);
		$subregion_explode = explode(',',$this->subregion);
		// $distributor_explode = explode(',',$this->all_distributor);
		$warehouse_explode = explode(',',$this->all_warehouse);
		$route_explode = explode(',',$this->route);

		$query = DB::table('tbl_daily_route_plans as drp')
		->leftJoin('tbl_route as rt','drp.route_id','=','rt.id')
		->leftJoin('tbl_salesman as smn','drp.salesman_id','=','smn.id')
		->leftJoin('tbl_customer as distributor','drp.customer_id','=','distributor.id')
		->leftJoin('tbl_customer as cstm','drp.customer_id','=','cstm.id')
		->leftJoin('tbl_region as rg','drp.region_id','=','rg.id')
		->leftJoin('tbl_sub_region as srg','drp.sub_region_id','=','srg.id')
		->select(
			'drp.created_at',
			'rt.route_code',
			'rt.route_name',
			'cstm.customer_name',
			'cstm.latitude as customer_lat',
			'cstm.longitude as customer_lang',
			'smn.salesman_code',
			'smn.salesman_name',
			'distributor.customer_code as distributor_code',
			'distributor.customer_name as distributor_name',
			'drp.check_in_time',
			'drp.check_out_time',
			'drp.shop_open',
			'drp.lat as salesman_lat',
			'drp.long as salesman_long',
			'drp.plan_visite',
			'drp.used_pass'
		)
		->whereDate('drp.created_at','>=',$this->fromdate)
		->whereDate('drp.created_at','<=',$this->todate)
		->whereIn('rg.id',$region_explode)
		->whereIn('srg.id',$subregion_explode)
		->whereIn('rt.id',$route_explode)
		->get();

        $final_array = array();

        foreach($query as $key => $data){

			$check_in = $data->check_in_time;
			$check_out = $data->check_out_time;
			$check_in_date = new DateTime($check_in);
			$check_out_date = new DateTime($check_out);
			if($check_out <= $check_in){
				$check_out_date->add(new DateInterval("P1D"));
			}
			$time_spent = ($check_out_date->diff($check_in_date))->format("%H:%I");


			$lat1 = $data->customer_lat;
			$lon1 = $data->customer_lang;
			$lat2 = $data->salesman_lat;
			$lon2 = $data->salesman_long;
			$theta = $lon1 - $lon2;
			$dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
			$dist = acos($dist);
			$dist = rad2deg($dist);
			$miles= $dist * 60 * 1.1515;
			$unit = 'K';
			$km   = number_format($miles*1.609344*1000,1);


            $final_array[$key]['date_time'] = $data->created_at;
            $final_array[$key]['route'] = $data->route_name;
            $final_array[$key]['customer_name'] = $data->customer_name;
            $final_array[$key]['salesman_name'] = $data->salesman_name;
            $final_array[$key]['distributor'] = $data->distributor_name;
            $final_array[$key]['start_time'] = $data->check_in_time;
            $final_array[$key]['end_time'] = $data->check_out_time;
            $final_array[$key]['time_spent'] = $time_spent;
            $final_array[$key]['distance'] = $km;
        }
        
        
	 return view('export.customer_visit_report',compact('final_array'));   
  }
}
 
   