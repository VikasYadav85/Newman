@include('theme_layout/header')
@include('theme_layout/nav')
 
<div class="app-main__outer">
<div class="app-main__inner">

  <div class="app-page-title">
        <div class="page-title-wrapper">
        <div class="page-title-heading"> 
        <div>  
        Stock Adjustment List
        </div> 
        </div>
        <div class="page-title-actions"> 
        <div class="d-inline-block dropdown">
        <a href="{{route('stock_adjust')}}" class="mt-3 btn btn-primary btn-lg">Add Stock Adjustment</a> 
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

      
						<!-- date filte-->
	<div class="form-row">
     <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
	
	  <label for="select_warehouse" class="font-weight-bold ml-2"> From Date</label>
	  <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	  
	 </div>     <!--col-md-6  date position-relative form-group-->

     <div class="col-md-4 date position-relative form-group" id="myDatepicker5">
	 
	  <label for="select_warehouse" class="font-weight-bold ml-2"> To Date</label>
	  <input type="date" class="form-control" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
     
	 </div>     <!--col-md-6  date position-relative form-group-->
	 @include('Common_dropdown.commonDropdown', ['type' => 'warehouse', 'warehousedata' => $warehouse])
	 
											
	 <div class="col-md-4" >
      <div class="position-relative form-group">
	 
      <label for="select_warehouse" class="font-weight-bold ml-2"> Approved By</label> 
	  <select class="mb-2 form-control" name="approved_by" id="approved_by" >
	  <option value=""> </option>		
	  <option value="">Admin</option>
	  <option value="">Regional Manager</option>
	  </select> 
	 
	  </div>     <!--position-relative form-group-->
     </div>     <!--col-md-6-->
    </div>      <!--form-row-->
											
    <div class="form-row">
	 <div class="col-md-12 text-center"> 
	
	 <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
				
	 </div>	     <!--col-md-12 text-center-->
    </div>	     <!--form-row-->								 

		<br>

    <table class="table table-bordered data-table" style="width: 100%;">
				<thead>
					<tr>
						<th style="width:180px;">Stock Adjustment Number</th> 
						<th style="width:250px;">Warehouse</th>
						<th style="width:185px;">PI Count No</th>
						<th style="width:180px;">PI Count Date</th>
						<th style="width:50px;">Action</th>
						
					</tr>
				 </thead>
				 <tbody>
				</tbody>
           </table>
		
		  <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div>
     
   </div>     <!--card-body-->
  </div>     <!--main-card mb-3 card-->
 </div>     <!--app-main__inner-->
 @include('theme_layout/footer')	
	</div>    <!--app-main__outer-->


<style>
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
              url:"{{ URL('stock_adjust_list_ajax') }}",
              type: 'GET',

              data: function (d){
                d.fromdate = jq('#fromdate').val(),
                d.todate = jq('#todate').val(),
                d.warehouse_stock1 = jq('#warehouse_stock1').val()
              }
          },
          order: [[ 0 , "desc" ]],
    columns: [
              {data: 'stock_adjustment_number', name: 'stock_adjustment_number', "class" : "align_left"},
              {data: 'warehouse_id', name: 'warehouse_id', "class" : "align_left"},
              {data: 'pi_number', name: 'pi_number', "class" : "align_left"},
              {data: 'pi_count_date', name: 'pi_count_date', "class" : "align_left"},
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
      confirmButtonText: 'Ok',
		  timer: 200000
			})
		}
		
		{{ Session::forget('successMessage') }}
		
    @elseif(Session::has('alertMessage'))
			var toster=jq('#toster_id').val();
			if(toster != ''){
			Swal.fire({
			 
        	 
			icon: 'error',
			title: ''+toster,
		 //	showConfirmButton: false,
      showCancelButton: false,
     //confirmButtonColor: '#3085d6',
     // cancelButtonColor: '#d33',
      confirmButtonText: 'Ok'
       
			//timer: 4000
		/* 	icon: 'warning',
			title: ''+toster,
			showConfirmButton: false,
			timer: 4000 */
			})
			}
			{{ Session::forget('alertMessage') }}

		@endif

		 var fromdate = jq('#fromdate').val();
		 var todate = jq('#todate').val();

        $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
        $('#approved_by').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	  
		jq("#warehouse_id").click(function(){
             var warehouse = jq('#warehouse_id').val();
            get_route(warehouse);

        });	
		   <!--get_material_price-->
	 function get_route(warehouse){
			
		 jq.ajax({
		      url: "{{ URL('get_routename_filter/') }}"+"/" +warehouse,       
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				jq('#routename').html(respons);
			}
          }
       });
     } 
   }
   );
</script>			
    			 