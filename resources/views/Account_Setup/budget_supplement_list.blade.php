
  @include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title custom_list">
         <!--page-title-wrapper-->
  </div>         <!--app-page-title-->        
  <div class="app-page-title" >
    <div class="page-title-wrapper">
     <div class="page-title-heading">
      
    <div > 
        Budget Supplement List
      </div>
     </div>     <!--page-title-heading-->
                             
   <div class="page-title-actions" > 
      <div class="d-inline-block dropdown">
     <a href="{{route("budget_supplement")}}" class="mt-3 btn btn-primary btn-lg text-white"> 
      <i class="fa-w-10 text-white">
      </i> Add Budget Supplement</a>
      </div>
     </div>      <!--page-title-actions-->
    </div>        <!--page-title-wrapper-->
   </div>       <!--app-page-title-->    	
   <br>

    <div class="tab-content">
		 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
  <div class="main-card mb-3 card">
   <div class="card-body">
     @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
       @elseif(Session::has('alertMessage'))
			<input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
		  @endif 
   
					 
            <input type="hidden" value="" id="budget_supplement_code" name="budget_supplement_code">
						  <br>
	 {{-- <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div> --}}
      <div class="overflow-visible overflow-x-auto">

        <table class="table table-bordered data-table" style="width:100% !important;">
          <thead>
            <tr>
              <th style="width:40px;">Budget Supplement Code</th>
              <th style="width:50px;">Month</th> 
              <th style="width:80px;"> Year</th> 
              <th style="width:80px;"> Cost Center</th> 
              <th style="width:90px;">Budget Amount</th>  
              <th style="width:60px;">Status</th>  
              <th style="width:30px;">Action</th>
             </tr>
           </thead>
           <tbody>
          </tbody>
             </table>
	</div>       <!--card-body-->
	</div>       <!--card-body-->
	
   </div>        <!--main-card mb-3 card-->
  </div>  <!--tab-pane tabs-animation fade show active-->
     </div> <!--tab-content-->
  </div>       <!--app-main__inner-->
  
  		
	    <div class="modal fade mt-5"  id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
       <div class="modal-dialog mt-5 "  role="document">
        <div class="modal-content " >
         <div class="modal-header">
          
          <h5 class="modal-title" id="exampleModalLabel">Reason </h5>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
         
		 </div>      <!--modal-header-->
		 
		 <div class="modal-body" id=""> 
		<!--start region form-->
                                
		   <div class="container" id="region_body_id">
		  
		  <form  action="{{ route('get_cancel_budget_supplement') }}" method="post">
		   
			{{ csrf_field() }}
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">  
              <input type="hidden" value="" id="close_id" name="close_id">
		      <label for="region_name" class="ml-2 font-weight-bold">Write Reason for Closing Purchase  Order</label>
			  <Textarea maxlength="120" name="reason_type" id="reson_name" placeholder="" type="text" value="" class="form-control"></Textarea>
			 
			 </div>      <!--position-relative form-group-->
            </div>      <!--col-md-12-->
           </div> 
		   <!--form-row-->  
		   								
		   <div class="form-row">
            <div class="col-md-5"></div> 
			
			<button href=" " id="submit"  data-toggle="modal" data-target="#myModal" class="mt-3 btn btn-primary btn-lg">Save</button>
										 
			<div class="col-md-0.5"></div>
			
			<a href="{{route('budget_supplement_list')}} " class="mt-3 btn btn-danger  btn-lg">Cancel</a>
			
		   </div>      <!--form-row-->
		  </form>
	  
		  </div>	       <!--container-->  
                  <!--end  region form-->   										 
         </div>      <!--modal-body-->
        </div>      <!--modal-content-->
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5-->
  
@include('theme_layout/footer')	
</div><!--app-main__outer-->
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
            url:"{{ URL('budget_supplement_list_ajax/') }}",
            type: 'GET',

            data: function (d){
			      d.budget_supplement_code = jq('#budget_supplement_code').val() 
                  }
        },
        order: [[ 0 , "desc" ]],
	 columns: [
            {data: 'budget_supplement_code', name: 'budget_supplement_code', "class" : "align_left"},
            {data: 'month', name: 'month', "class" : "align_left"},
            {data: 'year', name: 'year', "class" : "align_right"}, 
            {data: 'cost_center_name', name: 'cost_center_name', "class" : "align_left"},          
            {data: 'budget_amount', name: 'budget_amount', "class" : "align_right"},          
            {data: 'status', name: 'status', "class" : "align_left"},   
            {data: 'action', name: 'action'}, 
            
		 ]
    });

    $("#submit").on('click', function () {
table.draw();
   
 });
 
  });

   
</script>

<script>
  $(document).ready(function(){
    $('#order_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $("#closed").click(function(){
        var reson=$('#closed').val();
      //alert(reson);
      jq('#close_id').val(reson);
      
    });
  });
  </script>


  <script>

       var jq = $.noConflict();
   jq(document).ready(function(){ 
   
	 /*   $('[data-toggle="tooltip"]').tooltip();  */ 
	  @if(Session::has('successMessage'))  
		  //alert(toster_id);
			var toster = jq('#toster_id').val();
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
			timer: 8000
			})
			}
			{{ Session::forget('alertMessage') }}

		@endif
	   
	 
     
});

</script> 	
    		  

