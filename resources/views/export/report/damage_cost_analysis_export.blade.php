
<br>
<br>
<br>
<br>
<br>
<link src="http://maxcdn.bootstrapcdn.com/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet">
<table>
    <thead>
	
	  <tr style="background:#25258e; color:white;" >
		<th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Production Order No.</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Production Date</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Material</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Planned Qty</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Produced Qty</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Rejection Qty</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Planned Rejection %</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Actual Rejection %</th>
	  </tr>
		
    </thead> 
	 
	<tbody>
    @foreach($production as $production_data)
        
        <?php
            $actual= 100-($production_data->produced_qty / $production_data->qty_to_produced * 100);
        ?>  
 
        <tr>
            <td class='font-weight-bold text-left'>{{$production_data->production_order}}</td>
            <td class='font-weight-bold text-left'>{{date('d-m-Y',strtotime($production_data->production_date))}}</td>
            <td class='font-weight-bold text-left'>{{$production_data->material_code}} -{{$production_data->material_name}}</td>
            <td class='font-weight-bold text-right'>{{number_format($production_data->qty_to_produced,2)}}</td>
            <td class='font-weight-bold text-right'>{{number_format($production_data->produced_qty,2)}}</td>
            <td class='font-weight-bold text-right'>{{number_format($production_data->rejected_qty,2)}}</td>
            <td class='font-weight-bold text-right'>{{number_format($production_data->damaged_percentage,2)}}</td>
            <td class='font-weight-bold text-right'>{{number_format($actual,2)}}</td>
        </tr>
    @endforeach
</tbody>
   
</table>
<br>
