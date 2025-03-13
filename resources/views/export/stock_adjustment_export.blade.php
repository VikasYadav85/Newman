<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
    <tr>			
        <th>Distributor</th>
        <th>Warehouse</th>
        <th>Stock Adjust Number</th>
        <th>PI Count No</th>
        <th>PI Count Date</th>
        <th>Entered By</th>
         <th>Count Remark</th>
        

    </tr>
    </thead>
    <tbody>
    
        <tr> 
            <td>{{$header[0]->customer_code}} - {{$header[0]->customer_name}}</td>
            <td>{{$header[0]->warehouse_code}} - {{$header[0]->warehouse_name}}</td>
            <td>{{$header[0]->stock_adjustment_number}}</td>
            <td>{{$header[0]->pi_numner}}</td>
			<td>{{date("d M Y", strtotime($header[0]->pi_count_date))}}</td> 
			<td>{{$header[0]->user_code}} - {{$header[0]->user_name}}</td>
            <td>{{$header[0]->remark}}</td> 
        </tr>
   
    </tbody>
</table>
<br>

         <table>
		 	
			<tr>
				<th>Material Code</th>
				<th>Material Name</th>
				<th>Available Unit</th>
				<th>Available Qty</th>  
				<th>Onhand Qty</th>  
				<th>Variance in Qty</th>  
				  
			</tr>
			@foreach($details as $details)
		   <tr>
				<td>{{$details->material_code}}</td>
				<td>{{$details->material_name}}</td>
				<td>{{$details->unit_notation}}</td>
				<td>{{$details->available_qty}}</td>		
				<td>{{$details->onhand_qty}}</td>		
				<td>{{$details->variance_qty}}</td>		
	
	       </tr>
           @endforeach
		</table>