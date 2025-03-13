@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
  <div class="app-main__inner">

  <div class="app-page-title">
        <div class="page-title-wrapper">
        <div class="page-title-heading"> 
        <div>  
        Reverse Issuance List
        </div> 
        </div>
        <div class="page-title-actions"> 
        <div class="d-inline-block dropdown">
        <a href="{{route('reverse_issuance')}}" class="mt-3 btn btn-primary btn-lg">Add Reverse Issuance</a> 
        </div>
        </div>  
        </div>
  </div> 
 			
  <div class="main-card mb-3 card">
   <div class="card-body">
     @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
       @elseif(Session::has('alertMessage'))
			<input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
		@endif
	  
	  <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div>
        <div class="overflow-visible overflow-x-auto">

        <table class="table table-bordered data-table" style="width: 100%;">
				<thead>
					<tr>
						<th>Document No</th>
						<th>Document Date</th>
						<th>Issue No</th>
						<th>Issue Date</th>
						<th>Reversed By</th>
						<th>Remark</th>
						<th>Action</th>
						
					</tr>
				</thead>
				<tbody>
				</tbody>
        </table>
	</div>       <!--card-body-->
	</div>       <!--card-body-->
	
   </div>        <!--main-card mb-3 card-->
  
  </div>       <!--app-main__inner-->
  
@include('theme_layout/footer')	
</div>    <!--app-main__outer--> 
    <style>	    
	.data-table
    {
      width: 100% !important;
    }
    
    @media only screen and (max-width:480px) 
   {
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
              url:"{{ URL('reverse_issuance_list_ajax') }}",
              type: 'GET',

          },
          order: [[ 0 , "desc" ]],
    columns: [
              {data: 'document_no', name: 'document_no', "class" : "align_left"},
              {data: 'document_date', name: 'document_date', "class" : "align_left"},
              {data: 'issue_no', name: 'issue_no', "class" : "align_left"},
              {data: 'issue_date', name: 'issue_date', "class" : "align_left"},
              {data: 'reversed_by', name: 'reversed_by', "class" : "align_left"},
              {data: 'reversed_remark', name: 'reversed_remark', "class" : "align_left"},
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
	   
 <!--get_material_price-->
	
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
    			