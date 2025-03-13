
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
        @if($report_with == 1)
			 
			<th style="background:#25258e; color:white;" >Order No.</th>
			<th style="background:#25258e; color:white;" > Order Date</th>
			<th style="background:#25258e; color:white;" > Route Name</th>
			<th style="background:#25258e; color:white;" >Customer Name</th>
			<th style="background:#25258e; color:white;" >Order Value</th>
			<th style="background:#25258e; color:white;" >Delivery Status</th> 
		@endif 
		</tr> 
    </thead> 
	<tbody>

	@if($report_with == 1)

	@foreach($final_data['rr_name'] as $r_names => $rtname )   
	    <tr> 
		    <td class='font-weight-bold  text-left'>{{$final_data['in_no'][$r_names]}}</td>
		    <td class='font-weight-bold  text-left'>{{date("Y m d g:i A", strtotime($final_data['in_date'][$r_names]))}}</td>
			<td class='font-weight-bold  text-left'>{{$rtname}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['cus_name'][$r_names]}}</td>
		    <td class='font-weight-bold  text-right' style="text-align: right; font-weight: bold;" >{{number_format($final_data['in_value'][$r_names],2)}}</td>
			<td class='font-weight-bold  text-left'>{{$final_data['load_status'][$r_names]}}</td>   
		   	     
        </tr>
  
    @endforeach     
	  <tr >
			<th style="background:#d27979;  text-align: right; font-weight: bold;" colspan='4' >Total Sales </th> 
			<th style="background:#d27979; font-weight: bold; text-align: right;">{{number_format($final_total,2)}}</th>
        </tr>  
	@endif
	
	 </tbody>   
</table>
<br>


<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
        @if($report_with == 2) 
			<th style="background:#25258e; color:white;" >Order No.</th>
		 	<th style="background:#25258e; color:white;" > Route Name</th>
		 	<th style="background:#25258e; color:white;" >Material Code</th>
			<th style="background:#25258e; color:white;" >Material Description</th>
			<th style="background:#25258e; color:white;" >Unit</th>
			<th style="background:#25258e; color:white;" >Initial Qty</th> 
			<th style="background:#25258e; color:white;" >Approved Qty</th>
		
			<th style="background:#25258e; color:white;" >Deliverd Qty</th>
			<th style="background:#25258e; color:white;" >Stock Out Qty</th>
			<th style="background:#25258e; color:white;" >%</th>
			 
		@endif 
		</tr> 
    </thead> 
	<tbody>
	 
	@if($report_with == 2) 
	@foreach($final_data['rr_name'] as $r_names => $rtname ) 
      <?php
	                $total_base_sales  = array(); 
	                $test = isset($final_data['delivery_qty'][$r_names]) ? $final_data['delivery_qty'][$r_names] : 0;
					$test1 = isset($final_data['total_varience'][$r_names]) ? $final_data['total_varience'][$r_names] : 0;
					$test2 = isset($final_data['percentege'][$r_names]) ? $final_data['percentege'][$r_names] : 0;
					$test3 = isset($final_data['initial_qty'][$r_names]) ? $final_data['initial_qty'][$r_names] : 0;		 
	        ?>
	    <tr> 
			<td class='font-weight-bold  text-left'>{{$final_data['in_no'][$r_names]}}</td>
		      <td class='font-weight-bold  text-left'>{{$rtname}}</td>
		       <td class='font-weight-bold  text-left'>{{$final_data['m_code'][$r_names]}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['m_name'][$r_names]}}</td> 
			<td class='font-weight-bold  text-left'>PCS</td> 
			<td class='font-weight-bold  text-left'>{{number_format($test3)}}</td>
		     <td class='font-weight-bold  text-right' style="text-align: right;">{{number_format($final_data['qty'][$r_names])}}</td>
			
		 	 <td class='font-weight-bold  text-left'>{{number_format($test)}}</td>
			 <td class='font-weight-bold  text-left'>{{number_format($test1)}}</td>
			 <td class='font-weight-bold  text-left'>{{$test2}}</td>
        </tr> 
	@endforeach    
	@endif
	
	 </tbody>   
</table>

<br>
 