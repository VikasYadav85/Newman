
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
	  <tr style="background:#25258e; color:white;" >
		<th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Production Number</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Production Date</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Material</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Unit</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Total Consumed Qty</th>
	  </tr>
		
    </thead>
	 
	<tbody>
       @if($production->isEmpty())
         
           <tr> <td colspan='5' style='color:red;'>No Data Found</td> </tr> 
         
       @else
          
    @foreach($production as $production_data)
  
        <tr>
            <td class='font-weight-bold text-left'>{{$production_data->production_order}}</td>
            <td class='font-weight-bold text-left'>{{date('d-m-Y',strtotime($production_data->production_date))}}</td>
            <td class='font-weight-bold text-left'>{{$production_data->material_code}} -{{$production_data->material_name}}</td>
            <td class='font-weight-bold text-right'>{{$production_data->unit_notation}}</td>
            <td class='font-weight-bold text-right'>{{number_format($production_data->consumed_qty,2)}}</td>
        </tr>
    @endforeach
    @endif
</tbody>
   
</table>
<br>
