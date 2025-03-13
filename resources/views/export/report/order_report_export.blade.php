
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >

        @if($report_type == 1)
			 
			<th style="background:#25258e; color:white;" >Order No.</th>
			<th style="background:#25258e; color:white;" > Order Date</th>
			<th style="background:#25258e; color:white;" > Route Name</th>
			<th style="background:#25258e; color:white;" >Customer Name</th>
			<th style="background:#25258e; color:white;" >Invoice Value</th>
	
			 
		@elseif($report_type == 2) 
  
			<th style="background:#25258e; color:white;" >Order No.</th>
			<th style="background:#25258e; color:white;" > Order Date</th>
			<th style="background:#25258e; color:white;" > Route Name</th>
			<th style="background:#25258e; color:white;" >Customer Name</th> 
			<th style="background:#25258e; color:white;" >Material Code</th>
			<th style="background:#25258e; color:white;" >Material Description</th>
			<th style="background:#25258e; color:white;" >Unit</th>
			<th style="background:#25258e; color:white;" >Unit Price</th>
			<th style="background:#25258e; color:white;" >Quantity</th> 
			<th style="background:#25258e; color:white;" >Total Value</th>
			 
		@endif

		</tr> 
    </thead> 
	<tbody>

	@if($report_type == 1)


<?php $final_total=0 ; ?>


	@foreach($get_sales_header_data as $key=> $header  )  



	 <?php 
		 $payment_status1='';
 
		 $outstanding= DB::table('tbl_outstanding_details')
					  ->select('tbl_outstanding_details.amount_outsatnding')
					 ->where('tbl_outstanding_details.invoice_id',$header->header_ids)
					 ->get()->first();

			 if($outstanding==null){
				   $payment_status1="Fully Paid";
			  }
			  elseif($outstanding->amount_outsatnding == $header->total_invoice_value){
				   $payment_status1="Pending";
			  }elseif($outstanding->amount_outsatnding < $header->total_invoice_value){
				   $payment_status1="Partial";
			  } 
				$final_total += $header->total_invoice_value;	
		?>
	 
	    <tr> 
		    <td class='font-weight-bold  text-left'>{{$header->order_number}}</td>
		    <td class='font-weight-bold  text-left'>{{date("Y m d g:i A", strtotime($header->order_date))}}</td>
			<td class='font-weight-bold  text-left'>{{$header->route_code}} - {{$header->route_name}} </td>
		    <td class='font-weight-bold  text-left'>{{$header->cust_code}} - {{$header->customer_name}}</td>
		    <td class='font-weight-bold  text-right' style="text-align: right; font-weight: bold;" >{{number_format($header->total_invoice_value,2)}}</td>   

		     
        </tr>
  
    @endforeach     
	  <tr >
			<th style="background:#d27979;  text-align: right; font-weight: bold;" colspan='4' >Total Sales </th> 
			<th style="background:#d27979; font-weight: bold; text-align: right;">{{number_format($final_total,2)}}</th>
        </tr> 

	@elseif($report_type == 2)


<?php $final_total=0; ?>

	@foreach($get_sales_header_data as $key=> $details )

	<?php 	$final_total += $details->net_amount + $details->vat; ?>

	    <tr>
			<td class='font-weight-bold  text-left'>{{$details->order_number}}</td>
		    <td class='font-weight-bold  text-left'>{{date("Y m d g:i A", strtotime($details->order_date))}}</td>
		    <td class='font-weight-bold  text-left'>{{$details->route_code}} - {{$details->route_name}}</td>
		    <td class='font-weight-bold  text-left'>{{$details->cust_code}}-{{$details->customer_name}}</td>
		    <td class='font-weight-bold  text-left'>{{$details->material_code}}</td>
		    <td class='font-weight-bold  text-left'>{{$details->material_name}}</td>
		    <td class='font-weight-bold  text-left'>{{$details->unit_notation}}</td>
		    <td class='font-weight-bold  text-right' style="text-align: right;">{{$details->unite_price}}</td> 
		    <td class='font-weight-bold  text-right' style="text-align: right;">{{$details->quantity}}</td>
		    <td class='font-weight-bold font-weight-bold  text-right' style="text-align: right; font-weight: bold;">{{number_format($details->net_amount + $details->vat,2)}}</td>   
 
        </tr>

	
	@endforeach   
	     <tr >
			<th style="background:#d27979;  text-align: right; font-weight: bold;" colspan='9' >Total Sales </th> 
			<th style="background:#d27979; font-weight: bold; text-align: right;">{{number_format($final_total,2)}}</th> 
        </tr> 
	@endif
	
	 </tbody>   
</table>
<br>
