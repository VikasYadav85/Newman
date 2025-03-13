@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner"> 
 <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	 <div>     
			 Holiday Calendar List 
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route('holiday_calendar')}}"> 
	  <i  class="fa fa-plus fa-w-20 text-right">
	  </i> Add  Holiday Calendar </a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div> 

     <div class="main-card mb-3 card">
  
   <div class="card-body">
     @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
		 @elseif(Session::has('alertMessage'))
			<input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
		  @endif 
	     
		  <div class="form-row"> 

			<div class="col-md-4  date position-relative form-group" id="myDatepicker5">
			
			 <label for="select_warehouse" class="font-weight-bold "> Calendar Year</label>
			 <select class="mb-2 form-control" name="HolydayCalendar" id="HolydayCalendar" required > 
			  <option></option>
			   @foreach ($HolydayCalendar as $HolydayCalendars )
			   <option value="{{ $HolydayCalendars->calendar_year}}">{{ $HolydayCalendars->calendar_year }}</option>
			   @endforeach
			  
			 </select>
			</div>       <!--col-md-6  date position-relative form-group-->
		   </div>       <!--form-row-->
	    <div class="form-row">
	     <div class="col-md-12 text-center">
		  <button id="submit" class="btn btn-primary mr-2 mb-2 block-element-btn-example">
                                                    Filter</button> 
		 <div id="filter_loder" style="display:none;width:70px;height:80px;border:0px solid black;position:absolute;top:40%;left:40%;padding:3px;"><img src='https://www.w3schools.com/jquery/demo_wait.gif' width="64" height="64" />
		 </div>  
		 </div>  
	    </div>
 			 
  <br> 
 <div class="overflow-visible overflow-x-auto">

		<table class="table table-bordered data-table">
				<thead>
					<tr>
						<th style="min-width:100px;">Holiday Code</th>
						<th style="min-width:100px;">Holiday Name</th>
						<th style="min-width:130px;">Holiday Day</th>
						<th style="min-width:130px;">Status</th>
			            <th style="min-width:30px;">Action</th>
					</tr>
				 </thead>
				 <tbody id="dynamic_data">

				</tbody>
           </table>
       </div>
		<br>
	</div>       <!--card-body-->
	
   </div>        <!--main-card mb-3 card-->
  
  </div>       <!--app-main__inner-->
  
@include('theme_layout/footer')	
</div>    <!--app-main__outer-->
  <!-- <style>
	    
		.data-table

{
  width: 100% !important;
}
@media only screen and (max-width:480px) {

  .overflow-x-auto
  {
	overflow: scroll;
  }
 .data-table

{
  width: 100% !important;
}
}
	 .align_right{
		text-align: right  !important; 
	 }
	 .align_left{
		text-align: left  !important; 
	 }
	 
	 </style>
   

   <script type="text/javascript">
  $(function () {

	$.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    })


	const table = $('.data-table').DataTable({
		processing: true,
        serverSide: true,
        ajax:{
            url:"{{ URL('holiday_calendar_list_ajax/') }}",
            type: 'GET',   

            data: function (d){
				     d.HolydayCalendar = jq('#HolydayCalendar').val()
				    
                  } 
        },
		order: [[ 0 , "desc" ]],
	 columns: [
            {data: 'calendar_code', name: 'calendar_code', "class" : "align_left"},
            {data: 'calendar_year', name: 'calendar_year', "class" : "align_left"},
            {data: 'status', name: 'status', "class" : "align_left"},
			    {
                data: 'action',
                name: 'action',
                orderable: true,
                searchable: true
            },
		 ]
    });

	
	$("#submit").on('click', function () {
	 table.draw(); 
    });
 
    
  });
 
</script> -->
 
    <style>
	 .addbtn{
		 margin-right: 14% !important; 
	 }
	 </style>
   <script>

   var jq = $.noConflict();
   jq(document).ready(function(){

	$("#submit").on('click', function () {
		var holyday_year=$('#HolydayCalendar').val();
		 if(holyday_year)
		  {
 
			jq.ajax({
				url:"{{URL('get_holiday_details')}}"+"/"+holyday_year,
				type:'GET',
				success:function(response)
				{
					jq('#dynamic_data').html(response);
					
				}
			});
		 }
		else
		 {
			      Swal.fire({
					
					icon: 'error',
					title: 'Select Calendar Year First',
					showCancelButton: false,
					confirmButtonText: 'Ok'
				
					})
		 }
    });

    @if(Session::has('successMessage'))
			var toster=jq('#toster_id').val();
			if(toster!=''){
				Swal.fire({
				
				icon: 'success',
				title: ''+toster,
				showConfirmButton: false,
				confirmButtonText: 'Ok',
				timer: 200000
				})
			}
			
			{{ Session::forget('successMessage') }}
			@elseif(Session::has('alertMessage'))
			var toster=jq('#toster_id').val();
			if(toster != ''){
				Swal.fire({
					
				icon: 'error',
				title: ''+toster,
				showCancelButton: false,
				confirmButtonText: 'Ok'
			
				})
			}
			{{ Session::forget('alertMessage') }}

		@endif
   });
   jq(document).ready(function(){

	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#Carry_Forward').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#HolydayCalendar').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 
	});
</script> 	
   