@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner"> 
 <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div>     
   Send For Repair List
	 </div>
	</div>      <!--page-title-heading--> 
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route("add_send_forrepair")}}"> 
      <i class="fa fa-plus fa-w-20"></i> Add Send For Repair</a>
  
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
						<th style="width:15%;">Service No</th>
						<th style="width:15%;">Check-out Date</th>
						<th style="width:15%;">Asset Description</th>
						<th style="width:15%;">Service Provider</th>
						<th style="width:13%;">Return Date</th>
						<th style="width:13%;">Return Status</th>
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
            url:"{{ URL('send_for_repair_list_ajax/') }}",
            type: 'GET',
            data: function (d){
				     d.fromdates = jq('#fromdate').val(),
				     d.todates = jq('#todate').val()
				      } 
        },
	     columns: [
            {data: 'send_for_repair_code', name: 'send_for_repair_code', "class" : "align_left",orderable: false},
            {data: 'check_out_date', name: 'check_out_date', "class" : "align_left",orderable: false},
            {data: 'supplier_name', name: 'supplier_name', "class" : "align_left",orderable: false},
            {data: 'asset_description', name: 'asset_description', "class" : "align_left",orderable: false},     
            {data: 'return_date', name: 'return_date', "class" : "align_left",orderable: false},   
            {data: 'repair_return_status',name: 'repair_return_status', class: 'align_left',orderable: false,
            render: function(data, type, row) {if (data === 'Pending') {return `<span style="color: #E46B67">${data}</span>`;} 
            else {return `<span style="color: #65AE6E">${data}</span>`;}}},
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



