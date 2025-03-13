@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title custom_list"> 
      @if(Session::has('successMessage')) 
          <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
      @endif 
        
  </div>     <!--app-page-title--> 

  <div class="app-page-title" >
    <div class="page-title-wrapper">
     <div class="page-title-heading">
      
    <div> Budget Allocation List </div>
     </div>     <!--page-title-heading-->
         
     <div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
	     <a href="{{route('budget_allocation')}}" class="mb-2 mr-2 btn-square btn btn-primary"> <i class="fa fa-plus fa-w-20"></i>Add Budget Allocation</a>
	 </div>
	</div>         <!--page-title-actions-->

    </div>        <!--page-title-wrapper-->
   </div>       <!--app-page-title--> 

		<div class="main-card mb-3 card">
	     <div class="card-body">
        <!-- <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div> -->

        <div class="overflow-visible overflow-x-auto">
          <table class="table table-bordered data-table" style="width:100% !important">
            <thead>
              <tr>
                <th style="width:80px;">Financial Year</th>
                <th style="width:100px;">Cost Center</th>
                <th style="width:90px;">Budget Amount</th> 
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
            url:"{{ URL('budget_allocation_list_ajax/') }}",
            type: 'GET',
            data: function (d){
                d.purchase_number = jq('#purchase_number').val(),
			          d.fromdate = jq('#fromdate').val()
			        }     
            },
        order: [[ 0 , "desc" ]],
	      columns: [
            {data: 'year_from', name: 'year_from', "class" : "align_left"},
            {data: 'cost_center_name', name: 'cost_center_name', "class" : "align_left"},
            {data: 'budget_amount', name: 'budget_amount', "class" : "align_right"},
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
	
@endif
});

</script>