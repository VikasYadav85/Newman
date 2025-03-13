@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 	<div class="app-main__inner"> 
  		<div class="app-page-title">

      <div class="page-title-wrapper">
     <div class="page-title-heading">
      
    <div>Discount List </div>
     </div>     <!--page-title-heading-->
         
     <div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
	     <a href="{{route('discount')}}" class="mb-2 mr-2 btn-square btn btn-primary"> <i class="fa fa-plus fa-w-20"></i>Add Discount</a>
	 </div>
	</div>         <!--page-title-actions-->

    </div>        <!--page-title-wrapper-->

      @if(Session::has('successMessage'))
	      <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
      @elseif(Session::has('alertMessage'))
			  <input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
		  @endif 
		</div>
 
		<div class="main-card mb-3 card">
	     <div class="card-body">
       <div class="loadering" style="display: none;"></div>

        <!-- <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div> -->
        <div class="overflow-visible overflow-x-auto">
           <table class="table table-bordered data-table" style="width:100% !important">
            <thead>
              <tr>
                <th style="width:80px;">Discount</th>
                <th style="width:100px;">Discount On</th>
                <th style="width:90px;">From Date</th> 
                <th style="width:95px;">To Date</th> 
                <th style="width:90px;">Status</th> 
                <th style="width:40px;">Action</th> 
              </tr>
            </thead>
            <tbody>  
            </tbody>
          </table>
          </div>       

          </div>      <!--card-body-->
         </div>    <!--main-card mb-3 card-->
  	</div>    <!--app-main__inner-->

    @include('theme_layout/footer')	

</div>    <!--app-main__outer-->
    <style>
	  .align_right{
		text-align: right  !important; 
	 }
	 .align_left{
		text-align: left  !important; 
	 }
	 </style> 

<script>
  
var jq = $.noConflict();
  jq(document).ready(function () {
    
    jq(function () {

      jq.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': jq('meta[name="csrf-token"]').attr('content')
            }
       })
 
	    const table = jq('.data-table').DataTable({
		    processing: true,
        serverSide: true,
        ajax:{
            url:"{{ URL('discount_ajax_list/') }}",
            type: 'GET',
            data: function (d){
                d.purchase_number = jq('#purchase_number').val(),
			          d.fromdate = jq('#fromdate').val()
			        }     
            },
        order: [[ 0 , "desc" ]],
	      columns: [
            {data: 'discount', name: 'discount', "class" : "align_left"},
            {data: 'discount_on', name: 'discount_on', "class" : "align_left"},
            {data: 'from_date', name: 'from_date', "class" : "align_left"},
            {data: 'to_date', name: 'to_date', "class" : "align_left"},
            {data: 'status', name: 'status', "class" : "align_left"},
            {data: 'action', name: 'action'},
     	   ]
      });  

      jq("#submit").on('click', function () {
         table.draw();
       });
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






















