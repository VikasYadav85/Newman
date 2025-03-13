
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
	  <tr style="background:#25258e; color:white;" >
		<th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Production Order No.</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Production Date</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Material</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Unit</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Planned Quantity</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Produced Quantity</th>
	  </tr>
		
    </thead>
	 
	<tbody>
    @foreach($production as $production_data)
  
        <tr>
            <td class='font-weight-bold text-left'>{{$production_data->production_order}}</td>
            <td class='font-weight-bold text-left'>{{date('d-m-Y',strtotime($production_data->production_date))}}</td>
            <td class='font-weight-bold text-left'>{{$production_data->material_code}} -{{$production_data->material_name}}</td>
            <td class='font-weight-bold text-right'>{{$production_data->unit_notation}}</td>
            <td class='font-weight-bold text-right'>{{number_format($production_data->qty_to_produced,2)}}</td>
            <td class='font-weight-bold text-right'>{{number_format($production_data->produced_qty,2)}}</td>
        </tr>
    @endforeach
</tbody>
   
</table>
<br>
