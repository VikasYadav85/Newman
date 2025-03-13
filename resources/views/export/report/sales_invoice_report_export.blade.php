
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
        @if($report_type == 1)
			<th style="background:#25258e; color:white;" >Invoice No.</th>
			<th style="background:#25258e; color:white;" > Invoice Date</th>
			<th style="background:#25258e; color:white;" >Customer Name</th>
			<th style="background:#25258e; color:white;" >Warehouse Name</th>
			<th style="background:#25258e; color:white;" >Invoice Value</th>
			<th style="background:#25258e; color:white;" >Payment Status</th>
		@elseif($report_type == 2)
			<th style="background:#25258e; color:white;" >Invoice No.</th>
			<th style="background:#25258e; color:white;" > Invoice Date</th>
			 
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

	@foreach($get_data1 as $key=> $details)
	
	
	      <?php 
	           $payment_status1='';
			   $count= DB::table('tbl_company_outstanding')->select('tbl_company_outstanding.id')->where('tbl_company_outstanding.invoice_id','=',$details->id)->get()->first();
				 
			   if(empty($count))
			   {
				   $payment_status1="Fully Paid";
			   }else{
				   $payment_status1="Pending";
			   }
	      ?>
	  

	        <tr>
		        
				<td class='font-weight-bold  text-left'> {{$details->invoice_number}} </td>
				<td class='font-weight-bold  text-left'>{{date("d M Y g:i A",strtotime($details->created_at))}}</td>
				<td class='font-weight-bold  text-left'>{{$details->customer_code}} - {{$details->customer_name}}</td>
				<td class='font-weight-bold  text-left'>{{$details->warehouse_code}} - {{$details->warehouse_name}}</td>
				<td style='text-align:right' class='font-weight-bold  text-right'>{{number_format($details->total_invoice_value,2)}}</td>
				<td class='font-weight-bold  text-left'>{{$payment_status1}}</td>
		
            </tr> 

    @endforeach 

	@elseif($report_type == 2)

	@foreach($get_data1 as $details)

	    <tr>
		
			        <td class='font-weight-bold  text-left'>{{$details->invoice_number}}</td>
					<td class='font-weight-bold  text-left'>{{date("d M Y g:i A",strtotime($details->created_at))}}</td>
					<td class='font-weight-bold  text-left'>{{$details->material_code}}</td>
					<td class='font-weight-bold  text-left'>{{$details->material_name}}</td>
					<td class='font-weight-bold  text-left'>{{$details->unit_notation}}</td>
					<td style='text-align:right' class='font-weight-bold  text-align:right'>{{number_format($details->unit,2)}}</td>
					<td class='font-weight-bold  text-right'>{{number_format($details->qty)}}</td>
					<td style='text-align:right' class='font-weight-bold  text-align:right'>{{number_format($details->total,2)}}</td>


        </tr>
		$final_total +=$details->total;
	@endforeach
	<tr>
	<th style='background:#d27979; width:18%; font-weight: bold; text-align:right ' class='font-weight-bold text-right' colspan='7'>Total</th>
	<th style='background:#d27979; width:18%; font-weight: bold; text-align:right' class='font-weight-bold text-right'>{{number_format($final_total,2)}}</th>

 
	</tr>

	@endif
	
	 </tbody>   
</table>
<br>
