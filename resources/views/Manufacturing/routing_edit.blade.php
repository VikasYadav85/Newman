@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Routing
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('routing_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">  
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{route('routing_save')}}" method="post" enctype="multipart/form-data">
			{{ csrf_field() }}
     <div class="mb-3 card">
		  <div class="card-header card-header-tab-animation">
        
	</div>
	<div class="card-body">
	  <div class="tab-content">
	    <div class="form-row">
	     
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for=" " class="ml-2 font-weight-bold">Routing Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	     <input maxlength="120" name="routing_code" id="routing_code" type="text" class="form-control" value="{{request()->route('id')? $result->routing_code:$last_code}}" autocomplete="off" required readonly>
		 <input maxlength="120" name="updated_id" id="updated_id" type="hidden" class="form-control" value="{{request()->route('id')? $result->id:''}}" autocomplete="off" required>
	    </div>
	 </div> 
	  
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2">Routing Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	   @if(request()->route('id')) 
	   <input maxlength="120" name="routing_name" id="routing_name" type="text" class="form-control" value="{{request()->route('id')? $result->routing_name:''}}" autocomplete="off" required>
	   @else
	   <input maxlength="120" name="routing_name" id="routing_name" type="text" class="form-control" value="{{request()->route('id')? $result->routing_name:''}}" autocomplete="off" required>
	   @endif
	  </div> 
     </div>

	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2">Work Center<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
		@if(request()->route('id'))
	    <select class="form-control" name="workcenter" id="" disabled>

		@foreach($work_center as $work_center_data)
            <option {{$result->working_center_id == $work_center_data->id ? 'selected' : '' }} value="{{$work_center_data->id}}">{{$work_center_data->work_center_code}}-{{$work_center_data->work_center_name}}</option>
         @endforeach
		 </select>
		 <input maxlength="120" name="workcenter" id="workcenter_id" type="hidden" class="form-control" value="{{request()->route('id')? $result->working_center_id:''}}" autocomplete="off" required>
		@else
	    <select class="form-control" name="workcenter" id="workcenter_id">

         <option value=""></option>
		 @foreach($work_center as $work_center_data)
            <option value="{{$work_center_data->id}}">{{$work_center_data->work_center_code}}-{{$work_center_data->work_center_name}}</option>
         @endforeach
		 </select>

		 @endif
	  </div> 
     </div>

	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
		@if(request()->route('id'))
	    <select class="form-control" name="status" id="status" disabled>

		  <option value=""></option>
		  <option @if ($result->status === 'Active') selected @endif value="Active">Active</option>
          <option @if ($result->status === 'Inactive') selected @endif value="Inactive">Inactive</option>
		  </select>
		  <input maxlength="120" name="status" id="status" type="hidden" class="form-control" value="{{request()->route('id')? $result->status:''}}" autocomplete="off" required>
		@else
	     <select class="form-control" name="status" id="status">

		  <option value=""></option>
          <option value="Active">Active</option>
          <option value="Inactive">Inactive</option>
		  </select>

		@endif

	  </div> 
     </div>

	</div><!--form-row--> 

	 
	 <div class="container1">
         <table class="table table-bordered" id="myTable1" style="width:100%;">
           <thead>
              <tr>
			    <th style="width: 1%;">Sequence Id</th>
			    <th style="width: 24%;">Operation</th>
				<th>Work Center</th>
				<th>Description</th>
				<th>Overhead Cost</th>
				<th>Action</th>
			 </tr>
           </thead>

		   <tbody  id="dynmic_row">
			
			  
		   @foreach($details as $key => $details_data)
			  <?php
			   $work_operation=DB::table('tbl_work_center_opration_details')
			    ->leftjoin('tbl_work_center_header','tbl_work_center_opration_details.header_id','=','tbl_work_center_header.id')
				->select('tbl_work_center_opration_details.*')
				->where('tbl_work_center_header.id',$result->working_center_id)
				->get();
               
			   $work_header=DB::table('tbl_work_center_header')
				->select('tbl_work_center_header.*')
				->where('tbl_work_center_header.id',$result->working_center_id)
				->first();

				  $overhead_cost_edit= explode(",",$details_data->overhead_cost); 
				//   dd($overhead_cost_edit);
				  $overhead_costs=DB::table('tbl_work_center_item_description_details')
				  ->select('tbl_work_center_item_description_details.*')
				  ->whereIn('tbl_work_center_item_description_details.id',$overhead_cost_edit)
				  ->get();
// dd($overhead_costs);
			  ?>
			<tr>
			<td> 
				<input value="{{$details_data->sequence_id}}" id="sequence_id_{{$key}}" type="text" name="sequence_id[]" class="form-control sequence_id" autocomplete="off" required > 
			 </td>
			 <td>
    <select class="form-control operation" name="operation[]" id="operation_{{$key}}" required>
        @foreach($work_operation as $work_operation_data)
            <option {{ $details_data->operation_id == $work_operation_data->id ? 'selected' : '' }} value="{{ $work_operation_data->id }}">
                {{ $work_operation_data->operation }}
            </option>
        @endforeach
    </select>
</td>

			  <td>
				 <input value="{{$work_header->work_center_name}}" id="workstation_{{$key}}" type="text" name="workstation[]" class="form-control workstation" autocomplete="off">
			     <input value="{{$work_header->id}}" id="workstation_id_{{$key}}" type="hidden" name="workstation_id[]" class="form-control workstation_id" autocomplete="off" required>
			   </td>
			  <td>
				 <input value="{{$details_data->description}}" id="description_{{$key}}" type="text" name="description[]"  class="form-control description" autocomplete="off" required>
			   </td>
			     
			   <td>
    <select id="overhead_cost_{{ $key }}" name="overhead_cost[{{ $key }}][]" class="form-control overhead_cost" multiple required> 
        @foreach($overhead_costs as $overhead_cost)
            <option {{ in_array($overhead_cost->id, explode(',', $details_data->overhead_cost)) ? 'selected' : '' }} value="{{ $overhead_cost->id }}">
                {{ $overhead_cost->item_description }}
            </option>
        @endforeach
    </select>
</td>

			  <td> <button type="button" class="btn btn-danger font-weight-bold delete-row" onclick="deleteRow(this,{{$key}})">
			  <i class="fa fa-trash" aria-hidden="true" ></i>
			 </button> </td>
             </tr>
			 
			@php
              $j=$key;
			@endphp
			 
		@endforeach
				 <input value="{{$j}}" id="inc1" type="hidden" name="" class="form-control" autocomplete="off">				    
		   
           </tbody>
         </table>
		 <td>
			 <button type="button" class="btn btn-primary font-weight-bold text-white addRow ">
			  <i class="fa fa-plus  text-white " aria-hidden="true"></i> 
				ADD
			 </button>
			</td>
    </div>
	 
	 
  </div>
 </div>
</div> <!--mb-3 card-->
		 
	      <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit1" >Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit1">Save</button> 
			@endif
			<a href="{{route('routing_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div>      <!--row-->
	  </form> 
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
  
 <script>
   var jq = $.noConflict();
   
		function checkForm(form)
			{ 
				form.btnsubmit.disabled = true;
				return true;
			}
 
			$(".submit1").click(function(){
	         });
			 
   jq(document).ready(function(){
     $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#workcenter_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('.operation').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('.overhead_cost').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 

	 
 
	 
  
//    var inc=$('#inc1').val();

// $('#operation_0').on('change',function(){
 
//  var operation=$('#operation_0').val();
//  alert("yty");
//  get_workcenter_description(operation);
//  get_workcenter_overhead_cost11(operation);
 
// });

// function get_workcenter_description(operation)
// 	{
// 		 jq.ajax({
// 			 url:"{{URL('get_workcenter_description/')}}"+"/"+operation,
// 			 type:"GET",
// 			 dataType: 'json',
// 			 success:function(response)
// 			  {
// 				  jq('#description_0').val(response.operation_description);
// 			  }
// 		 })
// 	}

// 	function get_workcenter_overhead_cost11(operation)
// 	{
// 		 jq.ajax({
// 			 url:"{{URL('get_workcenter_overhead_cost11/')}}"+"/"+operation,
// 			 type:"GET", 
// 			 success:function(response)
// 			 {					 
// 				 jq('#overhead_cost_0').html(response);
// 				 $('#overhead_cost_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
// 				 $('#overhead_cost_0')[0].sumo.reload();
// 			 }
// 		 })
// 	} 
   });


   <!--add row	-->	
    var inc1='';
    inc1 =  jq('#inc1').val();
	var i=inc1;
    jq('.addRow').on('click',function(){
		i++;
        addRow(i);
    });
	
<!--getting material of first row-->	

$('#operation_0').on('change',function(){
 
 var operation= jq('#operation_0').val();
//  alert("yty");
 get_workcenter_description(operation);
  get_workcenter_overhead_cost11(operation);
 
});
	 
<!--getting material of first row-->
		 
	
function get_workcenter_description(operation)
	{
		 jq.ajax({
			 url:"{{URL('get_workcenter_description/')}}"+"/"+operation,
			 type:"GET",
			 dataType: 'json',
			 success:function(response)
			  {
				  jq('#description_0').val(response.operation_description);
			  }
		 })
	}

	function get_workcenter_overhead_cost11(operation)
	{
		 jq.ajax({
			 url:"{{URL('get_workcenter_overhead_cost11/')}}"+"/"+operation,
			 type:"GET", 
			 success:function(response)
			 {					 
				 jq('#overhead_cost_0').html(response);
				 $('#overhead_cost_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				 $('#overhead_cost_0')[0].sumo.reload();
			 }
		 })
	} 
	
    function addRow(value)
     {
        var tr='<tr id="row_'+value+'">'+
       '<td> <input value="" id="sequence_id_'+value+'" type="text" name="sequence_id[]" class="form-control sequence_id" autocomplete="off" required></td>'+

		'<td> <select class="form-control operation" name="operation[]" id="operation_'+value+'" required></td>'+

		'<td> <input value="" id="workstation_'+value+'" type="text" name="workstation[]" class="form-control workstation" autocomplete="off" required> <input value="" id="workstation_id_'+value+'" type="hidden" name="workstation_id[]" class="form-control workstation_id" autocomplete="off"></td>'+

		'<td> <input value="" id="description_'+value+'" type="text" name="description[]" class="form-control description" autocomplete="off" required> </td>'+
		 '<td> <select class="form-control overhead_cost sumo_select" name="overhead_cost['+value+'][]" id="overhead_cost_'+value+'" multiple required>< </td>'+
		 

		  
		 '<td> <button type="button" class="btn btn-danger font-weight-bold delete-row"  onclick="deleteRow(this,'+value+')"> <i class="fa fa-trash" aria-hidden="true" ></i> </button> </td>'+
		
        
        '</tr>';
        jq('#dynmic_row').append(tr);
		
		var workcenter_id=$('#workcenter_id').val();
		//   alert(workcenter_id);
		  get_workcenter_add(workcenter_id,value);
		  get_workcenter_data1(workcenter_id,value);
		 // get_workcenter_overhead_cost112(workcenter_id,value);
		  
		  $('#operation_'+value+'').change(function(){
		  
		  var operation=$('#operation_'+value+'').val();
		//   alert("operation");
		  get_workcenter_description1(operation,value)
		  get_workcenter_overhead_cost112(operation,value);

	  });

	  $('#overhead_cost_'+value).SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						$('#overhead_cost_'+value)[0].sumo.reload(); 
		
    };	
<!--end add row	-->
 
	 function get_workcenter_add(workcenter_id,value)
	  {
		 jq.ajax({
			 url:"{{URL('get_workcenter_id/')}}"+"/"+workcenter_id,
			 type:"GET",
			 success:function(response)
			 { 
				 
				 jq('#operation_'+i).html(response);
				 $('#operation_'+i).SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				 $('#operation_'+i)[0].sumo.reload();
			 }
		 })
	 }

	 function get_workcenter_data1(workcenter_id,value)
	  {
		 jq.ajax({
			 url:"{{URL('get_workcenter_data/')}}"+"/"+workcenter_id,
			 type:"GET",
			 dataType: 'json',
			 success:function(response)
			  {
				 jq('#workstation_'+i).val(response.work_center_name);
				 jq('#workstation_id_'+i).val(response.id);
				 // jq('#operation_time_'+i).val(response.operation_hour);
				  
			  }
		 })
	  }

	  function get_workcenter_description1(operation,value)
	  {
		 jq.ajax({
			 url:"{{URL('get_workcenter_description/')}}"+"/"+operation,
			 type:"GET",
			 dataType: 'json',
			 success:function(response)
			  {
				  jq('#description_'+i).val(response.operation_description);
			  }
		 })
	  }
	 
				
		  
	  function get_workcenter_overhead_cost112(operation,value)
	{
		jq.ajax({
					url:"{{URL('get_workcenter_overhead_cost/')}}"+"/"+operation,
					type:"GET", 
					success:function(response)
					{					 
						jq('#overhead_cost_'+value).html(response);
						$('#overhead_cost_'+value).SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						$('#overhead_cost_'+value)[0].sumo.reload();
					}
				})
	} 
  
	function deleteRow(r,value) {
	$('#submit').prop('disabled', true);	
	$('.loadering').show();
	 
        if(value==0)
		 {
			Swal.fire({
			icon: 'error',
			title: 'You Can Not Remove First Row!',
		    })
		    $('.loadering').hide();
		    $('#submit').prop('disabled', false);	

         }
		else
		 {
	 		var i = r.parentNode.parentNode.rowIndex;
            document.getElementById("myTable1").deleteRow(i);
			// reset_value1(r);
           // calculate();
         }


   }
	</script>
 