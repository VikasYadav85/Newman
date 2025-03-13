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
class CustomerStatementExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {
	 
	protected $region;
	protected $subregion;
	protected $warehouse;
	protected $fromdate;
	protected $todate;
	public $agent_name     = array();
	
	public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        $drawing->setPath(public_path('elitesotlab.png'));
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
        AfterSheet::class => function(AfterSheet $event) {
            $event->sheet->getDelegate(($event->sheet->getHighestRow()), $event->sheet->getHighestRow() );
			  
        }
    ];
		
    }
	
    function __construct($region,$subregion,$warehouse,$fromdate,$todate) {
           
          $this->region = $region;
		  $this->subregion = $subregion;
          $this->warehouse = $warehouse;
          $this->fromdate = $fromdate;
         $this->todate = $todate;
		
		
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
		 $final_data  = array();
		 $agent_name     = array(); 
		 $agent_id     = array(); 
		 
	 if($this->warehouse!='s')
	 {
		 
	  
	  $data1 = explode(',',$this->warehouse);
		   
		  $get_data1 = DB::table('tbl_warehouse')
		  ->select('tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_warehouse.id')
		   ->where('tbl_warehouse.warehouse_type','=',1)
		   ->where('tbl_warehouse.status','=','active')
		   ->whereIn('tbl_warehouse.id',$data1)  
		   ->get(); 
		   
		 foreach($get_data1 as $key=> $warehous)
		  {
		   $agent_name[$warehous->id] = $warehous->warehouse_name;
		   $agent_id[]=$warehous->id;
		    
		  }
	     
		$get_sales_material_wise = DB::select("SELECT sum(outt.invoce_outstandig) as total,cust.customer_code as cust_code ,cust.customer_name,cust.id,warehouse1.id as warehous_id FROM `tbl_company_outstanding` as outt
		LEFT JOIN tbl_customer as cust on outt.customer=cust.id
		LEFT JOIN tbl_warehouse as warehouse1 on outt.warehouse=warehouse1.id
	    WHERE date(outt.created_at) >= '".$this->fromdate."' AND  date(outt.created_at) <= '".$this->todate."' AND warehouse1.id in (".implode(',',$agent_id).") group by cust.id,warehous_id");
		//dd($get_sales_material_wise);
		$count=count($get_sales_material_wise);
		 //dd($get_sales_material_wise);
	    foreach($get_sales_material_wise as $row) 
		 {
			
		  $final_data['cust'][$row->id]  = $row->cust_code.' - '.$row->customer_name;
		  $final_data['sales'][$row->warehous_id][$row->id]  = $row->total;
		    
		 }	
		   
		}
	    
      else if($this->subregion!='s')
	 {
		 $final_data = array();  
			$data1 = explode(',',$this->subregion);
			  
			  $get_data1 = DB::table('tbl_sub_region')
			  ->select('tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_sub_region.id')
			  ->where('tbl_sub_region.status','=','active')
			  ->orwhereIn('tbl_sub_region.id',$data1)  
			  ->get();
			  foreach($get_data1 as $key=> $sub_region)
				{
				 $agent_name[$sub_region->id] = $sub_region->sub_region_name;
				 $agent_id[]=$sub_region->id;
				}
		  
				$get_sales_material_wise = DB::select("SELECT sum(outt.invoce_outstandig) as total,cust.customer_code as cust_code ,cust.customer_name,cust.id,subregion.id as sub_region_id FROM `tbl_company_outstanding` as outt
		        LEFT JOIN tbl_customer as cust on outt.customer=cust.id
		        LEFT JOIN tbl_warehouse as warehouse1 on outt.warehouse=warehouse1.id
		        LEFT JOIN tbl_sub_region as subregion on warehouse1.sub_region=subregion.id
	            WHERE date(outt.created_at) >= '".$this->fromdate."' AND  date(outt.created_at) <= '".$this->todate."' AND subregion.id in (".implode(',',$agent_id).") group by cust.id,sub_region_id");
		      $count=count($get_sales_material_wise);
		  
	        foreach($get_sales_material_wise as $row) 
		    {
		      $final_data['cust'][$row->id]  =$row->cust_code.' - '.$row->customer_name;
		      $final_data['sales'][$row->sub_region_id][$row->id]  = $row->total;
		    }
	 }
	  
       elseif($this->region!='s')
		 {
	        
		 $final_data = array(); 
		$data1 = explode(',',$this->region);
		  
		 $get_data1 = DB::table('tbl_region')
		->select('tbl_region.region_code','tbl_region.region_name','tbl_region.id')
		->where('tbl_region.status','=','active')
		->WhereIn('tbl_region.id',$data1)  
		->get()->all(); 
		
		 foreach($get_data1 as $key=> $region)
		  {
		   $agent_name[$region->id] = $region->region_name;
		   $agent_id[]=$region->id;
		    
		  }
		 
		 $get_sales_material_wise = DB::select("SELECT sum(outt.invoce_outstandig) as total,cust.customer_code as cust_code ,cust.customer_name,cust.id,region.id as region_id FROM `tbl_company_outstanding` as outt
		 LEFT JOIN tbl_customer as cust on outt.customer=cust.id
		 LEFT JOIN tbl_warehouse as warehouse1 on outt.warehouse=warehouse1.id
		 LEFT JOIN tbl_region as region on warehouse1.region=region.id
	     WHERE date(outt.created_at) >= '".$this->fromdate."' AND  date(outt.created_at) <= '".$this->todate."' AND region.id in (".implode(',',$agent_id).") group by cust.id,region_id");
		 //dd($get_sales_material_wise);
		 $count=count($get_sales_material_wise);
		 
		  foreach($get_sales_material_wise as $row) 
		   {
			$final_data['cust'][$row->id]  = $row->cust_code.' - '.$row->customer_name;
			$final_data['sales'][$row->region_id][$row->id]  = $row->total;
		   } 
		 }
		  
	 return view('export.report.customer_statement_report_export', 
		                  ['final_data' => $final_data],
						  ['agent_id' => $agent_id,'agent_name' => $agent_name] 
						  
		            );
  
   
   }
   }
