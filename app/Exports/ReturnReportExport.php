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
class ReturnReportExport implements FromView,WithDrawings,ShouldAutoSize,WithCustomStartCell,WithEvents 
   {
	protected $report_with;
	protected $region;
	protected $subregion;
	protected $warehouse;
	protected $fromdate;
	protected $todate;
	protected $return_type;
	protected $return_resion;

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
            AfterSheet::class=> function(AfterSheet $event) {
                $event-> sheet->mergeCells('A1:E5');
                   
                $event->sheet->getStyle('A6:K6')->applyFromArray ([
				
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
	
    function __construct($report_with,$region,$subregion,$warehouse,$fromdate,$todate,$return_type,$return_resion) {
            $this->report_with = $report_with;
            $this->region = $region;
            $this->subregion = $subregion;
            $this->warehouse = $warehouse;
            $this->fromdate = $fromdate;
            $this->todate = $todate;
            $this->return_type = $return_type;
            $this->return_resion = $return_resion;

		
		
    }
	
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
        $final_data  = array();
        $agent_name     = array(); 
        $agent_id     = array(); 

        // $where="";
        // if($this->return_type!='s'){$where .= " AND d.return_type='".$this->return_type."'"; }
        // if($this->return_type!='s') 
        // {
        //     if($this->return_resion!='0'){$where .= "AND d.resion = '".$this->return_resion."'";}
        //     else{$where .=" AND d.return_type='".$this->return_type."'";}
                               
        // }

		$where="";
		if($this->return_type!='s'){$where .= " AND d.return_type='".$this->return_type."'"; }
		if($this->return_type!='s') {
								if($this->return_resion!='0'){$where .= "AND d.resion = '".$this->return_resion."'";}
								else{$where .=" AND d.return_type='".$this->return_type."'";}
							  }
		 
	 if($this->warehouse!='s')
	  {
	   if($this->report_with==1)
	   {
	    
		$data1 = explode(',',$this->warehouse);
		  
	      $get_data1 = DB::table('tbl_warehouse')
		  ->select('tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_warehouse.id')
		  ->where('tbl_warehouse.warehouse_type','=',1)
		  ->where('tbl_warehouse.status','=','active')
	      ->whereIn('tbl_warehouse.id',$data1)->get();
	    foreach($get_data1 as $key=> $warehous)
		  {
		    $agent_name[$warehous->id] = $warehous->warehouse_name;
		    $agent_id[]=$warehous->id;
		  } 
											    
          $get_sales_material_wise = DB::select("SELECT  item.material_name,item.material_code as mat_code,item.id,warehouse1.id as warehous_id ,
          SUM(d.base_qty) as base_quantity
          FROM `tbl_company_delivery_detail` as d
          left join tbl_company_delivery_header as h on d.header_id=h.id 
          LEFT JOIN tbl_material_master as item on d.material_id=item.id
          LEFT JOIN tbl_warehouse as warehouse1 on h.warehouse=warehouse1.id
          WHERE h.order_type=2 ".$where." AND date(h.created_at) >= '".$this->fromdate."' AND  date(h.created_at) <= '".$this->todate."' AND warehouse1.id in (".implode(',',$agent_id).") group by item.id,warehous_id");
          $count=count($get_sales_material_wise);	
						
		foreach($get_sales_material_wise as $row) 
		 {
			$final_data['item'][$row->id]  = $row->mat_code;
$final_data['mat_name'][$row->id]  = $row->material_name ;
			$final_data['item_id1'][$row->id]  = $row->id;
			if(isset($final_data['base'][$row->warehous_id][$row->id]))
			  {
				$final_data['base'][$row->warehous_id][$row->id]   += $row->base_quantity;
			  }
			else
			  {
			  $final_data['base'][$row->warehous_id][$row->id]   = $row->base_quantity;	
			  }
		  }
 
      } /* warehouse with quantity closed */     
  else{
	 $final_data  = array();
	  $data1 = explode(',',$this->warehouse);
		   
		  $get_data1 = DB::table('tbl_warehouse')
		  ->select('tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_warehouse.id')
		   ->where('tbl_warehouse.warehouse_type','=',1)
		   ->where('tbl_warehouse.status','=','active')
		   ->whereIn('tbl_warehouse.id',$data1)->get();
		 foreach($get_data1 as $key=> $warehous)
		  {
		    $agent_name[$warehous->id] = $warehous->warehouse_name;
		    $agent_id[]=$warehous->id;
		  }
	    
          $get_sales_material_wise = DB::select("SELECT sum(d.total) as total,item.material_code as mat_code ,item.material_name,item.id,warehouse1.id as warehous_id FROM `tbl_company_delivery_detail` as d
          left join tbl_company_delivery_header as h on d.header_id=h.id 
          LEFT JOIN tbl_material_master as item on d.material_id=item.id
          LEFT JOIN tbl_warehouse as warehouse1 on h.warehouse=warehouse1.id
          WHERE h.order_type=2 ".$where." AND date(h.created_at) >= '".$this->fromdate."' AND  date(h.created_at) <= '".$this->todate."' AND warehouse1.id in (".implode(',',$agent_id).") group by item.id,warehous_id");
          $count=count($get_sales_material_wise);
	    foreach($get_sales_material_wise as $row) 
		 {
			$final_data['item'][$row->id]  = $row->mat_code;
			$final_data['mat_name'][$row->id]  = $row->material_name ;
		  $final_data['base'][$row->warehous_id][$row->id]  = $row->total;
		 }		
	 
    }/* warehouse with amount */
  }/* warehouse finished*/
  
   else if($this->subregion!='s')
	 {
		if($this->report_with==1)
	      {
			    $final_data  = array();
			    $data1 = explode(',',$this->subregion);
				
				$get_data1 = DB::table('tbl_sub_region')
				 
				->select('tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_sub_region.id')
				->where('tbl_sub_region.status','=','active')	
				->whereIn('tbl_sub_region.id',$data1)					
				->get();
				
				foreach($get_data1 as $key=> $sub_region)
				  {
					 $agent_name[$sub_region->id] = $sub_region->sub_region_name;
					 $agent_id[]=$sub_region->id;
				  }	
				  
                  $get_sales_material_wise = DB::select("SELECT  item.material_name,item.material_code as mat_code ,item.id,sub_region_name.id as sub_region_id,
                  SUM(d.base_qty) as base_quantity
                  FROM `tbl_company_delivery_detail` as d
                  left join tbl_company_delivery_header as h on d.header_id=h.id 
                 LEFT JOIN tbl_material_master as item on d.material_id=item.id
                 LEFT JOIN tbl_warehouse as warehouse1 on h.warehouse=warehouse1.id
                 LEFT JOIN tbl_sub_region as sub_region_name on warehouse1.sub_region=sub_region_name.id
                 WHERE h.order_type=2 ".$where." AND date(h.created_at) >= '".$this->fromdate."' AND  date(h.created_at) <= '".$this->todate."' AND sub_region_name.id in (".implode(',',$agent_id).") group by item.id,sub_region_id");
                 $count=count($get_sales_material_wise);	
				
				foreach($get_sales_material_wise as $row) 
				 {
					$final_data['item'][$row->id]  = $row->mat_code;
					$final_data['mat_name'][$row->id]  = $row->material_name ;
					if(isset($final_data['base'][$row->sub_region_id][$row->id]))
					 {
					  $final_data['base'][$row->sub_region_id][$row->id]   += $row->base_quantity;
					 }
					else
					{
					 $final_data['base'][$row->sub_region_id][$row->id]   = $row->base_quantity;	
					}
			     }
            }/* End report with quantity subregion */
	   else{
				  $final_data = array();
				  $data1 = explode(',',$this->subregion);
				  
				  
				  $get_data1 = DB::table('tbl_sub_region')
				  ->select('tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_sub_region.id')
				  ->where('tbl_sub_region.status','=','active')
				  ->whereIn('tbl_sub_region.id',$data1)->get();
				  
			  foreach($get_data1 as $key=> $sub_region)
				{
				  $agent_name[$sub_region->id] = $sub_region->sub_region_name;
				  $agent_id[]=$sub_region->id;
				}
			 
				$get_sales_material_wise = DB::select("SELECT sum(d.total) as total, item.material_name,item.id,item.material_code as mat_code,sub_region_name.id as sub_region_id FROM `tbl_company_delivery_detail` as d
				left join tbl_company_delivery_header as h on d.header_id=h.id 
				LEFT JOIN tbl_material_master as item on d.material_id=item.id
				LEFT JOIN tbl_warehouse as warehouse1 on h.warehouse=warehouse1.id
				LEFT JOIN tbl_sub_region as sub_region_name on warehouse1.sub_region=sub_region_name.id
				WHERE h.order_type=2 ".$where." AND date(h.created_at) >= '".$this->fromdate."' AND  date(h.created_at) <= '".$this->todate."' AND sub_region_name.id in (".implode(',',$agent_id).") group by item.id,sub_region_id");
				$count=count($get_sales_material_wise);
				
				 foreach($get_sales_material_wise as $row) 
						{
							$final_data['item'][$row->id]  = $row->mat_code;
							$final_data['mat_name'][$row->id]  = $row->material_name ;
						  $final_data['base'][$row->sub_region_id][$row->id]  = $row->total;
						}		
		 }/* END SUBREGION AMOUNT REPORT */
		}/* END SUBREGION SALES REPORT */
     else if($this->region!='s')
		 {
		  if($this->report_with==1)
		   {
				$final_data  = array();
				$final_data         = array();
				 
				 $data1 = explode(',',$this->region);
				 
				 $get_data1 = DB::table('tbl_region')
				  ->select('tbl_region.region_code','tbl_region.region_name','tbl_region.id')
				  ->where('tbl_region.status','=','active')
				  ->whereIn('tbl_region.id',$data1)->get()->all();
				  
				 foreach($get_data1 as $key=> $region)
				  {
					 $agent_name[$region->id] = $region->region_name;
					 $agent_id[]=$region->id;
				  }
			
                  $get_sales_material_wise = DB::select("SELECT
				  SUM(d.base_qty) as base_quantity,
				  item.material_name,item.material_code as mat_code,item.id,region_name.id as region_id FROM `tbl_company_delivery_detail` as d
				  left join tbl_company_delivery_header as h on d.header_id=h.id 
				  LEFT JOIN tbl_material_master as item on d.material_id=item.id
				  LEFT JOIN tbl_warehouse as warehouse1 on h.warehouse=warehouse1.id
				  LEFT JOIN tbl_region as region_name on warehouse1.region=region_name.id
				  WHERE  h.order_type=2 ".$where." AND date(h.created_at) >= '".$this->fromdate."' AND  date(h.created_at) <= '".$this->todate."' AND region_name.id in (".implode(',',$agent_id).") group by item.id,region_id");
				  $count=count($get_sales_material_wise);		
					  
			 foreach($get_sales_material_wise as $row) 
				{
					$final_data['item'][$row->id]  = $row->mat_code;
					$final_data['mat_name'][$row->id]  = $row->material_name ;
				  if(isset($final_data['base'][$row->region_id][$row->id]))
					{
					  $final_data['base'][$row->region_id][$row->id]   += $row->base_quantity;
					}
				  else
					{
					  $final_data['base'][$row->region_id][$row->id]   = $row->base_quantity;	
					}
			   }
          } /* END REGION QAUNTITY REPORT */
		
         else{
				$final_data         = array();
				 $data1 = explode(',',$this->region);
				 
				 $get_data1 = DB::table('tbl_region')
				->select('tbl_region.region_code','tbl_region.region_name','tbl_region.id')
				->where('tbl_region.status','=','active')
				->whereIn('tbl_region.id',$data1)->get()->all();
				 foreach($get_data1 as $key=> $region)
				  {
				   $agent_name[$region->id] = $region->region_name;
				   $agent_id[]=$region->id;
				  }
		 
                  $get_sales_material_wise = DB::select("SELECT sum(d.total) as total, item.material_name,item.id,item.material_code as mat_code,region_name.id as region_id FROM `tbl_company_delivery_detail` as d
                  left join tbl_company_delivery_header as h on d.header_id=h.id 
                   LEFT JOIN tbl_material_master as item on d.material_id=item.id
                   LEFT JOIN tbl_warehouse as warehouse1 on h.warehouse=warehouse1.id
                  LEFT JOIN tbl_region as region_name on warehouse1.region=region_name.id
                  WHERE h.order_type=2 ".$where." AND date(h.created_at) >= '".$this->fromdate."' AND  date(h.created_at) <= '".$this->todate."' AND region_name.id in (".implode(',',$agent_id).") group by item.id,region_id");
                  $count=count($get_sales_material_wise);	
		 
			  foreach($get_sales_material_wise as $row) 
			   {
				$final_data['item'][$row->id]  = $row->mat_code;
$final_data['mat_name'][$row->id]  = $row->material_name ;
				$final_data['base'][$row->region_id][$row->id]  = $row->total;
			   }		
			
		    }/* END REGION AMOUNT REPORT */
       } /* END REGION SALES REPORT */ 
	 
	 return view('export.report.return_report_export',compact('final_data','agent_id','agent_name'));
					
              
  }
	
 }
