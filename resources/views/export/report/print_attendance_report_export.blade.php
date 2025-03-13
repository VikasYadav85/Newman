
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
	  <tr style="background:#25258e; color:white;" >
		<th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Date</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Days</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Employee</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>First Half	</th>
        <th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Second Half</th>
	  </tr>
		
    </thead>
	 
	<tbody>
    @foreach($holidays as $key => $holidays_data)

        @php
            $status = "";
            $status1 = "";
        @endphp

        @if($holidays_data->First_half === "P") 
            @php
                $status="Present";
            @endphp
        @elseif($holidays_data->First_half === "A") 
            @php
                $status="Absent";
            @endphp
        @elseif($holidays_data->First_half === "L") 
            @php
                $status="Leave";
            @endphp
        @elseif($holidays_data->First_half === "H") 
            @php
                $status="Holiday";
            @endphp
        @endif

        @if($holidays_data->Second_alf === "P") 
            @php
                $status1="Present";
            @endphp
        @elseif($holidays_data->Second_alf === "A") 
            @php
                $status1="Absent";
            @endphp
        @elseif($holidays_data->Second_alf === "L") 
            @php
                $status1="Leave";
            @endphp
        @elseif($holidays_data->Second_alf === "H") 
            @php
                $status1="Holiday";
            @endphp
        @endif

        <tr>
            <td class='font-weight-bold text-left'>{{$holidays_data->date}}</td>
            <td class='font-weight-bold text-left'>{{$holidays_data->days}}</td>
            <td class='font-weight-bold text-left'>{{$holidays_data->emp_code}} -{{$holidays_data->emp_name}}</td>
            <td class='font-weight-bold text-left'>{{$status}}</td>
            <td class='font-weight-bold text-left'>{{$status1}}</td>
        </tr>
    @endforeach
</tbody>
   
</table>
<br>
