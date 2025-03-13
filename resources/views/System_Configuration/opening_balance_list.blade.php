@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 	<div class="app-main__inner"> 

		<div class="app-page-title" >
			<div class="page-title-wrapper">
			 <div class="page-title-heading">
			  
			<div > 
			  Opening Balance List
			  </div>
			 </div>     <!--page-title-heading-->
									 
		   <div class="page-title-actions" > 
			  <div class="d-inline-block dropdown">
			 <a href="{{route("opening_balance")}}" class="mt-3 btn btn-primary btn-lg text-white"> 
			  <i class="fa-w-10 text-white">
			  </i> Add Opening Balance </a>
			  </div>
			 </div>      <!--page-title-actions-->
			</div>        <!--page-title-wrapper-->
		   </div> 
  		<div class="app-page-title">

  			@if(Session::has('successMessage')) 
			  <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
		    @endif
			@if(Session::has('warningMessage')) 
			  <input id="toster_id2" type="hidden" value="{{ Session::get('warningMessage') }}">		  
		    @endif
		</div>

		<div class="main-card mb-3 card">
	      	<div class="card-body">
        		<div id="container" style="height: 100%;">

				<div class="form-row">

				<div class="col-md-4">
				<div class="position-relative form-group"><label class="font-weight-bold ml-2" for="fin_start_date" class="">Financial Start Date</label> <input maxlength="100" name="fin_start_date" id="fin_start_date"  type="date" class="form-control" 
				value="{{$first_date}}">
				</div>
				</div>

				<div class="col-md-4">
				<div class="position-relative form-group"><label class="font-weight-bold ml-2" for="fin_end_date" class="">Financial end Date
				</label> <input maxlength="100" name="fin_end_date" id="fin_end_date"  type="date" class="form-control" 
				value="{{$last_date}}">
				</div>
				</div>
				</div><!--form-row-->
				</div><!--container-->

				<div class="form-row">                            
				<div class="col-md-12 text-center">
					<button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
				</div>  
				</div><!--form-row-->                  
				<br><br>
<div class="overflow-visible overflow-x-auto">

				<table class="table table-bordered data-table" style="width: 100%;">
							<thead>
								<tr>
									<th style="">Finance start Date</th>
									<th style="">Finance end Date</th>
									<th style="">Company Code</th>
									<th style="">Created User</th>
									<th style="">Updated User</th>
									
									<th>Action</th> 
								</tr>
							</thead>
							<tbody>
							</tbody>
				</table>
</div>

        	</div>      <!--card-body-->
    	</div>     <!--main-card mb-3 card-->
  	</div>    <!--app-main__inner-->

    @include('theme_layout/footer')	

</div>    <!--app-main__outer-->

<style>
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
  .align_right{
  text-align: right !important; 
  }
  .align_center{
	text-align: center !important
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
            url:"{{ URL('opening_balance_list_ajax/') }}",
            type: 'GET',

            data: function (d){
                        d.start_date = jq('#fin_start_date').val(),
                        d.end_date  =  jq('#fin_end_date').val(),
                        d.gl_id    =  jq('#gl_id').val()
				 }
             },
		      columns: [
               {data: 'start_date', name: 'start_date', "class" : "align_center"},
               {data: 'end_date', name: 'end_date', "class" : "align_center"},
               {data: 'company_code', name: 'company_code', "class" : "align_left"},
			   {data: 'created_user', name: 'created_user', "class" : "align_left"},
               {data: 'updated_user', name: 'updated_user', "class" : "align_left"},
               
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


 @if(Session::has('warningMessage'))
   var toster=jq('#toster_id2').val();
	if(toster!=''){
		Swal.fire({
			   
			  icon: 'warning',
			  title: ''+toster,
			  showConfirmButton: false,
			  timer: 2000
			})
	  }
	  
	   {{ Session::forget('warningMessage') }}
	  
 @endif


 });

 jq(document).ready(function(){

$('#gl_id').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});

});


</script>






 
    			