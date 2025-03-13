@include('theme_layout/header')
@include('theme_layout/nav') 
 
<div class="app-main__outer">
 <div class="app-main__inner">
 <div class="app-page-title">
        <div class="page-title-wrapper">
        <div class="page-title-heading"> 
        <div>  
        Vehicle List
        </div> 
        </div>
		@php 
		 $role=login_role_info();
		@endphp
        <div class="page-title-actions"> 
        <div class="d-inline-block dropdown">
        <a href="{{route('vehicle_name')}}" class="mt-3 btn btn-primary btn-lg">Add Vehicle</a> 
        </div>
        </div>  
        </div>
  </div> 
  <div class="app-page-title custom_list">
    
      @if(Session::has('successMessage')) 
          <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
          @elseif(Session::has('alertMessage'))
			<input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
		  @endif 
       
    
  </div>     <!--app-page-title-->
			   
		<div class="main-card mb-3 card">
	     <div class="card-body">
        <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div>

        <table class="table table-bordered data-table" style="width: 100%;">
				<thead>
					<tr>
						<th style="min-width:60px;">Vehicle</th>
						<th style="min-width:160px; ">Vehicle Type</th>
						<th style="min-width:90px;">Vehicle Owner</th> 
						<th style="min-width:90px;">Warehouse</th> 
            <th style="min-width:30px;"> Status</th>
						<th style="min-width:20px;">Action</th>
          
					</tr>
				 </thead>
				 <tbody>
				</tbody>
        </table>
          </div>      <!--card-body-->
         </div>    <!--main-card mb-3 card-->
        </div>    <!--app-main__inner-->
      @include('theme_layout/footer')	
     </div>    <!--app-main__outer-->
	 <style>
	 .addbtn{
		 margin-right: 14% !important; 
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
          url:"{{ URL('vehicle_list_ajax1') }}",
          type: 'GET',

        
      },
  order: [[ 0 , "desc" ]],
  
columns: [
          {data: 'vehicle', name: 'vehicle', "class" : "align_left"},
          {data: 'vehicle_type', name: 'vehicle_type', "class" : "align_left"},
          {data: 'vehicle_owner', name: 'vehicle_owner', "class" : "align_left"},
          {data: 'warehouse', name: 'warehouse', "class" : "align_left"},        
          {data: 'status', name: 'status', "class" : "align_right"},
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
 