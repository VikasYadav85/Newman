
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading"> 
      <div>GL Master List</div> 
    </div>
		@php 
		 $role=login_role_info();
		@endphp
     <div class="page-title-actions"> 
      <div class="d-inline-block dropdown">
        <a href="{{route('gl_master')}}" class="mt-3 btn btn-primary btn-lg">Add GL Master</a> 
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
  </div>         <!--app-page-title-->        
 			
  <div class="main-card mb-3 card">
   <div class="card-body">
    
	 <input maxlength="125" name="url_route" id="url_route"  type="hidden" value="<?php if(isset($_GET['warehouse']) && isset($_GET['route']) && $_GET['route']!=''){echo $_GET['route']; } else{echo "0";} ?>" class="form-control" autocomplete="off" required>
						  <br><br>
		 <!-- <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div> -->

        <table class="table table-bordered data-table" style="width: 100%;">
				<thead>
					<tr>
						<th style="min-width:60px;">GL Code</th>
						<th style="min-width:160px;">GL Name</th> 
            <th style="min-width:30px;">Account Group</th>
            <th style="min-width:30px;">Account Sub Group</th>
            <th style="min-width:30px;">GL Type</th>
            <th style="min-width:30px;">Account Devision</th>
            <th style="min-width:30px;">Status</th>
						<th style="min-width:20px;">Action</th>
           
					</tr>
				 </thead>
				 <tbody>
				</tbody>
        </table>

	</div>       <!--card-body-->
	
   </div>        <!--main-card mb-3 card-->
  
  </div>       <!--app-main__inner-->
  
  
@include('theme_layout/footer')	
</div> <!--app-main__outer-->
<style>
	 .addbtn{
		 margin-right: 14% !important; 
	 }
	 </style>

<script>
  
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
            url:"{{ URL('gl_master_list_ajax') }}",
            type: 'GET',

          
        },
    order: [[ 0 , "desc" ]],
    
        columns: [
            {data: 'gl_code', name: 'gl_code', "class" : "align_left"},
            {data: 'gl_name', name: 'gl_name', "class" : "align_left"}, 
            {data: 'account_group', name: 'account_group', "class" : "align_right"},
            {data: 'account_sub', name: 'account_sub', "class" : "align_right"},
            {data: 'gl_type', name: 'gl_type', "class" : "align_right"},
            {data: 'account_devision', name: 'account_devision', "class" : "align_right"},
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
		@endif
		
		var fromdate = jq('#fromdate').val();
   var todate = jq('#todate').val();
		  
		
		 function get_datefilter(fromdate,todate)
   {
      jq.ajax({
      url: "{{ URL('invoice_verification_list/') }}",       
      type:"GET",
      data:{fromdate:fromdate,
      todate:todate
   },
  success:function(respons)
  {
    if(respons)
    {
        jq('#example').html(respons);
    }
   }
  });
 } 
	});	  
		
		

</script> 