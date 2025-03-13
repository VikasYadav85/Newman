   
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
 <div class="app-page-title">
 <meta name="csrf-token" content="{{ csrf_token() }}" />
      	<div class="page-title-wrapper">
        	<div class="page-title-heading"> 
          	<div>  
              PI Count List
          	</div> 
        	</div>
			<div class="page-title-actions"> 
       
      <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#stock_image">
         Stock Upload
        </button>
           
			<div class="d-inline-block dropdown">
				<a href="{{route('pi_count')}}" class="mt-3 btn btn-primary btn-lg">Add PI Count</a> 
			</div>
			</div>  
      	</div>
    	</div>
      
  
       <div class="main-card mb-3 card">
        <div class="card-body">
	   @if(Session::has('successMessage')) 
		   <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
	   
  @endif 
        
   <!-- date filte-->
     <div class="form-row">
      @include('Common_dropdown.commonDropdown', ['type' => 'warehouse', 'warehousedata' => $warehouse])
      <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
	   <label for="select_warehouse" class="font-weight-bold ml-2"> From Date</label>
	   <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	  </div>
								  
	  <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
	   <label for="select_warehouse" class="font-weight-bold ml-2"> To Date</label>
	   <input type="date" class="form-control" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	  </div>
	  
	   <div class="col-md-4" > 
          <div class="position-relative form-group">
             <label for="select_warehouse" class="font-weight-bold">PI Count No</label>
             <select name="pi_count_no" id="pi_count_no" class="form-control">

             </select>
          </div>     <!--position-relative form-group-->
         </div>
	
	 </div>    <!--form-row-->

     <div class="form-row">
     </div> 
                            
     <div class="form-row">
                            
      <div class="col-md-12 text-center">
        <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
      </div>  
     </div>    <!--form-row--> 
  </br>       
<div class="overflow-visible overflow-x-auto">

      <table class="table table-bordered data-table" style="width: 100%;">
				<thead>
					<tr>
					 		<th style="width:300px;">Warehouse</th>
						<th style="width:250px;">PI Count No</th>
						<th style="width:250px;">PI Count Date</th>
						<th style="width:250px;">Status</th>

						<th>Action</th>
						
					</tr>
				 </thead>
				 <tbody>
				</tbody>
      </table>
  </div>
      <!-- Modal -->  
      <div class="modal fade" id="stock_image" tabindex="-1" role="dialog"  aria-hidden="true">
              <div class="modal-dialog " role="document">  
                <div class="modal-content " style="margin-top: 50%;">
                  <div class="modal-header">
                    <h5 class="modal-title" >File Upload</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>

                  <form id="myform" class=""  method="post" enctype='multipart/form-data' >
	                  {{ csrf_field() }}
                   <div class="modal-body">
                   <label class="form-label" for="img">Select image:</label>
                   <input type="file" class="form-control" id="file" name="file" value="" accept="file/*">
                   </div>
                 </form>

                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" id="submit_img" class="btn btn-primary">Save</button>
                  </div>
                </div>
              </div>  
            </div>
       <!-- end modal -->

      </div>    <!--card-body-->
     </div>    <!--main-card mb-3 card-->
 </div>    <!--app-main__inner-->
  @include('theme_layout/footer') 
</div>    <!--app-main__outer-->
 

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
	 .addbtn{
		 margin-right: 14% !important; 
	 }
    .align_left{
      text-align:left !important;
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
          url:"{{ URL('pi_count_list_ajax') }}",
          type: 'GET',

          data: function (d){
            d.warehouse_id = jq('#warehouse_id').val(),
            d.fromdate = jq('#fromdate').val(),
            d.todate = jq('#todate').val()
            d.pi_count_no = jq('#pi_count_no').val()
          }
      },
      order: [[ 0 , "desc" ]],
 columns: [
          
          {data: 'warehouse', name: 'warehouse', "class" : "align_left"},
          {data: 'pi_count_no', name: 'pi_count_no', "class" : "align_left"},
          {data: 'pi_count_date', name: 'pi_count_date', "class" : "align_left"},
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

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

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
 
 
	
	$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true }); 
	$('#pi_count_no').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true }); 

     var fromdate = jq('#fromdate').val();
     var todate = jq('#todate').val();

       @if(count($warehouse)<=1)
			   
         var warehouse = jq('#warehouse_id').val();
            get_pi_count(warehouse);
		   @endif
      $("#warehouse_id").change(function(){
      var warehouse = jq('#warehouse_id').val();
      get_pi_count(warehouse);
      });
      
      <!--get_material_price-->
      function get_pi_count(warehouse){
      jq.ajax({
      url: "{{ URL('get_warehouse_filter/') }}"+"/" +warehouse,       
      type:"GET",
      success:function(respons)
      {
            if(respons){
            jq('#pi_count_no').html(respons);
            $('#pi_count_no').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#pi_count_no')[0].sumo.reload();
            }
      }
      });
      }





     function get_datefilter(fromdate,todate){
        jq.ajax({
        url: "{{ URL('salesman_invoice_list/') }}",       
        type:"GET",
        data:{fromdate:fromdate,
        todate:todate
     },
     success:function(respons){
              if(respons)
              {
              jq('#example').html(respons);
              }
            }
         });
        }      <!--function get_datefilter-->




      });


      $("#submit_img").on('click', function () {
            
        var img = $("#file").val();
        var form = $('#myform')[0];
         
       // Create an FormData object 
        var data = new FormData(form);
 
            $.ajax({
              type: "POST",
              enctype: 'multipart/form-data',
              url: "pi_count_store_image",
              data: data,
              processData: false,
              contentType: false,
              cache: false,
              success: function (data) {
                
                       location.reload();
                        },
                        error: function (e) {
 
                        }
            }) 
   
            }); 
   
    
 </script>     
   
  