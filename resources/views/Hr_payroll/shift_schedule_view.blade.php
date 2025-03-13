@include('theme_layout/header')
@include('theme_layout/nav')
<style>
	#qty
	{
		 text-align: center;
		 width:8% !important;
	}
	</style>
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	
     <div>  
	 {{ request()->route('id') ? 'Edit ' : 'Add '}} Shift Schedule 
	   
     </div>
    </div> <!-- end page title heading -->
    @php 
	$role=login_role_info();
	@endphp
    <div class="page-title-actions">
     <div class="d-inline-block dropdown">
	    <a  href="{{route('shift_schedule_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		 
	 </div>
    </div> <!-- end page title action -->  
   </div> <!-- end page title wrapper -->
  </div>  <!-- end page app title -->            
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	  <h5 class="card-title"></h5>
	  <form method="post" id="shiftScheduleForm">
		 {{ csrf_field() }}
      <div class="form-group row">
 
	   

		<div class="col-md-4">
                <div class="position-relative form-group">
                <label class="font-weight-bold" for="customer_type" class="">Shift Name</label>
                  <input type="text" id="shift_name" name="shift_name" class="form-control" value="{{$shift->shift_name}}" autocomplete="off" readonly>
                </div>     <!--position-relative form-group-->
        </div>

		<div class="col-md-4">
                <div class="position-relative form-group">
                <label class="font-weight-bold" for="customer_type" class="">Description</label>
                  <input type="text" id="shift_description" name="shift_description" class="form-control" value="{{$shift->description}}" autocomplete="off" readonly>
                </div>     <!--position-relative form-group-->
        </div>

		  <div class="col-md-4">
                <div class="position-relative form-group">
                <label  class="font-weight-bold" for="customer_type" class="">Valid  From</label>
                <input required type="date" id="valid_from" name="valid_from" class="form-control" autocomplete="off" value="{{$shift->valid_from}}" readonly>
                 </div>     <!--position-relative form-group-->
          </div>
	     
		  <div class="col-md-4">
                <div class="position-relative form-group">
                <label  class="font-weight-bold" for="customer_type" class="">Valid To</label>
                <input required type="date" id="valid_to" name="valid_to" class="form-control" autocomplete="off" value="{{$shift->valid_to}}" readonly>
                 </div>     <!--position-relative form-group-->
          </div>

		  <div class="col-md-4">
                <div class="position-relative form-group">
                <label  class="font-weight-bold" for="customer_type" class="">Status</label>
				<select class="form-control" name="status" id="status" disabled> 
					<option></option>
					<option value="active" @if($shift->status == 'active') selected @endif>Active</option>
					<option value="inactive" @if($shift->status == 'inactive') selected @endif>Inactive</option>
				</select>

                </div>     <!--position-relative form-group-->
        </div>

	 </div>        <!--form-group row-->
	   
    <!--  add row --> 
     <section>    
     <!--for distributor-->  
	
	<div class="panel panel-footer" style="width: 100%;">
	 <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">	
       <table class="table table-bordered" id="myTable" style="width:100%; overflow-x: auto; ">
        <thead>
         <tr> 
		   <th>Days</th>
		   <th>Start Time</th>
		   <th>End Time</th>
		   <th>Active</th>
		</tr>
	   </thead>
 
			 @foreach($shift_details as $key => $shift_details_data)
			<tr id="row_{{ $key }}">
				<td> <input type="text" class="form-control" id="days_{{ $key }}" name="days[]" value="{{$shift_details_data->days}}" readonly/> </td>
				<td><input type="time" class="form-control" id="start_times_{{ $key }}" name="start_times[]" value="{{$shift_details_data->start_times}}" readonly/></td>
				<td><input type="time" class="form-control" id="end_times_{{ $key }}" name="end_times[]" value="{{$shift_details_data->end_times}}" readonly/></td>
				<td><input disabled type="checkbox" class="myCheckbox" id="active_{{ $key }}" name="active[]" value="{{$shift_details_data->active}}" @if($shift_details_data->active) checked @endif />

				   <input type="hidden" class="myCheckbox1" id="active1_{{ $key }}" name="active1[]" value="{{$shift_details_data->active}}"/>
			    </td>
			</tr>
		   @endforeach

	   </table>
			 
   	  </div> 
		 
	 </section>       
   	 
      </form>
     </div>       <!--card-body-->
    </div>     <!--main-card mb-3 card-->
   </div>     <!--tab-pane tabs-animation fade show active-->
  </div>    <!--tab-content-->.
 </div>     <!--app-main__inner-->
                
@include('theme_layout/footer')
  	


    

	

