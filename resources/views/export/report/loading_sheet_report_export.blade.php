
<br>
<br>
<br>
<br>
<br>
 
<table>
<thead>
	 	<tr >
     		<th  > </th>
			 
			<th   > <h1> <b>Loading Sheet </b></h1>     </th>
			<th  >    </th>
			<th  ></th>
			<th  ></th>
			<th  ></th> 
		</tr> 
    </thead> 
</table>
		
    <b style="font-size:13px;">From Date: </b> {{date("d-m-Y", strtotime($final_datas['fromdate']))}}   <br> 	
	  <b style="font-size:13px; ">To Date: </b> {{date("d-m-Y", strtotime($final_datas['todate']))}}
	   <br>
	<b style="font-size:13px; ">	Sales Area: </b> {{$final_datas['sales_area_name']}} <br>
	

	@if($final_data['request_route_id']=='0') 
				 
	<b style="font-size:13px; font-weight: bold;">Pre Sellers:</b>
	                   @foreach( $final_datas['pre_salesman'] as $p_slaesman => $final_p_salesman_name) 
					{{$final_p_salesman_name}} , @endforeach     <br>	  
					  
					<b style="font-size:13px; ">Delivery Person: </b>   @foreach( $final_datas['delivery_salesman'] as $slaesman => $final_salesman_name) 
					{{$final_salesman_name}} , @endforeach  <br>
				
				
				 @else
				 <b style="font-size:13px; ">Pre Sellers:</b> {{$final_datas['pre_salesman']}} <br>
				<b style="font-size:13px; ">Delivery Person: </b>  {{$final_datas['delivery_salesman']}} <br>  
				 @endif
<table>
 
    <thead>
	 	<tr style="background:#25258e; color:white;" >
     		<th style="background:#25258e; color:white;" >Material Code</th>
			<th style="background:#25258e; color:white;" >Material Description</th>
			<th style="background:#25258e; color:white;" > Pieces in a Carton </th>
			<th style="background:#25258e; color:white;" >Main Loading in Pcs </th>
			<th style="background:#25258e; color:white;" >Selling Price </th>
			<th style="background:#25258e; color:white;" >Carton</th>
			<th style="background:#25258e; color:white;" >Dozen</th>
			<th style="background:#25258e; color:white;" >Pcs</th> 
			<th style="background:#25258e; color:white;" >Total Value</th> 
		</tr> 
    </thead> 
	 <tbody>
	        @php  $footer_total=0;  @endphp
			@foreach($get_data as $key=> $row ) 	
				<?php 
					$ctn=0; 
					$ctn_rem=0; 
					$dzn=0; 
					$dzn_rem=0; 
					$pcs=0; 
					$model  =  $row->material_id  >  0   ? "modal" : "";
					$data_target  = $row->material_id  > 0  ? "#myModal_sales" : "";
					$class= $row->material_id  > 0  ? " report_modal" : "";  
					
					$get_packing_size=DB::table('tbl_material_uom')->where("material_id",$row->material_id)->where("uom_id",1)->first();
					$selling_price=DB::table('tbl_pricing_plan')
									->leftJoin('tbl_new_price', 'tbl_new_price.header_id', '=', 'tbl_pricing_plan.id')
									->where('tbl_pricing_plan.status','=','active')
									->where("tbl_new_price.material_id",$row->material_id)->where("tbl_new_price.uom_id",3)->first();

						$selling=isset($selling_price) ? $selling_price->new_price : $row->unit_price;
					
						$total_row=round($selling*$row->total_qty,2);
						$footer_total+=$total_row;

						$ctn=intval($row->total_qty/$get_packing_size->packing_size);
						$ctn_rem=intval($row->total_qty%$get_packing_size->packing_size);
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
				<td>{{$get_packing_size->packing_size}}</td> 
				<td  style='text-align=left !important;'>{{number_format($row->total_qty)}}</td>  
				<td  style='text-align=left !important;'>{{number_format( $selling)}}</td> 
				<td  style='text-align=left !important;'>{{number_format($ctn)}}</td>  
				<td  style='text-align=left !important;'>{{number_format($dzn)}}</td>   				
				<td  style='text-align=left !important;'>{{number_format($pcs)}}</td>   				
				<td  style='text-align=left !important;'>{{number_format( $total_row)}}</td>   				
				</tr> 	
				 
			@endforeach  
		 		
			<tr>
								
				<td  style='text-align=left !important;' colspan="8">Total Loading Value</td>   				
				<td  style='text-align=left !important;'>{{number_format( $footer_total)}}</td>   				
				</tr> 	
	
	 </tbody>   
</table>
<br>
