@include('theme_layout/header')
@include('theme_layout/nav')
 <div class="app-main__outer">
  <div class="app-main__inner">


  <div class="app-page-title">
        <div class="page-title-wrapper">
        <div class="page-title-heading"> 
        <div>  
        Shift Schedule List
        </div> 
        </div>
        <div class="page-title-actions"> 
        <div class="d-inline-block dropdown">
        <a href="{{route('shift_schedule')}}" class="mt-3 btn btn-primary btn-lg">Add Shift Schedule</a> 
        </div>
        </div>  
        </div>
  </div> 

     @if(Session::has('successMessage')) 
		  <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">	
		  @else	  
		  <input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">		  
		 @endif
    @php 
	         $role=login_role_info();
		 @endphp
   <div class="main-card mb-3 card">
    <div class="card-body">
  <!-- date filte-->
		
   <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div>
        <div class="overflow-visible overflow-x-auto">
        <table class="table table-bordered data-table" style="width: 100%;">
				<thead>
					<tr>
						<!-- <th>Shift Code</th> -->
						<th>Shift Name</th>
						<th>Valid From</th>
						<th>Valid To</th>
						<th>Status</th>
						<th>Action</th> 
					</tr>
				 </thead>
				 <tbody>
				</tbody>
        </table>
</div>
</div>
</div>
   </div>     <!--card-body-->
  </div>      <!--main-card mb-3 card-->
 </div>       <!--app-main__inner-->
 
 @include('theme_layout/footer')
</div><!--app-main__outer-->

</div>
      
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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
          order: [[ 0 , "desc" ]],
          ajax:{
              url:"{{ URL('shift_schedule_list_ajax') }}",
              type: 'GET',

              data: function (d){
                d.fromdate = jq('#fromdate').val(),
                d.todate = jq('#todate').val()
               
              }
          },
      
    columns: [
             //  {data: 'shift_code', name: 'shift_code', "class" : "align_left"},
              {data: 'shift_name', name: 'shift_name', "class" : "align_left"},
              {data: 'valid_from', name: 'warehouse', "class" : "align_left"},
              {data: 'valid_to', name: 'order_value', "class" : "align_left"},
              {data: 'status', name: 'status'}, 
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
          
          