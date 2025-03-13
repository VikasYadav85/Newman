@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner"> 
 <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div>     
        Asset Master List
	 </div>  
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route("asset_master")}}"> 
      <i class="fa fa-plus fa-w-20"></i>Add  Asset Master</a>
  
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
						<th style="width:15%;">Asset Code</th>
						<th style="width:15%;">Asset Description</th>
						<th style="width:15%;">Serial Number</th>
						<th style="width:15%;">Model Number</th>
						<th style="width:13%;">Supplier</th>
						<th style="width:10%;">Manufacturer</th>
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
  
  
		@foreach($get_datas as $key=>$data)
			<div class="modal mt-5 fade"  id="view{{$data->id}}" role="dialog" abindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
				<div class="modal-dialog mt-5 " role="document">
				<div class="modal-content " > 
					<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">QR Code</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
						
					<div class="modal-body">
						<div class="card-body d-flex justify-content-center">
								<?php
									$code = "Serial Number : $data->serial_number \nAsset Code : $data->asset_code \nModel Number : $data->model_number ";  
								?>
								{!! QrCode::size(300)->generate($code) !!}
							
						</div>
					</div> <!--modal-body-->
					<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					</div>
				</div> <!--modal-content-->
				</div> <!--modal-dialog mt-5-->
			</div> <!--modal fade mt-5-->
	  	@endforeach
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
    });

    const table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ URL('asset_master_list_ajax/') }}",
            type: 'GET',
            data: function (d) {
                d.fromdates = $('#fromdate').val();
                d.todates = $('#todate').val();
            }
        },
        columns: [
            {data: 'asset_code', name: 'asset_code', className: "align_left", orderable: false},
            {data: 'asset_description', name: 'asset_description', className: "align_left", orderable: false},
            {data: 'serial_number', name: 'serial_number', className: "align_left", orderable: false},
            {data: 'model_number', name: 'model_number', className: "align_left", orderable: false},
            {data: 'supplier_code', name: 'supplier_code', className: "align_left", orderable: false},
            {data: 'manufacturer', name: 'manufacturer', className: "align_left", orderable: false},
            {data: 'status', name: 'status', className: "align_left", orderable: false},
            {data: 'action', name: 'action', orderable: false, searchable: true }
        ],
        createdRow: function(row, data, dataIndex) {
    
            if (data.status === 'Dishpatched') {
                $(row).find('td:eq(6)').css('color', '#9feb34');  
            } else if (data.status === 'CheckIn') {
                $(row).find('td:eq(6)').css('color', '#9feb34'); 
            } else if (data.status === 'CheckOut') {
                $(row).find('td:eq(6)').css('color', '#34eb43');  
            } else if (data.status === 'Available') {
                $(row).find('td:eq(6)').css('color', '#34eb83');  
            }else if (data.status === 'Reserved') {
                $(row).find('td:eq(6)').css('color', '#eb3453');   
            }
        }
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



