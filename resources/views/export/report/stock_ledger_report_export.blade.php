
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	 <tr>
			<th style='background:#25258e; color:white; text-align: right;' class='text-right' colspan='12'> Convert in Multiple UOM	</th>  
			 		</tr>
		<tr style="background:#25258e; color:white;" >
        
			<th style="background:#25258e; color:white;" >Material Code</th>
			<th style="background:#25258e; color:white;" >Material Name</th>
			<th style="background:#25258e; color:white;" >UOM  </th>
			<th style="background:#25258e; color:white;" >Unit Price</th>
			<th style="background:#25258e; color:white;" >Opening Qty</th>
			<th style="background:#25258e; color:white;" >Receipt Qty</th>
			<th style="background:#25258e; color:white;" >Issued Qty</th>
			<th style="background:#25258e; color:white;" >Closing Qty</th>
			
			<th style="background:#25258e; color:white;" >Packing Size</th> 
			<th style="background:#25258e; color:white;" >Ctn</th>
			<th style="background:#25258e; color:white;" >Dzn</th>
			<th style="background:#25258e; color:white;" >Pcs</th>
			 
		</tr> 
    </thead> 
	 <tbody>


			@foreach($get_data as $key=> $row ) 	
			 <?php

			$ctn=0; 
			$ctn_rem=0; 
			$dzn=0; 
			$dzn_rem=0; 
			$pcs=0; 


			$get_packing_size=DB::table('tbl_material_uom')->where("material_id",$row->material_id)->where("uom_id",1)->first();
           
			$grn=(isset($grn_array[$row->material_id]) ? $grn_array[$row->material_id]:0 );
			$stock_pos=(isset($pos_stock_adj_arr[$row->material_id]) ? $pos_stock_adj_arr[$row->material_id] :0 );
			$rtn_good=(isset($return_array[$row->material_id]) ? $return_array[$row->material_id] :0 );

			$deliveryqty=(isset($delivery_array[$row->material_id]) ? $delivery_array[$row->material_id] :0 );
			$stock_neg=(isset($neg_stock_adj_array[$row->material_id]) ? $neg_stock_adj_array[$row->material_id] :0 );
			$opening_qty=(isset($row->opening_qty) ? $row->opening_qty :0 );
			$receipt_qty=$grn+$stock_pos+$rtn_good;
			$issued_qty=$deliveryqty+$stock_neg;

			$closing_qty=($opening_qty+$receipt_qty)-$issued_qty;
              
				if ($get_packing_size && isset($get_packing_size->packing_size) && $get_packing_size->packing_size > 0) {
					$ctn = intval($closing_qty / $get_packing_size->packing_size);
					$ctn_rem = intval($closing_qty % $get_packing_size->packing_size);
				} else {
					 
					$ctn = intval($closing_qty);
					$ctn_rem = intval($closing_qty);
				}

		 
			if($ctn_rem>=12){
				$dzn=intval($ctn_rem/12);
				$dzn_rem=intval($ctn_rem%12);
				$pcs=$dzn_rem;
			}else{
				$pcs=$ctn_rem;

			}	
			  
			?>
				<tr>
					<td>{{$row->material_code}}</td>
					<td>{{$row->material_name}}</td> 
					<td>{{$row->unit_notation}}</td> 
					<td style='text-align=left !important;'>{{number_format($row->unite_price,2)}}</td> 
					<td style='text-align=left !important;'>{{number_format($opening_qty)}}</td> 
					<td style='text-align=left !important;'>{{number_format($receipt_qty)}}</td> 
					<td style='text-align=left !important;'>{{number_format($issued_qty)}}</td> 
					<td style='text-align=left !important;'>{{number_format($closing_qty)}}</td> 
					<td style='text-align=left !important;'>{{number_format($get_packing_size ? $get_packing_size->packing_size : 0)}}</td> 
					<td style='text-align=left !important;'>{{number_format($ctn)}}</td> 
					<td style='text-align=left !important;'>{{number_format($dzn)}}</td>  
					<td style='text-align=left !important;'>{{number_format($pcs)}}</td>   				
				</tr> 	
					
			@endforeach  
		 		
			 
	
	 </tbody>   
</table>
<br>
