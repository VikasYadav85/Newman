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
class TripStockReconcilationReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {
 
	protected $trip_number1;
	protected $trip_date1;
	protected $route_ids1;
	protected $salesman_idss1;
	  
	public function drawings()
    {
        $role=login_role_info();
        
		$query =DB::table('tbl_route_invoice_header')
		  ->leftJoin('tbl_warehouse', 'tbl_route_invoice_header.warehouse_id', '=', 'tbl_warehouse.id')
		  ->select('tbl_warehouse.logo','tbl_warehouse.id','tbl_route_invoice_header.id as invoice_id');
		  if($role->warehouse_id)
		  {
			$query->whereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));
		  }
		  $get_data = $query->first();
		
		  if($get_data && $get_data->logo!='')
		  { 
				  $drawing = new Drawing();
				  $drawing->setName('Logo');
				  $drawing->setDescription('This is my logo');
				  $drawing->setPath('storage/app/'.$get_data->logo);
				  $drawing->setHeight(50);
				  $drawing->setCoordinates('A1');
		  
		  }else{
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
                   
                $event->sheet->getStyle('A6:Q6')->applyFromArray ([
				
                    'font' => [
                        'name'      =>  'Calibri',
                        'size'      =>  13,
                        'bold'      =>  true,
                        
                    ]
				 
				    
				]); 
				 
	 }
        ];
    }
	
    function __construct($trip_number1,$trip_date1,$route_ids1,$salesman_idss1) {
           $this->trip_number1 = $trip_number1;
           $this->trip_date1 = $trip_date1;
           $this->route_ids1 = $route_ids1;
           $this->salesman_idss1 = $salesman_idss1;
         
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
     {

        $query=DB::table('tbl_route_invoice_header as header')
            ->leftJoin('tbl_route_invoice_details as details','header.id','=','details.header_id')
            ->leftJoin('tbl_material_master','details.material_code','=','tbl_material_master.id')
            ->leftJoin('tbl_trip_code','header.trip_id','=','tbl_trip_code.id')
            ->select(DB::raw('SUM(details.base_qty) as sold_qty'),'details.material_code','tbl_material_master.material_code as code','tbl_material_master.material_name','tbl_trip_code.trip_code','tbl_trip_code.created_at')
		    ->where('header.reverse_flag','=','0');

            if($this->trip_number1)
            {
                
                $query->where('header.trip_id',$this->trip_number1);
            }
        
            if($this->route_ids1)
            {

                $query->where('header.route_id',$this->route_ids1);
            }
            if($this->salesman_idss1)
            {
                
                $query->where('header.salesman_id',$this->salesman_idss1);
            }


         $query2=DB::table('tbl_return_sales_header as header')
             ->leftJoin('tbl_return_sales_details as details','header.id','=','details.header_id')
             ->leftJoin('tbl_material_master','details.material_id','=','tbl_material_master.id')
             ->leftJoin('tbl_trip_code','header.trip_id','=','tbl_trip_code.id')
             ->select(DB::raw('SUM(details.base_qty) as return_qty'),'details.material_id','tbl_material_master.material_code as code','tbl_material_master.material_name','tbl_trip_code.trip_code','tbl_trip_code.created_at')
             ->where('details.return_type','=',1);
             if($this->trip_number1)
              {
                     $query2->where('header.trip_id',$this->trip_number1);
              }
             if($this->route_ids1)
              {

                     $query2->where('header.route_id',$this->route_ids1);
              }
             if($this->salesman_idss1)
              {
                     
                     $query2->where('header.salesman_id',$this->salesman_idss1);
              }
 
          $query3=DB::table('tbl_return_sales_header as header')
             ->leftJoin('tbl_return_sales_details as details','header.id','=','details.header_id')
             ->leftJoin('tbl_material_master','details.material_id','=','tbl_material_master.id')
             ->leftJoin('tbl_trip_code','header.trip_id','=','tbl_trip_code.id')
             ->select(DB::raw('SUM(details.base_qty) as bad_qty'),'details.material_id','tbl_material_master.material_code as code','tbl_material_master.material_name','tbl_trip_code.trip_code','tbl_trip_code.created_at')
             ->where('details.return_type','=',2);
             if($this->trip_number1)
              {
                     $query3->where('header.trip_id',$this->trip_number1);
              }
             if($this->route_ids1)
              {

                     $query3->where('header.route_id',$this->route_ids1);
              }
             if($this->salesman_idss1)
              {
                     
                     $query3->where('header.salesman_id',$this->salesman_idss1);
              }
 
         $query1=DB::table('tbl_route_salesmanload_header as header')
            ->leftJoin('tbl_route_salesmanload_details as details','header.id','=','details.header_id')
            ->leftJoin('tbl_material_master','details.material_id','=','tbl_material_master.id')
            ->leftJoin('tbl_trip_code','header.trip_id','=','tbl_trip_code.id')
            ->select(DB::raw('SUM(details.base_qty) as loaded_qty'),'details.material_id','tbl_material_master.material_code as code','tbl_material_master.material_name','tbl_trip_code.trip_code','tbl_trip_code.created_at')
		    ->where('header.status','=','confirm'); 

                if($this->trip_number1)
                {
                    $query1->where('header.trip_id',$this->trip_number1);
                }
                if($this->route_ids1)
                {

                    $query1->where('header.route_id',$this->route_ids1);
                }
                if($this->salesman_idss1)
                {
                    
                    $query1->where('header.salesman_id',$this->salesman_idss1);
                }

         
         $query4=DB::table('sampleheaders as header')
             ->leftJoin('sample_details as details','header.id','=','details.header_id')
             ->leftJoin('tbl_material_master','details.material_id','=','tbl_material_master.id')
             ->leftJoin('tbl_trip_code','header.trip_id','=','tbl_trip_code.id')
             ->select(DB::raw('SUM(details.base_qty) as sample_qty'),'details.material_id','tbl_material_master.material_code as code','tbl_material_master.material_name','tbl_trip_code.trip_code','tbl_trip_code.created_at');
             if($this->trip_number1)
              {
                     $query4->where('header.trip_id',$this->trip_number1);
              }
             if($this->route_ids1)
              {

                     $query4->where('header.route_id',$this->route_ids1);
              }
             if($this->salesman_idss1)
              {
                     
                     $query4->where('header.salesman_id',$this->salesman_idss1);
              }

          $get_data  = $query->groupBy('details.material_code')->get();   
          $get_data1 = $query1->groupBy('details.material_id')->get();
          $get_data2 = $query2->groupBy('details.material_id')->get();
          $get_data3 = $query3->groupBy('details.material_id')->get(); 
          $get_data4 = $query4->groupBy('details.material_id')->get();
         $combined_data = [];

             foreach ($get_data1 as $data) {
                  
                 $material_id = $data->material_id;
                 if (!isset($combined_data[$material_id])) {
                     $combined_data[$material_id] = ['code' => $data->code, 'material_name' => $data->material_name];
                 }
                 $combined_data[$material_id]['loaded_qty'] = $data->loaded_qty;
                 $combined_data[$material_id]['code'] = $data->code;
                 $combined_data[$material_id]['trip_code'] = $data->trip_code;
                 $combined_data[$material_id]['trip_date'] = date("d-m-Y",strtotime($data->created_at));
				 $combined_data[$material_id]['mat_id'] = $data->material_id;
                  
             }
             foreach ($get_data2 as $data) {
                 $material_id = $data->material_id;
          
                 if (!isset($combined_data[$material_id])) {
                     $combined_data[$material_id] = ['code' => $data->code, 'material_name' => $data->material_name];
                 }
                 $combined_data[$material_id]['return_qty'] = $data->return_qty;
                 $combined_data[$material_id]['code'] = $data->code;
                 $combined_data[$material_id]['trip_code'] = $data->trip_code;
                 $combined_data[$material_id]['trip_date'] = date("d-m-Y",strtotime($data->created_at));
                 $combined_data[$material_id]['mat_id'] = $data->material_id;

             }

             foreach ($get_data3 as $data) {
                 $material_id = $data->material_id;
              
                 if (!isset($combined_data[$material_id])) {
                     $combined_data[$material_id] = ['code' => $data->code, 'material_name' => $data->material_name];
                 }
                 $combined_data[$material_id]['bad_qty'] = $data->bad_qty;
                 $combined_data[$material_id]['code'] = $data->code;
                 $combined_data[$material_id]['trip_code'] = $data->trip_code;
                 $combined_data[$material_id]['trip_date'] = date("d-m-Y",strtotime($data->created_at));
                 $combined_data[$material_id]['mat_id'] = $data->material_id;

             }

             foreach ($get_data as $data) {
          
                 $material_code = $data->material_code;

                 if (!isset($combined_data[$material_code])) {
                     $combined_data[$material_code] = ['code' => $data->code, 'material_name' => $data->material_name];   
                 }
                 $combined_data[$material_code]['sold_qty'] = $data->sold_qty;
                 $combined_data[$material_code]['trip_code'] = $data->trip_code;
                 $combined_data[$material_code]['trip_date'] = date("d-m-Y",strtotime($data->created_at));
                 $combined_data[$material_id]['mat_id'] = $data->material_code;

             }

             foreach ($get_data4 as $data) {
              
                 $material_id = $data->material_id;
                 if (!isset($combined_data[$material_id])) {
                     $combined_data[$material_id] = ['code' => $data->code, 'material_name' => $data->material_name];
                 }
                 $combined_data[$material_id]['sample_qty'] = $data->sample_qty;
                 $combined_data[$material_id]['code'] = $data->code;
                 $combined_data[$material_id]['trip_code'] = $data->trip_code;
                 $combined_data[$material_id]['trip_date'] = date("d-m-Y",strtotime($data->created_at));
				 $combined_data[$material_id]['mat_id'] = $data->material_id;

             }
             
		 return view('export.report.trip_stock_reconcilation_export',compact('combined_data'));	
     }
              
		
     }
