@include('theme_layout/header')
@include('theme_layout/nav') 
 
<div class="app-main__outer">
 <div class="app-main__inner">
 <div class="app-page-title">
        <div class="page-title-wrapper">
        <div class="page-title-heading"> 
        <div>  
        Material Master List
        </div> 
        </div>
		@php 
		 $role=login_role_info();
		@endphp
        <div class="page-title-actions"> 
        <div class="d-inline-block dropdown"> <a href="all_material_ifris_details" class="mt-3 btn btn-primary btn-lg"><i class="fas fa-upload"  aria-hidden="true"> Upload Material</i> 
        </a> 
        </div>
        <div class="d-inline-block dropdown">
        <a href="{{route('material_master')}}" class="mt-3 btn btn-primary btn-lg">Add Material Master</a> 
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
						<th>Material Type</th>
						<th>Material Code</th>
						<th>Material Description</th>
						<th>Base UOM</th>
						<th>Unit Pric</th>
						<th>Brand</th>
						<th>Status</th>
						<th>Action</th>
						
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
  ordering: false,
  
      ajax:{
          url:"{{ URL('material_master_list_ajax') }}",
          type: 'GET',

          data: function (d){
            d.fromdate = jq('#fromdate').val(),
            d.todate = jq('#todate').val(),
            d.customer_type = jq('#distribution_type').val(),
            d.manufacturer_customer = jq('#manufacturer_customer_id').val(),
            d.customer_id = jq('#customer_id').val(),
            d.warehouse = jq('#warehouse_id').val()
          }
      },
  
/*   order: [[ 2 , "asc" ]], */
columns: [
          {data: 'type', name: 'type'},
          {data: 'material_code', name: 'material_code', "class" : "align_left"},
          {data: 'material_name', name: 'material_name',  "class" : "align_left"},
          {data: 'uom_name', name: 'uom_name', "class" :"align_left"},
          {data: 'unit_price', name: 'unit_price', "class" : "align_right"},
          {data: 'brand_name', name: 'brand_name', "class" : "align_right"},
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
