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
	    <a  id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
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
                <label  class="font-weight-bold" for="customer_type" class="">Shift Code</label>
                  <input readonly  type="text" id="shift_code" name="shift_code" class="form-control" value="{{$last_code}}" autocomplete="off" >
                </div>     <!--position-relative form-group-->
        </div>

		<div class="col-md-4">
                <div class="position-relative form-group">
                <label class="font-weight-bold" for="customer_type" class="">Shift Name</label>
                  <input type="text" id="shift_name" name="shift_name" class="form-control" value="" autocomplete="off" >
                </div>     <!--position-relative form-group-->
        </div>

		<div class="col-md-4">
                <div class="position-relative form-group">
                <label class="font-weight-bold" for="customer_type" class="">Description</label>
                  <input type="text" id="shift_description" name="shift_description" class="form-control" value="" autocomplete="off" >
                </div>     <!--position-relative form-group-->
        </div>

		  <div class="col-md-4">
                <div class="position-relative form-group">
                <label  class="font-weight-bold" for="customer_type" class="">Valid  From</label>
                <input required type="date" id="valid_from" name="valid_from" class="form-control" autocomplete="off"  >
                 </div>     <!--position-relative form-group-->
          </div>
	     
		  <div class="col-md-4">
                <div class="position-relative form-group">
                <label  class="font-weight-bold" for="customer_type" class="">Valid To</label>
                <input required type="date" id="valid_to" name="valid_to" class="form-control" autocomplete="off"  >
                 </div>     <!--position-relative form-group-->
          </div>

		  <div class="col-md-4">
                <div class="position-relative form-group">
                <label  class="font-weight-bold" for="customer_type" class="">Status</label>
                   <select class="form-control" name="status" id="status"> 
                     <option></option>
                     <option value="active">Active</option>
                     <option value="inactive">Inactive</option>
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
 
			@for($i = 1; $i <= 7; $i++)
			<tr id="row_{{ $i }}">
				<td>
					<input type="hidden" class="form-control" id="days_{{ $i }}" name="days[]" value="{{ ucfirst(\Carbon\Carbon::now()->startOfWeek()->addDays($i-1)->format('l')) }}"/>
						{{ ucfirst(\Carbon\Carbon::now()->startOfWeek()->addDays($i-1)->format('l')) }}
					 
				</td>
				<td><input type="time" class="form-control" id="start_times_{{ $i }}" name="start_times[]" value=""/></td>
				<td><input type="time" class="form-control" id="end_times_{{ $i }}" name="end_times[]" value=""/></td>
				<td><input type="checkbox" class="myCheckbox" id="active_{{ $i }}" name="active[]" value="0"/>
				   <input type="hidden" class="myCheckbox1" id="active1_{{ $i }}" name="active1[]" value="0"/>
			    </td>
			</tr>
			@endfor

	   </table>
			 
   	  </div> 
		 
	 </section>       
   	
	  
       <center>
        <div class="col-md-5 ml-5"></div>
		    <button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
		    <a href="{{route('shift_schedule_list')}}" class="mt-3 btn btn-danger ml-2 btn-secondary  btn-lg">Cancel</a>   
		</center>
      </form>
     </div>       <!--card-body-->
    </div>     <!--main-card mb-3 card-->
   </div>     <!--tab-pane tabs-animation fade show active-->
  </div>    <!--tab-content-->.
 </div>     <!--app-main__inner-->
                
@include('theme_layout/footer')
       

<script>

    var jq = $.noConflict();
	 
    jq(document).ready(function(){

		
	 jq("#back").click(function(){
		   window.history.back();
	 })
 
	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('.myCheckbox').change(function() {
				var checkboxValue = $(this).prop('checked') ? 1 : 0;
				 
				if (checkboxValue === 1)
				{
					$(this).val(checkboxValue);
				 
					 var checkboxIndex = $(this).attr('id').split('_')[1]; 
                      $('#active1_' + checkboxIndex).val(checkboxValue);
				} 
				else
				{
					$(this).val(checkboxValue);
					var checkboxIndex = $(this).attr('id').split('_')[1];  
                      $('#active1_' + checkboxIndex).val(checkboxValue);
				}
           	});


		$("#shiftScheduleForm").on("submit", function (e) {
                e.preventDefault();
 
                $.ajax({
                    type: "POST",
                    url: "{{ route('shift_schedule_post') }}",
                    data: $(this).serialize(),
                    success: function (response) {
                       
						if(response.status==true){
							 Swal.fire({
								
								icon: 'success',
								title: ''+response.message,
								showConfirmButton: false,
								timer: 1000
								});
								setTimeout(function(){
									  location.replace("{{ URL('shift_schedule_list/') }}");
							}, 1000); 
								  
							}else{
								Swal.fire({
								icon: 'error',
								title: ''+response.message, 
								showCancelButton: false,
								confirmButtonText: 'Ok'
								}) 
								
							}

					    },
                     
                });
            });

	});
		
</script>	


    

	

