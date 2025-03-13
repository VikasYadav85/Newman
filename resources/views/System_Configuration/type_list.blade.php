@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner"> 
 <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div>     
   
List Material Type
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route("type_system")}}"> 
      <i class="fa fa-plus fa-w-20"></i> Add Material Type</a>
  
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
  
  <br> 
 
  <div class="overflow-visible overflow-x-auto">
		<table class="table table-bordered data-table" id="tbl_list">
				<thead id="df">
					<tr>
						<th style="width:15%;">Material Code</th>
						<th style="width:15%;">Material Name</th>
						<th style="width:15%;">Material Code</th>
						<th style="width:15%;">Main GL</th>
						<th style="width:13%;">Consumption GL</th>
						<th style="width:10%;">GR/IR GL</th>
						<th style="width:10%;">Adjustment GL</th>
						<th style="width:15%;">Status</th>
					  <th style="width:15%;">Action</th>
						 
					</tr>
				 </thead>
				 <tbody>
				</tbody>
           </table>
</div>
		<br>
	</div>       <!--card-body-->
	
   </div>        <!--main-card mb-3 card-->
  
  </div>       <!--app-main__inner-->
  
@include('theme_layout/footer')	
</div>    <!--app-main__outer-->

  <style>
       
	/* #tbl_list

  {
    width: 100% !important;
  } */
@media only screen and (max-width:480px) {
.dropdown-menu {
  
}
    .overflow-x-auto
    {
      overflow: scroll;
    }
	/* #tbl_list

  {
    width: 100% !important;
  } */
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
            url:"{{ URL('material_type_list_ajax/') }}",
            type: 'GET',

            data: function (d){
				     d.fromdates = jq('#fromdate').val(),
				     d.todates = jq('#todate').val()
				      } 
        },
       
	     columns: [
            {data: 'material_type_code', name: 'material_type_code', "class" : "align_left",orderable: false},
            {data: 'material_type', name: 'material_type', "class" : "align_left",orderable: false},
            {data: 'material_code', name: 'material_code', "class" : "align_left",orderable: false},
            {data: 'gl_code', name: 'gl_code', "class" : "align_left",orderable: false},     
            {data: 'consumption', name: 'consumption', "class" : "align_left",orderable: false},     
            {data: 'GR_IR_gl', name: 'GR_IR_gl', "class" : "align_left",orderable: false},     
            {data: 'adjustment', name: 'adjustment', "class" : "align_left",orderable: false},       
            {data: 'status', name: 'status', "class" : "align_left",orderable: false},
			      {data: 'action', name: 'action', orderable: false, searchable: true },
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



