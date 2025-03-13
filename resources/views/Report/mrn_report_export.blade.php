
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
			  <th style='width:50%;' class='text-justify font-weight-bold text-left'>Issue No</th>
                        <th style='width:100%;' class='text-justify font-weight-bold text-left'>Issue Date</th>
                        <th style='width:100%;' class='text-justify font-weight-bold text-left'>Department</th>
                        <th style='width:100%;' class='text-justify font-weight-bold text-left'>Material Discription</th>
                        <th style='width:100%;' class='text-justify font-weight-bold text-left'>Unit</th>
                        <th style='width:100%;' class='text-justify font-weight-bold text-left'>Qty</th>
                        <th style='width:100%;' class='text-justify font-weight-bold text-right'>Unit Price</th>
                        <th style='width:100%;' class='text-justify font-weight-bold text-right'>Total Amount</th>  
			 
		</tr>
		
    </thead>

	 <tbody>
	@foreach ($get_data as $get_datas)
	<?php
	  $total=$get_datas->issue_qty*$get_datas->unit_price;
            $formatted_total = number_format($total, 2, '.', ',');
	?>
		<tr>
                        <td class='font-weight-bold text-left'>{{ $get_datas->issue_no }}</td>
                        <td class='font-weight-bold text-left'>{{ $get_datas->issue_date }}</td>
                        <td class='font-weight-bold text-left'>{{ $get_datas->department }}</td>
                        <td class='font-weight-bold text-left'>{{ $get_datas->material_name }}</td>
                        <td class='font-weight-bold text-left'>{{ $get_datas->unit_notation }}</td>
                        <td class='font-weight-bold text-left'>{{ $get_datas->issue_qty }}</td>
                        <td class='font-weight-bold text-right'>{{ $get_datas->unit_price }}</td>
                        <td class='font-weight-bold text-right'>{{$formatted_total}}</td>
           </tr>
	@endforeach
	
	 </tbody>   
</table>
<br>
