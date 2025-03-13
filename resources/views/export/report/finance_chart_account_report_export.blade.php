
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >

			<th style="background:#25258e; color:white;" >S.No#</th>
			<th style="background:#25258e; color:white;" > GL Code</th>
			<th style="background:#25258e; color:white;" >GL Description</th>
			<th style="background:#25258e; color:white;" >GL Type</th>
			<th style="background:#25258e; color:white;" >Group</th>
			<th style="background:#25258e; color:white;" >Account Division</th>
			
			<th style="background:#25258e; color:white;" >Sub Group</th>
			<th style="background:#25258e; color:white;" >Status</th>

		</tr>
		
    </thead>
	<tbody>
    @php $i  = 1; @endphp
	@foreach($datas as $key => $data)

	    <tr>
		
		    <td class='font-weight-bold  text-left'>{{$i}}</td>
		    <td class='font-weight-bold  text-left'>{{$data->gl_code}}</td>
		    <td class='font-weight-bold  text-left'>{{$data->gl_name}}</td>
		    <td class='font-weight-bold  text-right'>{{($data->gl_type == 1 ? 'Profit & Loss' : ($data->gl_type == 2 ? 'Balance Sheet' : ''))}}</td>
		    <td class='font-weight-bold  text-left'>{{ucfirst($data->group_name)}}</td>
		    <td class='font-weight-bold  text-left'>
			  @if($data->account_division == 1)
                Manufacturing
                @elseif($data->account_division == 2)
                  Export
              @else
       
          @endif
			  </td>
			
		    <td class='font-weight-bold  text-left'>{{ucfirst($data->sub_account_group)}}</td>
		    <td class='font-weight-bold  text-left'>{{ucfirst($data->status)}}</td>
            
        </tr>
        @php $i++ @endphp

    @endforeach 
    @php $i  = 1; @endphp

	
	
	 </tbody>   
</table>
<br>
