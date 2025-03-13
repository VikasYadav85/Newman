
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
        @if($report_with == 1)
			 
			<th style="background:#25258e; color:white;" >Invoice No.</th>
			<th style="background:#25258e; color:white;" > Invoice Date</th>
			<th style="background:#25258e; color:white;" > Route Name</th>
			<th style="background:#25258e; color:white;" >Customer Name</th>
			<th style="background:#25258e; color:white;" >Discount Value</th>
			<th style="background:#25258e; color:white;" >Invoice Value</th>
			<th style="background:#25258e; color:white;" >Payment Status</th>
			 
		@elseif($report_with == 2) 
			<th style="background:#25258e; color:white;" >Invoice No.</th>
			<th style="background:#25258e; color:white;" > Invoice Date</th>
			<th style="background:#25258e; color:white;" > Route Name</th>
			<th style="background:#25258e; color:white;" >Customer Name</th> 
			<th style="background:#25258e; color:white;" >Material Code</th>
			<th style="background:#25258e; color:white;" >Material Description</th>
			<th style="background:#25258e; color:white;" >Unit</th>
			<th style="background:#25258e; color:white;" >Unit Price</th>
			<th style="background:#25258e; color:white;" >Quantity</th> 
			<th style="background:#25258e; color:white;" >Discount Value</th>
			<th style="background:#25258e; color:white;" >Total Value</th>
			 
		@endif

		</tr> 
    </thead> 
	<tbody>

	@if($report_with == 1)

	@foreach($final_data['rr_name'] as $r_names => $rtname )  
	 
	 <?php 
		$payment_status1='';
			   $count= DB::table('tbl_route_invoice_header')->select('tbl_route_invoice_header.id')->where('tbl_route_invoice_header.invoice_number','!=', ' ')->get()->first();
				 
				if(empty($count))
				{
					$payment_status1="Pending";
				}else{
					$payment_status1="Fully Paid";
				}
		?>
	 
	    <tr> 
		    <td class='font-weight-bold  text-left'>{{$final_data['in_no'][$r_names]}}</td>
		    <td class='font-weight-bold  text-left'>{{date("Y m d g:i A", strtotime($final_data['in_date'][$r_names]))}}</td>
			<td class='font-weight-bold  text-left'>{{$rtname}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['cus_name'][$r_names]}}</td>
		    <td class='font-weight-bold  text-right' style="text-align: right; font-weight: bold;" >{{number_format($final_data['total_discount'][$r_names],2)}}</td>   
			<td class='font-weight-bold  text-right' style="text-align: right; font-weight: bold;" >{{number_format($final_data['in_value'][$r_names],2)}}</td>
		    <td class='font-weight-bold  text-right' style="text-align: right; font-weight: bold;" >{{$payment_status1}}</td>   
		     
        </tr>
  
    @endforeach     
	  <tr >
			<th style="background:#d27979;  text-align: right; font-weight: bold;" colspan='4' >Total Sales </th> 
			<th style="background:#d27979; font-weight: bold; text-align: right;">{{number_format($final_total_disc,2)}}</th>
			<th style="background:#d27979; font-weight: bold; text-align: right;">{{number_format($final_total,2)}}</th>
        </tr> 
	@elseif($report_with == 2)

	@foreach($final_data['rr_name'] as $r_names => $rtname )

	    <tr>

			<td class='font-weight-bold  text-left'>{{$final_data['in_no'][$r_names]}}</td>
		    <td class='font-weight-bold  text-left'>{{date("Y m d g:i A", strtotime($final_data['in_date'][$r_names]))}}</td>
		    <td class='font-weight-bold  text-left'>{{$rtname}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['cus_name'][$r_names]}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['m_code'][$r_names]}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['m_name'][$r_names]}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['unit'][$r_names]}}</td>
		    <td class='font-weight-bold  text-right' style="text-align: right;">{{number_format($final_data['unit_price'][$r_names],2)}}</td> 
		    <td class='font-weight-bold  text-right' style="text-align: right;">{{$final_data['qty'][$r_names]}}</td>
		    <td class='font-weight-bold font-weight-bold  text-right' style="text-align: right; font-weight: bold;">{{number_format($final_data['discount'][$r_names],2)}}</td>   
			<td class='font-weight-bold font-weight-bold  text-right' style="text-align: right; font-weight: bold;">{{number_format($final_data['total_value'][$r_names],2)}}</td>
 
        </tr>

	
	@endforeach   
	     <tr >
			<th style="background:#d27979;  text-align: right; font-weight: bold;" colspan='9' >Total Sales </th> 
			<th style="background:#d27979; font-weight: bold; text-align: right;">{{number_format($final_total_disc,2)}}</th> 
			<th style="background:#d27979; font-weight: bold; text-align: right;">{{number_format($final_total,2)}}</th> 
        </tr> 
	@endif
	
	 </tbody>   
</table>
<br>
