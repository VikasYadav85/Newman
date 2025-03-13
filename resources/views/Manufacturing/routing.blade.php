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
	    <select class="form-control" name="workcenter" id="workcenter_id" disabled>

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

	 @if(request()->route('id'))
	 <div class="container1">
         <table class="table table-bordered" id="myTable1" style="width:100%;">
           <thead>
              <tr>
			    <th style="width: 1%;">Sequence Id</th>
			    <th style="width: 24%;">Operation</th>
				<th>Work Center</th>
				<th>Description</th>
				<th>Overhead Cost</th>
			 </tr>
           </thead>

		   <tbody>
			
			  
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

			  ?>
			<tr>
			<td> 
				<input value="{{$details_data->sequence_id}}" id="sequence_id_{{$key}}" type="text" name="sequence_id[]" class="form-control sequence_id" autocomplete="off"> 
			 </td>
			  <td>
				 <select class="form-control operation" name="operation[]" id="operation_{{$key}}" >
				 @foreach($work_operation as $work_operation_data)
                    <option {{$details_data->operation_id == $work_operation_data->id ? 'selected' : '' }} value="{{$work_operation_data->id}}">{{$work_operation_data->operation}}</option>	
                 @endforeach
                 </select>
		      </td>
			  <td>
				 <input value="{{$work_header->work_center_name}}" id="workstation_{{$key}}" type="text" name="workstation[]" class="form-control workstation" autocomplete="off">
			     <input value="{{$work_header->id}}" id="workstation_id_{{$key}}" type="hidden" name="workstation_id[]" class="form-control workstation_id" autocomplete="off">
			   </td>
			  <td>
				 <input value="{{$details_data->description}}" id="description_{{$key}}" type="text" name="description[]" class="form-control description" autocomplete="off">
			   </td>
			   
						  		 

			  <td>				  
				 <select id="overhead_cost_{{$key}}" name="overhead_cost[{{$key}}][]" class="form-control overhead_cost" multiple>
			  </select>
			  </td>
			  <td> <button type="button" class="btn btn-danger font-weight-bold delete-row">
			  <i class="fa fa-trash" aria-hidden="true" ></i>
			 </button> </td>
             </tr>
			 
			@php
              $j=$key;
			@endphp
			<input id="inc1" name="inc1" type="hidden" value="{{$j}}">  
			
		@endforeach
		    
		<input id="inc"  type="hidden" value="{{$j}}">  
           </tbody>
         </table>
		 <td>
			 <button type="button" class="btn btn-primary font-weight-bold text-white addRow1 disabled">
			  <i class="fa fa-plus  text-white " aria-hidden="true"></i> 
				ADD
			 </button>
			</td>
    </div>
	 @else
	 <div class="container">
         <table class="table table-bordered" id="myTable" style="width:100%;">
           <thead>
              <tr>
			    <th style="width: 10%;">Sequence Id</th>
				<th style="width: 24%;">Operation</th>
				<th>Work Center</th>
				<th>Description</th> 
				<th>Overhead Cost</th>
              </tr>
           </thead>
		   <tbody>
			 <tr>
			  <td> 
				<input value="" id="sequence_id_0" type="text" name="sequence_id[]" class="form-control sequence_id" autocomplete="off"> 
			 </td>
			  <td>
				<select class="form-control operation" name="operation[]" id="operation_0" >
                </select>
			  </td>			   
			  <td> <input value="" id="workstation_0" type="text" name="workstation[]" class="form-control workstation" autocomplete="off">
			  <input value="" id="workstation_id_0" type="hidden" name="workstation_id[]" class="form-control workstation_id" autocomplete="off">
			</td>
			  <td> <input value="" id="description_0" type="text" name="description[]" class="form-control description" autocomplete="off"> </td>
			  <td> <select id="overhead_cost_0" name="overhead_cost[0][]" class="form-control overhead_cost" multiple>
			  </select>
			 </td>			 
			  <td> <button type="button" class="btn btn-danger font-weight-bold delete-row">
			  <i class="fa fa-trash" aria-hidden="true" ></i>
			 </button> </td>
             </tr>
           </tbody>
         </table>
		 <td>
			 <button type="button" class="btn btn-primary font-weight-bold text-white addRow disabled">
			  <i class="fa fa-plus  text-white " aria-hidden="true"></i> 
				ADD
			 </button>
			</td>
    </div>
	@endif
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
 
			$('#workcenter_id').on('change',function(){ 
		  var workcenter_id=$('#workcenter_id').val();
		  get_workcenter_id(workcenter_id);
		  get_workcenter_data(workcenter_id);
	  });
    
	  $('#operation_0').on('change',function(){
        
		var operation=$('#operation_0').val();
		get_workcenter_description(operation);
		get_workcenter_overhead_cost(operation);
	});

	  function get_workcenter_id(workcenter_id)
		 {
				jq.ajax({
					url:"{{URL('get_workcenter_id/')}}"+"/"+workcenter_id,
					type:"GET",
					success:function(response)
					{
					 
						jq('#operation_0').html(response);
						$('#operation_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						$('#operation_0')[0].sumo.reload();
					}
				})
		  }
		  
		  function get_workcenter_data(workcenter_id)
		   {
				jq.ajax({
					url:"{{URL('get_workcenter_data/')}}"+"/"+workcenter_id,
					type:"GET",
					dataType: 'json',
					success:function(response)
					 {
						jq('#workstation_0').val(response.work_center_name);
						jq('#workstation_id_0').val(response.id);
					 }
				})
		   }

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

		   function get_workcenter_overhead_cost(operation)
		   {
				jq.ajax({
					url:"{{URL('get_workcenter_overhead_cost/')}}"+"/"+operation,
					type:"GET", 
					success:function(response)
					{					 
						jq('#overhead_cost_0').html(response);
						$('#overhead_cost_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						$('#overhead_cost_0')[0].sumo.reload();
					}
				})
		   } 

		   const tableBody = $('#myTable tbody');
		   let i = 0;

		   $('.addRow').click(function () {

			       i++;
		          addRow(i);
		   });

		   function addRow(i){
			const newRow = $('<tr>');
			newRow.html(`
			    <td> 
				  <input value="" id="sequence_id_${i}" type="text" name="sequence_id[]" class="form-control sequence_id" autocomplete="off"> 
			    </td>
			    <td>
				  <select class="form-control operation" name="operation[]" id="operation_${i}" >
                  </select> 
				</td>
			    <td>
				 <input value="" id="workstation_${i}" type="text" name="workstation[]" class="form-control workstation" autocomplete="off">
				 <input value="" id="workstation_id_${i}" type="hidden" name="workstation_id[]" class="form-control workstation_id" autocomplete="off">
				
				</td>
			    <td> <input value="" id="description_${i}" type="text" name="description[]" class="form-control description" autocomplete="off"> </td>
			    <td> 
				<select class="form-control overhead_cost sumo_select" name="overhead_cost[${i}][]" id="overhead_cost_${i}" multiple>
                  </select> 
			    </td>
				  
			    <td> <button type="button" class="btn btn-danger font-weight-bold delete-row">
			    <i class="fa fa-trash" aria-hidden="true" ></i>
			    </button> </td>
			`);

			         

			 tableBody.append(newRow);
			
			 var workcenter_id=$('#workcenter_id').val();
 
		     get_workcenter_add(workcenter_id,i);
		     get_workcenter_data1(workcenter_id,i);
           
			    $('#operation_'+i+'').change(function(){
				 
					var operation=$('#operation_'+i+'').val();
					 
					get_workcenter_description1(operation,i);
					get_workcenter_overhead_cost_add(operation,i);

				});

				$('.delete-row').on('click', function () {
					$(this).closest('tr').remove();
				});

				$('#overhead_cost_'+i).SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						$('#overhead_cost_'+i)[0].sumo.reload();	
			     
		 }
		 

			tableBody.on('click', '.delete-row', function () {
				$(this).closest('tr').remove();
			});

			function get_workcenter_add(workcenter_id,i)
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

			function get_workcenter_data1(workcenter_id,i)
		    {
				jq.ajax({
					url:"{{URL('get_workcenter_data/')}}"+"/"+workcenter_id,
					type:"GET",
					dataType: 'json',
					success:function(response)
					 {
						jq('#workstation_'+i).val(response.work_center_name);
						jq('#workstation_id_'+i).val(response.id);
                         
					 }
				})
		    }

			function get_workcenter_description1(operation,i)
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

			 function get_workcenter_overhead_cost_add(operation,i)
		   {
				jq.ajax({
					url:"{{URL('get_workcenter_overhead_cost/')}}"+"/"+operation,
					type:"GET", 
					success:function(response)
					{
					 
						jq('#overhead_cost_'+i).html(response);
						$('#overhead_cost_'+i).SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						$('#overhead_cost_'+i)[0].sumo.reload();
					}
				})
		   } 
    
		
		});
	</script>
 