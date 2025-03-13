@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">

 <div class="app-page-title">
        <div class="page-title-wrapper">
        <div class="page-title-heading"> 
        <div>  
        Issue Reservation List
        </div> 
        </div>
        <div class="page-title-actions"> 
        <div class="d-inline-block dropdown">
        <a href="{{route('issue_reservation')}}" class="mt-3 btn btn-primary btn-lg">Add Reservation List</a> 
        </div>
        </div>  
        </div>
  </div> 
 			
  <div class="main-card mb-3 card">
   <div class="card-body">
     @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
       @elseif(Session::has('alertMessage'))
			<input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
		@endif
	  
	    <div style="height:calc(100% - 20px);padding: 10px;">
        <div id="container" style="height: 100%;">

        </div>
        </div>
        <div class="overflow-visible overflow-x-auto">

        <table class="table table-bordered data-table" style="width: 100%;">
				<thead>
					<tr>
						<th>Issue No</th>
						<th>Issue Date</th>
						<th>Reservation No</th>
						<th>Reservation Date</th>
						<th>Reserve For</th>
						<th>Issued By</th>
						<th>Action</th>
						
					</tr>
				 </thead>
				 <tbody>
				</tbody>
        </table>
</div>

	</div>       <!--card-body-->
	
   </div>        <!--main-card mb-3 card-->
  
  </div>       <!--app-main__inner-->
  
@include('theme_layout/footer')	
</div>    <!--app-main__outer--> 
    <style>
      	    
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
 
	 .addbtn{
		 margin-right: 14% !important; 
	 }
   .align_left{
  text-align: left !important; 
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
              url:"{{ URL('issue_reservation_list_ajax') }}",
              type: 'GET',

          },
          order: [[ 0 , "desc" ]],
    columns: [
              {data: 'issue_no', name: 'issue_no', "class" : "align_left"},
              {data: 'issue_date', name: 'issue_date', "class" : "align_left"},
              {data: 'reservation_no', name: 'reservation_no', "class" : "align_left"},
              {data: 'reservation_date', name: 'reservation_date', "class" : "align_left"},
              {data: 'reserve_for', name: 'reserve_for', "class" : "align_left"},
              {data: 'issued_by', name: 'issued_by', "class" : "align_left"},
              {data: 'action', name: 'action'},
      ]
      });
    $("#submit").on('click', function () {
    table.draw();
    });

    });

</script>
 
<script>

   var jq = $.noConflict();
   jq(document).ready(function(){
	   
 <!--get_material_price-->
	
	  @if(Session::has('successMessage'))
	   var toster=jq('#toster_id').val();
       if(toster!=''){
			Swal.fire({
				   
				  icon: 'success',
				  title: ''+toster,
				  showConfirmButton: false,
				  timer: 2000
				})
	      }
		  
		  {{ Session::forget('successMessage') }}
		  
	   @elseif(Session::has('alertMessage'))
			var toster=jq('#toster_id').val();
			if(toster != ''){
			Swal.fire({
			 
			icon: 'warning',
			title: ''+toster,
			showConfirmButton: false,
			timer: 4000
			})
			}
			{{ Session::forget('alertMessage') }}

		@endif
});


</script> 	
    			