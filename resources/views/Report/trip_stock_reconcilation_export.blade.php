
<br>
<br>
<br>
<br>
<br>
<link src="http://maxcdn.bootstrapcdn.com/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet">
<table>
    <thead>
	<tr>
			<th style='background:#25258e; color:white; text-align: right;' class='text-right' colspan='17'> Convert in Multiple UOM	</th>  
			 		</tr>
	  <tr style="background:#25258e; color:white;" >
		<th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Trip Code</th>
		<th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Trip Date</th>
		<th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Material Code</th>
		<th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Material Name</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Loaded Qty</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Loaded Value</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Sold Qty</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Sold Value</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Sample Qty</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Return Qty</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Bad Qty</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Pcs In Carton</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Closing Qty In Pcs</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Closing Value</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Ctn</th>
		<th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Dzn</th>
		<th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Pcs</th>  
	  </tr>
		  
    </thead>
	 
	<tbody>
    @foreach ($combined_data as $material_id => $data)
        
        <?php
            $ctn=0; 
            $ctn_rem=0; 
            $dzn=0; 
            $dzn_rem=0; 
            $pcs=0; 

            $load=$data['loaded_qty'] ?? 0;
            $sold=$data['sold_qty'] ?? 0;
            $sample=$data['sample_qty'] ?? 0;
            $return=$data['return_qty'] ?? 0;
            $bad=$data['bad_qty'] ?? 0;
            $trip_code=$data['trip_code'] ?? '';
            $trip_date=$data['trip_date'] ?? '';
            $closing=$load + $return - $sold - $sample - $bad;

            $get_packing_size=DB::table('tbl_material_uom')->where("material_id",$data['mat_id'])->where("uom_id",1)->first();
             $get_pcs_price=DB::table('tbl_material_master')->where("id",$data['mat_id'])->first();
            $ctn=intval($closing/$get_packing_size->packing_size);
            $ctn_rem=intval($closing%$get_packing_size->packing_size);
                            $load_value=$load*($get_pcs_price->unit_price);
                            $closing_value=$closing*($get_pcs_price->unit_price);
							$sold_value=$sold*($get_pcs_price->unit_price); 

            if($ctn_rem>=12)
            {
                $dzn=intval($ctn_rem/12);
                $dzn_rem=intval($ctn_rem%12);
                $pcs=$dzn_rem;
            }
            else
            {
                $pcs=$ctn_rem;

            }

        ?>  


        <tr>
            <td class='font-weight-bold text-left'>{{$trip_code}}</td>
            <td class='font-weight-bold text-left'>{{$trip_date}}</td>
            <td class='font-weight-bold text-left'>{{$data['code']}}</td>
            <td class='font-weight-bold text-left'>{{$data['material_name']}}</td>
            <td class='font-weight-bold text-left'>{{number_format($load,2)}}</td>
            <td class='font-weight-bold text-left'>{{number_format($load_value,2)}}</td>
            <td class='font-weight-bold text-left'>{{number_format($sold,2)}}</td>
            <td class='font-weight-bold text-left'>{{number_format($sold_value,2)}}</td>
            <td class='font-weight-bold text-right'>{{number_format($sample,2)}}</td>
            <td class='font-weight-bold text-right'>{{number_format($return,2)}}</td>
            <td class='font-weight-bold text-right'>{{number_format($bad,2)}}</td>
            <td class='font-weight-bold text-right'>{{$get_packing_size->packing_size}}</td>
            <td class='font-weight-bold text-right'>{{number_format(abs($closing),2)}}</td>
            <td class='font-weight-bold text-right'>{{number_format(abs($closing_value),2)}}</td>
            <td class='font-weight-bold text-right'>{{number_format($ctn)}}</td>
            <td class='font-weight-bold text-right'>{{number_format($dzn)}}</td>
            <td class='font-weight-bold text-right'>{{number_format($pcs)}}</td>
        </tr>  
    @endforeach
</tbody>
   
</table>
<br>
