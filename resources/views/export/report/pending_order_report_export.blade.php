
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
			   
			<th style="background:#25258e; color:white;" >Order No. </th>
			<th style="background:#25258e; color:white;" >Order Date </th>
			<th style="background:#25258e; color:white;" >Customer</th>
			<th style="background:#25258e; color:white;" >Material Code</th>
			<th style="background:#25258e; color:white;" >Material Description</th>
			<th style="background:#25258e; color:white;" >Unit</th>
			<th style="background:#25258e; color:white;" >Unit Price</th>
			<th style="background:#25258e; color:white;" >Order Qty</th>
			<th style="background:#25258e; color:white;" >Delivered Qty</th>
			<th style="background:#25258e; color:white;" >Pending Qty</th>

			    
		</tr>
		 
    </thead>
	 
	<tbody>
	 	@foreach($final_data  as $key => $data) 

		<tr>
        <td class='font-weight-bold text-justify text-left'>{{$data['order_no']}}</td>
        <td class='font-weight-bold text-justify text-left'>{{$data['order_date']}}</td>
        <td class='font-weight-bold text-justify text-left'>{{$data['customer']}}</td>
        <td class='font-weight-bold text-justify text-left'>{{$data['material_code']}}</td>
        <td class='font-weight-bold text-justify text-left'>{{$data['material_name']}}</td>
        <td class='font-weight-bold text-justify text-left'>{{$data['unit']}}</td>
        <td class='font-weight-bold text-justify text-left'>{{$data['unit_price']}}</td>
        <td class='font-weight-bold text-justify text-left'>{{$data['order_qty']}}</td>
        <td class='font-weight-bold text-justify text-left'>{{$data['delivery_qty']}}</td>
        <td class='font-weight-bold text-justify text-left'>{{$data['pending_qty']}}</td>
            
    </tr>

    	@endforeach 
	     
	 	</tbody>   
</table>
<br>
