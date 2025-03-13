<?php

namespace App\Http\Controllers;

use App\Models\MaterialMasterModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Session;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductionCostAnalysisReportExport;
use PDF;
use Illuminate\Support\Facades\View;

class ProductionCostAnalysisController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
     {
         $material=MaterialMasterModel::whereIn('material_types_id',['3','18'])
            ->where('status','=','active')
            ->orderBy('material_name', 'asc')
            ->get();

         $production=DB::table('tbl_production_order_header as header')
            ->select('header.production_order','header.production_date','header.id')
            ->where('header.fg_status','=','Fg Confirmed')
            ->get(); 

          return view('Manufacturing.production_cost_analysis',compact('material','production'));
        
     }

     public function get_production_header_data($from_date,$to_date,$material,$production)
      {
                  $query = DB::table('tbl_production_order_header as header')
                     ->select(
                        'header.id',
                        'header.production_order',
                        'header.production_date',
                        'tbl_material_master.material_code',
                        'tbl_material_master.material_name',
                        'collector.footer_totali',
                        'header.qty_to_produced',
                        'confirm.produced_qty',
                        'header.damaged_percentage',
                        'confirm.rejected_qty'
                     )
                     ->leftJoin('tbl_cost_collector_header as collector', 'header.id', '=', 'collector.production_order')
                     ->leftJoin('tbl_production_order_confirmation as confirm', 'header.id', '=', 'confirm.header_id')
                     ->leftJoin('tbl_material_master', 'header.product', '=', 'tbl_material_master.id')
                     ->leftJoin('tbl_production_order_material_details as details', 'header.id', '=', 'details.header_id')
                     ->where('header.fg_status', '=', 'Fg Confirmed');
                  
                     if ($from_date) {
                           $query->whereDate('header.created_at', '>=', $from_date);
                     }
                     
                     if ($to_date) {
                           $query->whereDate('header.created_at', '<=', $to_date);
                     }
                     
                     if ($production) {
                           $query->where('header.id', $production);
                     }
                     
                     if ($material) {
                           $materialIds = explode(",", $material);
                           $query->whereIn('header.product', $materialIds);
                     }
                  
                   $productions = $query->first();
                  
                  $query = DB::table('tbl_production_order_header as header')
                        ->select(
                           'header.id',
                           'header.production_order',
                           'header.production_date',
                           'tbl_material_master.material_code',
                           'tbl_material_master.material_name',
                           'collector.footer_totali'
                        )
                        ->leftJoin('tbl_cost_collector_header as collector', 'header.id', '=', 'collector.production_order')
                        ->leftJoin('tbl_bills_material_header', 'header.bill_of_material', '=', 'tbl_bills_material_header.id')
                        ->leftJoin('tbl_bills_material_details', 'tbl_bills_material_header.id', '=', 'tbl_bills_material_details.header_id')
                        ->leftJoin('tbl_material_master', 'tbl_bills_material_details.material_description', '=', 'tbl_material_master.id')
                        ->where('header.fg_status', '=', 'Fg Confirmed');
                  
                     if ($from_date) {
                           $query->whereDate('header.created_at', '>=', $from_date);
                     }
                     
                     if ($to_date) {
                           $query->whereDate('header.created_at', '<=', $to_date);
                     }
                     
                     if ($production) {
                           $query->where('header.id', $production);
                     }
                     
                     if ($material) {
                           $materialIds = explode(",", $material);
                           $query->whereIn('header.product', $materialIds);
                     }
                  
                  $productionssdd = $query->groupBy('tbl_bills_material_header.product_description')->get();
                  
                  foreach ($productionssdd as $key => $production_data) {
                        $overhead_cost = isset($production_data->footer_totali) ? $production_data->footer_totali : 0;
                  
                        $pack = DB::table('tbl_fg_header as header')
                           ->select(DB::raw('SUM(tbl_material_master.unit_price) as unit'), 'header.id as fg_id', DB::raw('SUM(details.qty) as qty'))
                           ->leftJoin('tbl_fg_details', 'header.id', '=', 'tbl_fg_details.header_id')
                           ->leftJoin('tbl_popup_material_details as details', 'tbl_fg_details.id', '=', 'details.header_id')
                           ->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
                           ->where('header.production_id', $production_data->id)
                           ->groupBy('details.material_id')
                           ->get();
                  
                        $getproduction = DB::table('tbl_production_order_header as header')
                           ->select(DB::raw('SUM(tbl_bills_material_details.quantity) as quantity'), DB::raw('SUM(tbl_bills_material_details.unit_price) as unit'))
                           ->leftJoin('tbl_bills_material_header', 'header.bill_of_material', '=', 'tbl_bills_material_header.id')
                           ->leftJoin('tbl_bills_material_details', 'tbl_bills_material_header.id', '=', 'tbl_bills_material_details.header_id')
                           ->where('header.fg_status', '=', 'Fg Confirmed')
                           ->where('header.id', $production_data->id)
                           ->groupBy('tbl_bills_material_details.material_description')
                           ->get();
                  
                        $packaging_data = 0;
                        $raw_data = 0;
                  
                        foreach ($pack as $item) {
                           $fg_id = $item->fg_id;
                           $packaging_data += $item->unit * $item->qty;
                        }
                  
                        foreach ($getproduction as $getproduction_data) {
                           $raw_data += $getproduction_data->quantity * $getproduction_data->unit;
                        }
                  
                        $total = ($raw_data + $packaging_data);
                  }
                  
                  return response()->json(['productions' => $productions, 'total' => $total]);
                   
      }
     public function get_production_cost_analysis($from_date,$to_date,$material,$production)
     {
        
          $query=DB::table('tbl_production_order_header as header')
               ->select('header.id','header.production_order','header.production_date','tbl_material_master.material_code','tbl_material_master.material_name','collector.footer_totali')
               ->leftJoin('tbl_cost_collector_header as collector','header.id','=','collector.production_order')
               ->leftJoin('tbl_bills_material_header','header.bill_of_material','=','tbl_bills_material_header.id')
               ->leftJoin('tbl_bills_material_details','tbl_bills_material_header.id','=','tbl_bills_material_details.header_id')
               ->leftJoin('tbl_material_master', 'tbl_bills_material_details.material_description', '=', 'tbl_material_master.id')
               ->where('header.fg_status','=','Fg Confirmed'); 

           if ($from_date)
            {
              $query->whereDate('header.created_at', '>=', $from_date);
            }
           
           if ($to_date)
            {
               $query->whereDate('header.created_at', '<=', $to_date);
            } 
            if($production)
            {
              
               $query->where('header.id',$production);
            }
           if($material)
            {
               $materialIds = explode(",", $material);
               $query->whereIn('header.product',$materialIds);
            }
  
           $productions=$query->groupBy('tbl_bills_material_header.product_description')->get();
           
              $html = "<table class='table table-bordered'> 
                   <thead>
                       <th>Production Number</th>
                       <th>Production Date</th>
                       <th>Overhead Cost</th>
                       <th>Raw Material Cost</th>
                       <th>Packaging Material Cost</th>
                       <th>Total Cost</th>
                       
                   </thead>
                   <tbody>";

                   foreach ($productions as $key=>$production_data)
                    {

                     $overhead_cost = isset($production_data->footer_totali) ? $production_data->footer_totali : 0;
      
                        $pack=DB::table('tbl_fg_header as header')
                           ->select(DB::raw('SUM(tbl_material_master.unit_price) as unit'),'header.id as fg_id',DB::raw('SUM(details.qty) as qty'))
                           ->leftjoin('tbl_fg_details','header.id','=','tbl_fg_details.header_id')
                           ->leftjoin('tbl_popup_material_details as details','tbl_fg_details.id','=','details.header_id')
                           ->leftjoin('tbl_material_master','details.material_id','=','tbl_material_master.id')
                           ->where('header.production_id',$production_data->id)
                           ->groupBy('details.material_id')
                           ->get();
                        
                        $getproduction=DB::table('tbl_production_order_header as header')
                           ->select(DB::raw('SUM(tbl_bills_material_details.quantity) as quantity'),DB::raw('SUM(tbl_bills_material_details.unit_price) as unit'))
                           ->leftJoin('tbl_bills_material_header','header.bill_of_material','=','tbl_bills_material_header.id')
                           ->leftJoin('tbl_bills_material_details','tbl_bills_material_header.id','=','tbl_bills_material_details.header_id')
                           ->where('header.fg_status','=','Fg Confirmed')  
                           ->where('header.id',$production_data->id)
                           ->groupBy('tbl_bills_material_details.material_description')->get();
                       
                           $packaging_data = 0;
                           $raw_data = 0;

                           foreach ($pack as $item) {
                              $fg_id=$item->fg_id;
                              $packaging_data += $item->unit * $item->qty;
                            }
                           foreach ($getproduction as $getproduction_data) {
                                $raw_data += $getproduction_data->quantity * $getproduction_data->unit;
                            }
                           $total=($raw_data + $packaging_data);

                           $html .= "<tr class='popup' id='popup_".$key."' data-fg='".$fg_id."'>
                                  
                                   <td style='text-align:left;'>".$production_data->production_order."</td>
                                   <td style='text-align:left;'>".date('d-m-Y',strtotime($production_data->production_date))."</td>
                                   <td style='text-align:right;'>".number_format($overhead_cost,2)."</td>
                                   <td style='text-align:right;'>".number_format($raw_data,2)." </td>
                                   <td style='text-align:right;'>".number_format($packaging_data,2)." </td>
                                   <td style='text-align:right;'>".number_format($total,2)."</td>
                                    
                               </tr>";  
                    }    
                   
                   $html .= "</tbody></table>";
                   $return['html'] = $html;
                   echo json_encode($return);die;
                  
     }

     public function get_popup_data_show_overhead_cost($from_date,$to_date,$material,$production,$fg)
      {
             
            $query=DB::table('tbl_production_order_header as header')
               ->select('header.id','collector_details.routing','tbl_work_center_item_description_details.item_description','collector.footer_totali','collector_details.quantity','collector_details.price','collector_details.total')
               ->leftJoin('tbl_cost_collector_header as collector','header.id','=','collector.production_order')
               ->leftJoin('tbl_cost_collector_details as collector_details','collector.id','=','collector_details.header_id')
               ->leftjoin('tbl_work_center_item_description_details','collector_details.overhead','=','tbl_work_center_item_description_details.id')
               ->leftJoin('tbl_material_master','header.product','=','tbl_material_master.id')
               ->where('header.fg_status','=','Fg Confirmed'); 
                
               if ($from_date)
                {
                  $query->whereDate('header.created_at', '>=', $from_date);
                }
               
               if ($to_date)
                {
                     $query->whereDate('header.created_at', '<=', $to_date);
                } 
               if($production)
                {
                  
                     $query->where('header.id',$production);
                }
               if($material)
                {
                     $materialIds = explode(",", $material);
                     $query->whereIn('header.product',$materialIds);
                }

               $getproduction=$query->get();
             
              $html = "<table class='table table-bordered'> 
                   <thead>
                       <th>Operation</th>
                       <th>Overhead Description</th>
                       <th>Quantity</th>
                       <th>Unit Price</th>
                       <th>Amount</th>
                       
                   </thead>
                   <tbody>";

                   foreach ($getproduction as $key=>$production_data)
                    {
 
                           $html .= "<tr>
                                   <td style='text-align:left;'>".$production_data->routing."</td>
                                   <td style='text-align:left;'>".$production_data->item_description."</td>
                                   <td style='text-align:right;'>".$production_data->quantity."</td>
                                   <td style='text-align:right;'>".number_format($production_data->price,2)."</td>
                                   <td style='text-align:right;'>".number_format($production_data->total,2)." </td>
                                  
                               </tr>";  
                    }    

                    $html .= "<tr>
                                   <th colspan='4' style='text-align:right;'>Total</th>
                                   <td colspan='5' style='text-align:right;'>".number_format($production_data->footer_totali,2)."</td>
                                   
                               </tr>";  
                   
                   $html .= "</tbody></table>";
                   $return['html'] = $html;
                   echo json_encode($return);die;
       
      }

      public function get_popup_data_show_raw_material($from_date,$to_date,$material,$production,$fg)
      {
             
                  $query = DB::table('tbl_production_order_header as header')
                     ->select('tbl_material_master.material_code','tbl_material_master.material_name',DB::raw('SUM(tbl_bills_material_details.quantity) as quantity'),DB::raw('SUM(tbl_bills_material_details.unit_price) as unit'))
                     // ->leftJoin('tbl_production_order_material_details as details', 'header.id', '=', 'details.header_id')
                     ->leftJoin('tbl_bills_material_header','header.bill_of_material','=','tbl_bills_material_header.id')
                     ->leftJoin('tbl_bills_material_details','tbl_bills_material_header.id','=','tbl_bills_material_details.header_id')
                     ->leftJoin('tbl_material_master', 'tbl_bills_material_details.material_description', '=', 'tbl_material_master.id')
                     ->where('header.fg_status','=','Fg Confirmed');  
         
                  if ($from_date)
                   {
                     $query->whereDate('header.created_at', '>=', $from_date);
                   }
                  if ($to_date)
                   {
                     $query->whereDate('header.created_at', '<=', $to_date);
                   }
                  if ($production)
                   {
                     $query->where('header.id', $production);
                   }
                  if ($material) {
                     $materialIds = explode(",", $material);
                     $query->whereIn('tbl_bills_material_header.product_description', $materialIds);
                  } 
               $getproduction = $query->groupBy('tbl_bills_material_details.material_description')->get();
                
              $html = "<table class='table table-bordered'> 
                   <thead>
                       <th>S.No#</th>
                       <th>Material Name</th>
                       <th>Quantity</th>
                       <th>Unit Price</th>
                       <th>Amount</th>
                       
                   </thead>
                   <tbody>";
                   $total=0;
                   foreach ($getproduction as $key=>$production_data)
                    {
                           $rawtotal= $production_data->quantity * $production_data->unit;
                           
                           $html .= "<tr>
                                   <td style='text-align:left;'>".($key + 1)."</td>
                                   <td style='text-align:left;'>".$production_data->material_code." - ".$production_data->material_name."</td>
                                   <td style='text-align:right;'>".number_format($production_data->quantity,2)."</td>
                                   <td style='text-align:right;'>".number_format($production_data->unit,2)."</td>
                                   <td style='text-align:right;'>".number_format($rawtotal,2)." </td>
                                  
                               </tr>";  
                          $total +=$rawtotal;  
                    }    

                    $html .= "<tr>
                                   <th colspan='4' style='text-align:right;'>Total</th>
                                   <td colspan='5' style='text-align:right;'>".number_format($total,2)."</td>
                                   
                               </tr>";  
                   
                   $html .= "</tbody></table>";
                   $return['html'] = $html;
                   echo json_encode($return);die;

      }

      public function get_popup_data_show_packaging_material($from_date,$to_date,$material,$production,$fg)
      {
             
               $query = DB::table('tbl_production_order_header as header')
               ->select('tbl_material_master.material_code',
                  'tbl_material_master.material_name','tbl_fg_header.id as fg_id'
                   ,DB::raw('SUM(tbl_popup_material_details.qty) as consumed_qty'),DB::raw('SUM(tbl_material_master.unit_price) as unit_price')
               )
               ->leftJoin('tbl_fg_header', 'header.id', '=', 'tbl_fg_header.production_id')
               ->leftJoin('tbl_fg_details', 'tbl_fg_header.id', '=', 'tbl_fg_details.header_id')
               ->leftJoin('tbl_popup_material_details', 'tbl_fg_details.id', '=', 'tbl_popup_material_details.header_id')
               ->leftJoin('tbl_material_master', 'tbl_popup_material_details.material_id', '=', 'tbl_material_master.id')
               ->where('header.fg_status','=','Fg Confirmed');
               if ($from_date) {
                  $query->whereDate('header.created_at', '>=', $from_date);
               }
               if ($to_date) {
                  $query->whereDate('header.created_at', '<=', $to_date);
               }
               if ($production) {
                  $productionIds = explode(",", $production);
                  $query->whereIn('header.id', $productionIds);
               }
               if ($fg) {
                  $fgIds = explode(",", $fg);
                  $query->whereIn('tbl_fg_header.id', $fgIds);
               }
               // if ($material) {
               //    $materialIds = explode(",", $material);
               //    $query->whereIn('tbl_popup_material_details.material_id', $materialIds);
               // }
                
         $getproduction = $query->groupBy('tbl_popup_material_details.material_id')->get();
                  
              $html = "<table class='table table-bordered'> 
                   <thead>
                       <th>S.No#</th>
                       <th>Material Name</th>
                       <th>Quantity</th>
                       <th>Unit Price</th>
                       <th>Amount</th>
                       
                   </thead>
                   <tbody>";
                   $total=0;
                   foreach ($getproduction as $key=>$production_data)
                    {
                         $packaging_data = ($production_data->unit_price * $production_data->consumed_qty);
                           $html .= "<tr>
                                   <td style='text-align:left;'>".($key + 1)."</td>
                                   <td style='text-align:left;'>".$production_data->material_code." - ".$production_data->material_name."</td>
                                   <td style='text-align:right;'>".number_format($production_data->consumed_qty,2)."</td>
                                   <td style='text-align:right;'>".number_format($production_data->unit_price,2)."</td>
                                   <td style='text-align:right;'>".number_format($packaging_data,2)." </td>
                                  
                               </tr>";  
                          $total +=$packaging_data;

                    }    

                    $html .= "<tr>
                                   <th colspan='4' style='text-align:right;'>Total</th>
                                   <td colspan='5' style='text-align:right;'>".number_format($total,2)."</td>
                                   
                               </tr>";  
                   
                   $html .= "</tbody></table>";
                   $return['html'] = $html;
                   echo json_encode($return);die;

      }

      public function get_production_cost_analysis_pdf(Request $request)
      {
  
                   $get_data =DB::table('tbl_company')->where('id','=',1)->first();
                   
                   $query = DB::table('tbl_production_order_header as header')
                   ->select(
                      'header.id',
                      'header.production_order',
                      'header.production_date',
                      'tbl_material_master.material_code',
                      'tbl_material_master.material_name',
                      'collector.footer_totali',
                      'header.qty_to_produced',
                      'confirm.produced_qty',
                      'header.damaged_percentage',
                      'confirm.rejected_qty'
                   )
                   ->leftJoin('tbl_cost_collector_header as collector', 'header.id', '=', 'collector.production_order')
                   ->leftJoin('tbl_production_order_confirmation as confirm', 'header.id', '=', 'confirm.header_id')
                   ->leftJoin('tbl_material_master', 'header.product', '=', 'tbl_material_master.id')
                   ->leftJoin('tbl_production_order_material_details as details', 'header.id', '=', 'details.header_id')
                   ->where('header.fg_status', '=', 'Fg Confirmed');
                
                   if ($request->from_date2) {
                         $query->whereDate('header.created_at', '>=', $request->from_date2);
                   }
                   
                   if ($request->to_date2) {
                         $query->whereDate('header.created_at', '<=', $request->to_date2);
                   }
                   
                   if ($request->production2) {
                         $query->where('header.id', $request->production2);
                   }
                   
                   if ($request->material_name2) {
                         $materialIds = explode(",", $request->material_name2);
                         $query->whereIn('header.product', $materialIds);
                   }    
                
                 $production_cost = $query->first();
                
                $query = DB::table('tbl_production_order_header as header')
                      ->select(
                         'header.id',
                         'header.production_order',
                         'header.production_date',
                         'tbl_material_master.material_code',
                         'tbl_material_master.material_name',
                         'collector.footer_totali'
                      )
                      ->leftJoin('tbl_cost_collector_header as collector', 'header.id', '=', 'collector.production_order')
                      ->leftJoin('tbl_bills_material_header', 'header.bill_of_material', '=', 'tbl_bills_material_header.id')
                      ->leftJoin('tbl_bills_material_details', 'tbl_bills_material_header.id', '=', 'tbl_bills_material_details.header_id')
                      ->leftJoin('tbl_material_master', 'tbl_bills_material_details.material_description', '=', 'tbl_material_master.id')
                      ->where('header.fg_status', '=', 'Fg Confirmed');
                
                   if ($request->from_date2) {
                         $query->whereDate('header.created_at', '>=', $request->from_date2);
                   }
                   
                   if ($request->to_date2) {
                         $query->whereDate('header.created_at', '<=', $request->to_date2);
                   }
                   
                   if ($request->production2) {
                         $query->where('header.id', $request->production2);
                   }
                   
                   if ($request->material_name2) {
                         $materialIds = explode(",", $request->material_name2);
                         $query->whereIn('header.product', $materialIds);
                   }
                
                $productionssdd = $query->groupBy('tbl_bills_material_header.product_description')->get();
                
                foreach ($productionssdd as $key => $production_data) {
                      $overhead_cost = isset($production_data->footer_totali) ? $production_data->footer_totali : 0;
                
                      $pack = DB::table('tbl_fg_header as header')
                         ->select(DB::raw('SUM(tbl_material_master.unit_price) as unit'), 'header.id as fg_id', DB::raw('SUM(details.qty) as qty'))
                         ->leftJoin('tbl_fg_details', 'header.id', '=', 'tbl_fg_details.header_id')
                         ->leftJoin('tbl_popup_material_details as details', 'tbl_fg_details.id', '=', 'details.header_id')
                         ->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
                         ->where('header.production_id', $production_data->id)
                         ->groupBy('details.material_id')
                         ->get();
                
                      $getproduction = DB::table('tbl_production_order_header as header')
                         ->select(DB::raw('SUM(tbl_bills_material_details.quantity) as quantity'), DB::raw('SUM(tbl_bills_material_details.unit_price) as unit'))
                         ->leftJoin('tbl_bills_material_header', 'header.bill_of_material', '=', 'tbl_bills_material_header.id')
                         ->leftJoin('tbl_bills_material_details', 'tbl_bills_material_header.id', '=', 'tbl_bills_material_details.header_id')
                         ->where('header.fg_status', '=', 'Fg Confirmed')
                         ->where('header.id', $production_data->id)
                         ->groupBy('tbl_bills_material_details.material_description')
                         ->get();
                
                      $packaging_data = 0;
                      $raw_data = 0;
                
                      foreach ($pack as $item) {
                         $fg_id = $item->fg_id;
                         $packaging_data += $item->unit * $item->qty;
                      }
                
                      foreach ($getproduction as $getproduction_data) {
                         $raw_data += $getproduction_data->quantity * $getproduction_data->unit;
                      }
                
                      $total = ($raw_data + $packaging_data);
                }
                
                   
                     $query1=DB::table('tbl_production_order_header as header')
                     ->select('header.id','header.production_order','header.production_date','tbl_material_master.material_code','tbl_material_master.material_name','collector.footer_totali','collector_details.quantity','collector_details.price','collector_details.total')
                     ->leftJoin('tbl_cost_collector_header as collector','header.id','=','collector.production_order')
                     ->leftJoin('tbl_cost_collector_details as collector_details','collector.id','=','collector_details.header_id')
                     ->leftJoin('tbl_material_master','header.product','=','tbl_material_master.id');
                      
                     if ($request->from_date2)
                      {
                        $query1->whereDate('header.created_at', '>=', $request->from_date2);
                      }
                     
                     if ($request->to_date2)
                      {
                           $query1->whereDate('header.created_at', '<=', $request->to_date2);
                      } 
                     if($request->production2)
                      {
                        
                           $query1->where('header.id',$request->production2);
                      }
                     if($request->material_name2)
                      {
                           $materialIds = explode(",", $request->material_name2);
                           $query1->whereIn('header.product',$materialIds);
                      }
      
                     $overhead_cost=$query1->get();


                     $query2 = DB::table('tbl_production_order_header as header')
                        ->select('tbl_material_master.material_code','tbl_material_master.material_name',DB::raw('SUM(tbl_bills_material_details.quantity) as quantity'),DB::raw('SUM(tbl_bills_material_details.unit_price) as unit'))
                        // ->leftJoin('tbl_production_order_material_details as details', 'header.id', '=', 'details.header_id')
                        ->leftJoin('tbl_bills_material_header','header.bill_of_material','=','tbl_bills_material_header.id')
                        ->leftJoin('tbl_bills_material_details','tbl_bills_material_header.id','=','tbl_bills_material_details.header_id')
                        ->leftJoin('tbl_material_master', 'tbl_bills_material_details.material_description', '=', 'tbl_material_master.id')
                        ->where('header.fg_status','=','Fg Confirmed'); 
                        if ($request->from_date2) {
                           $query2->whereDate('header.created_at', '>=', $request->from_date2);
                        }
                        if ($request->to_date2) {
                           $query2->whereDate('header.created_at', '<=', $request->to_date2);
                        }
                        if ($request->production2) {
                           $query2->where('header.id', $request->production2);
                        }
                       if ($request->material_name2) {
                           $materialIds = explode(",", $request->material_name2);
                           $query->whereIn('tbl_bills_material_header.product_description', $materialIds);
                        } 
                      $rawmaterial = $query2->groupBy('tbl_bills_material_details.material_description')->get();

                     $query3 = DB::table('tbl_production_order_header as header')
                        ->select('tbl_material_master.material_code',
                           'tbl_material_master.material_name','tbl_fg_header.id as fg_id'
                           ,DB::raw('SUM(tbl_popup_material_details.qty) as consumed_qty'),DB::raw('SUM(tbl_material_master.unit_price) as unit_price')
                        )
                        ->leftJoin('tbl_fg_header', 'header.id', '=', 'tbl_fg_header.production_id')
                        ->leftJoin('tbl_fg_details', 'tbl_fg_header.id', '=', 'tbl_fg_details.header_id')
                        ->leftJoin('tbl_popup_material_details', 'tbl_fg_details.id', '=', 'tbl_popup_material_details.header_id')
                        ->leftJoin('tbl_material_master', 'tbl_popup_material_details.material_id', '=', 'tbl_material_master.id')
                        ->where('header.fg_status','=','Fg Confirmed');
                        if ($request->from_date2) {
                           $query3->whereDate('header.created_at', '>=', $request->from_date2);
                        }
                        if ($request->to_date2) {
                           $query3->whereDate('header.created_at', '<=', $request->to_date2);
                        }
                        if ($request->production2) {
                           $productionIds = explode(",", $request->production2);
                           $query3->whereIn('header.id', $productionIds);
                        }
                        if ($request->fg2) {
                           $fgIds = explode(",", $request->fg2);
                           $query3->whereIn('tbl_fg_header.id', $fgIds);
                        }
                      $packagung_mateiral = $query3->groupBy('tbl_popup_material_details.material_id')->get();
                     
                   $pdfView = View::make('export.pdf.production_cost_analysis_pdf', ['production_cost' => $production_cost,'overhead_cost' => $overhead_cost,'rawmaterial' => $rawmaterial,'packagung_mateiral' => $packagung_mateiral,'get_data' => $get_data,'total'=>$total]);

                   $pdf = PDF::loadHtml($pdfView);

               $pdf->setOptions(['isHtml5ParserEnabled' => true, 'isPhpEnabled' => true]);

               return $pdf->download('production_cost_analysis_pdf.pdf');
               
      }

     public function get_production_cost_analysis_export(Request $request)
       {
            
            return Excel::download(new ProductionCostAnalysisReportExport($request->material_name1,$request->from_date1,$request->to_date1,$request->production1), 'production_cost_analysis_export.xlsx');
  
       }

   
}
