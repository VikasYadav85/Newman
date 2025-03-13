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
 use PDF;
use Illuminate\Support\Facades\DB;
class LoadingSheetReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
{
   
	protected $fromdate1;
	protected $todate1;
	protected $route_id1;  
	protected $sales_area_id1;  
public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        $drawing->setPath(public_path('sec_photo.jpg'));
        $drawing->setHeight(87);
        $drawing->setCoordinates('A1'); 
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
                $event-> sheet->mergeCells('A1:G5');
                   
                $event->sheet->getStyle('A6:G13')->applyFromArray ([ 
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true, 
							]  
					]);  
				}
        ]; 
    } 
    function __construct($fromdate1,$todate1,$route_id1,$sales_area_id1)
    	{  
       // dd($fromdate1,$todate1,$route_id1,$sales_area_id1);
          $this->fromdate = $fromdate1; 
          $this->todate = $todate1; 
		  $this->route = $route_id1; 
      $this->sales_area = $sales_area_id1; 
        }  
		   
    public function view(): View
    { 
        $final_data  		= array();   
        $final_datas  		= array();
       
           $get_route_z =DB::table('tbl_route')           
          ->select('tbl_route.id', )
          ->where('tbl_route.status','=','active')
          ->where('tbl_route.sales_area_id','=',$this->sales_area)
          ->get()->all(); 
          $final_data = array();
           foreach($get_route_z as $key => $routes){
             $final_data['route_ids'][$key] = $routes->id;             
             }
           $get_routesId=implode(",",$final_data['route_ids']); 
         
     
           $data = DB::table('tbl_route_delivery_details')
           ->leftJoin('tbl_route_delivery_header', 'tbl_route_delivery_details.header_id', '=', 'tbl_route_delivery_header.id')
           ->leftJoin('tbl_material_master', 'tbl_route_delivery_details.material_id', '=', 'tbl_material_master.id')

           
           ->select(DB::raw('sum(tbl_route_delivery_details.base_qty) AS total_qty'),'tbl_route_delivery_details.*','tbl_route_delivery_header.route_id', 'tbl_material_master.material_name','tbl_material_master.unit_price','tbl_material_master.material_code')
           ->where('tbl_route_delivery_header.reverse_flag', '=', '0')
           ->where('tbl_route_delivery_header.status', '=', 'approved') 
           ->whereDate('tbl_route_delivery_details.created_at', '>=', $this->fromdate ) 
           ->whereDate('tbl_route_delivery_details.created_at', '<=', $this->todate ) ;

           if($this->route=='0'){
             $data->WhereIn('tbl_route_delivery_header.route_id',explode(",",$get_routesId));
           }else{
             $data->WhereIn('tbl_route_delivery_header.route_id',explode(",",$this->route));
           }
           $get_data=$data->groupBy('tbl_route_delivery_details.material_id')
           ->get();

         $get_route_seller = DB::select("SELECT sales_area.id,
         sales_area.sales_area_name,sales_area.created_at                      
         FROM `tbl_sales_area` as sales_area                        
         WHERE sales_area.id in (".$this->sales_area.") "); 

        $get_route_pre_order = DB::select("SELECT salesmans.id,
         salesmans.salesman_name as pre_salesman,salesmans.salesman_type_id                      
         FROM `tbl_salesman` as salesmans                        
         WHERE salesmans.salesman_type_id='21' AND salesmans.route_id in (".$get_routesId.") ");
   
        $get_route_delivery = DB::select("SELECT salesmans.id,
          salesmans.salesman_name as delivery_salesman,salesmans.salesman_type_id,salesmans.route_id                        
          FROM `tbl_salesman` as salesmans                        
          WHERE salesmans.salesman_type_id='25' AND salesmans.delivery_route in(".$get_routesId.") ");
           
        
       
       //dd($get_route_pre_order);
         

      if($this->route=='0'){
        foreach($get_route_pre_order as $key=> $rows) 
        {
         $final_datas['pre_salesman'][$key] 	= (isset($rows->pre_salesman) ? $rows->pre_salesman : '');
        }

        foreach($get_route_delivery as $keys => $route_d)
          {                         
         $get_delivery = DB::table('tbl_salesman')
         ->select('tbl_salesman.id','tbl_salesman.salesman_type_id','tbl_salesman.salesman_name as delivery_salesman','tbl_salesman.salesman_code as delivery_s_code')                           
        ->where('tbl_salesman.salesman_type_id', '25')                            
         ->whereRaw("find_in_set($route_d->route_id ,tbl_salesman.delivery_route)")
          ->get(); 

          foreach($get_delivery as $key => $get_deli)
          { 
           $final_datas['salesman_ids'][$key] =  $get_deli->id;                                             
          $final_datas['delivery_salesman'][$key] =  $get_deli->delivery_salesman; 
         }

       }
       }

        foreach($get_route_seller as $keys=> $rows) 
        {
          $final_datas['sales_area_name'] 	        = (isset($rows->sales_area_name) ?  $rows->sales_area_name : '');
         
          if($this->route=='0'){

          }else{
             $final_datas['pre_salesman']  = (isset($get_route_pre_order->pre_salesman) ? $get_route_pre_order->pre_salesman : '');
             $final_datas['delivery_salesman']	= (isset($get_route_delivery->delivery_salesman) ? $get_route_delivery->delivery_salesman : '');
         } 
         //   $final_datas['route_id']  			        = 	$rows->route_id ;
           $final_datas['fromdate']		            	= 	$this->fromdate;
           $final_datas['todate'] 		            	= 	$this->todate ; 
        }
        $final_data['request_route_id']=$this->route;
        //   dd($final_data);    
 
    
      
     
        return view('export.report.loading_sheet_report_export',compact('get_data','final_data','final_datas'));  
      }
}
