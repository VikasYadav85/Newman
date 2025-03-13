
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
			<th style="background:#25258e; width:18%; color:white;" >S. No</th>
			<th style="background:#25258e; width:18%; color:white;" > Expense Type</th>
			@foreach ($month as $monthName)
				<th  style="background:#25258e; width:18%; color:white;">{{$monthName}}</th>
			@endforeach
 
		</tr>
		
    </thead>

	<tbody>

			@php $sn = 1; @endphp
			@foreach ($get_data as $get_datas)
			<tr>
				<td class="font-weight-bold text-left">{{ $sn }}</td>
				<td class="font-weight-bold text-left">{{ $get_datas->expense_name }}</td>
		
				@php
					$counts = [];
					foreach ($get_data as $monthly_data) {
						if ($monthly_data->expense_name == $get_datas->expense_name) {
							$counts[$monthly_data->month] = $monthly_data->count;
						}
					}
				@endphp
		
				@foreach ($month as $monthName)
					@php
						$count = isset($counts[$monthName]) ? $counts[$monthName] : 0;
					@endphp
					<td class="font-weight-bold text-left">{{ $count }}</td>
				@endforeach
		
			</tr>
			@php $sn++; @endphp
		@endforeach
		


	
	 </tbody>   
</table>
<br>
