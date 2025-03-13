
<br>
<br>
<br>
<br>
<br>
<link src="http://maxcdn.bootstrapcdn.com/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet">
<table>
    <thead>
	
	  <tr style="background:#25258e; color:white;" >
		<th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Production Order No.</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Production Date</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Overhead Cost</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Raw Material Cost</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Packaging Material Cost</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Total Cost</th>
         
	  </tr>
		
    </thead>
	 
	<tbody>
    @foreach($production as $production_data)
         <?php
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
         ?>
        <tr>
            <td class='font-weight-bold text-left'>{{$production_data->production_order}}</td>
            <td class='font-weight-bold text-left'>{{date('d-m-Y',strtotime($production_data->production_date))}}</td>
            <td class='font-weight-bold text-right'>{{number_format($overhead_cost,2)}}</td>
            <td class='font-weight-bold text-right'>{{number_format($raw_data,2)}}</td>
            <td class='font-weight-bold text-right'>{{number_format($packaging_data,2)}}</td>
            <td class='font-weight-bold text-right'>{{number_format($total,2)}}</td>
        </tr>
    @endforeach 
</tbody>
   
</table>
<br>
