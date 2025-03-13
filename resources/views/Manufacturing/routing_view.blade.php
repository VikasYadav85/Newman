@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
		 
			Routing View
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
	   <label for=" " class="ml-2 font-weight-bold">Routing Code </label>
	     <input maxlength="120" name="routing_code" id="routing_code" type="text" class="form-control" value="{{request()->route('id')? $result->routing_code : ''}}" autocomplete="off" required readonly>
		 
	    </div>
	 </div> 
	  
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2">Routing Name </label> 
	   <input maxlength="120" name="routing_name" id="routing_name" type="text" class="form-control" value="{{request()->route('id')?$result->routing_name:''}}" autocomplete="off" required readonly>
	  </div> 
     </div>

	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2">Work Center </label> 
	    <input maxlength="120" name="workcenter" id="workcenter_id" type="text" class="form-control" value="{{request()->route('id')?$work_center->work_center_code:''}}-{{request()->route('id')?$work_center->work_center_name:''}}" autocomplete="off" required readonly>
	  </div> 
     </div>

	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2">Status </label> 
	     
	   <input maxlength="120" name="workcenter" id="workcenter_id" type="text" class="form-control" value="{{request()->route('id')?$result->status:''}}" autocomplete="off" required readonly>
	  </div> 
     </div>

	</div><!--form-row--> 
 
	 <div class="container1">
         <table class="table table-bordered" id="myTable1" style="width:100%;">
           <thead>
              <tr>
			    <th style="width: 12%;">Sequence Id</th>
			    <th style="width: 12%;">Operation</th>
				<th>Work Center</th>
				<th>Description</th>
				<th>Overhead Cost</th>
				<!-- <th>Operation Cost/Hr</th> -->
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

			  ?>
			<tr>
			<td> 
				<input value="{{request()->route('id')?$details_data->sequence_id:''}}" id="sequence_id_{{$key}}" type="text" name="sequence_id[]" class="form-control sequence_id" autocomplete="off" readonly> 
			 </td>
			  <td>
			  
			  <select class="form-control operation" name="operation[]" id="operation_{{$key}}" disabled>
				 @foreach($work_operation as $work_operation_data)
                    <option {{$details_data->operation_id == $work_operation_data->id ? 'selected' : '' }} value="{{$work_operation_data->id}}">{{$work_operation_data->operation}}</option>	
                 @endforeach
                 </select>
		      </td>
			  <td>
				 <input value="{{request()->route('id')?$work_header->work_center_name:''}}" id="workstation_{{$key}}" type="text" name="workstation[]" class="form-control workstation" autocomplete="off" readonly>
			     <input value="{{request()->route('id')?$work_header->id:''}}" id="workstation_id_{{$key}}" type="hidden" name="workstation_id[]" class="form-control workstation_id" autocomplete="off" readonly>
			   </td>
			  <td>
				 <input value="{{request()->route('id')?$details_data->description:''}}" id="description_{{$key}}" type="text" name="description[]" class="form-control description" autocomplete="off" readonly>
			  </td>
			  <td>
    <table>
        <?php
        $gt = $details_data->overhead_cost ? explode(',', $details_data->overhead_cost) : [];
        // dd($gt);

        $gtpr_id = DB::table('tbl_work_center_item_description_details')
            ->whereIn('id', $gt)
            ->get();
        ?>
        @foreach($gtpr_id as $gtpr_ids)
		<tr style="left: 22% !important;">
    <p  style="text-align: left !important;" class="form-control left-aligned-text">{{$gtpr_ids->item_description}}</td>
</p>
        @endforeach
    </table>
</td>

			  <!-- <td>
				 <input value="{{request()->route('id')?$details_data->operation_cost:''}}" id="operation_cost_{{$key}}" type="text" name="operation_cost[]" class="form-control operation_cost" autocomplete="off" readonly>
			  </td>  -->
             </tr>
		 @endforeach
		    
           </tbody>
         </table>
		 
    </div>
	 
  </div>
 </div>
</div> <!--mb-3 card-->
		 
	     
	  </form> 
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
 <style>
    .left-aligned-text {
        text-align: left;
        margin-left: 10px; /* Adjust the margin as needed */
		
    }
</style>