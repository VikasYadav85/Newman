@include('theme_layout/header')
@include('theme_layout/nav') 
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
      <div class="page-title-wrapper">
        <div class="page-title-heading"> 
        
          <div>  
               
              Warehouse List
          </div> 
        </div>
          <div class="page-title-actions"> 
          <div class="d-inline-block dropdown">
            <a href="{{route('warehouse_name')}}" class="mt-3 btn btn-primary btn-lg">Add Warehouse</a> 
          </div>
          </div>  
      </div>
    </div> 
		 

	      	
		<div class="main-card mb-3 card">
		 <div class="card-body">
		  <!--filter-->
		  @if(Session::has('successMessage')) 
		  <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
		 @endif
		  
		    <div class="form-row">
			@include('Common_dropdown.commonDropdown', ['type' => 'region', 'regiondata' => $region])
		
						  
		<div class="col-md-4" >
		 <div class="position-relative form-group">
		  <label for="select_warehouse" class="font-weight-bold ml-2">Sub Region</label> 
		   <select class="mb-2 form-control" name="subregion" id="subregion">				
		   </select>
		  </div>
		</div>

	    <div class="col-md-4" >
	     <div class="position-relative form-group">
		  <label for="select_warehouse" class="font-weight-bold ml-2">Customer</label> 
		   <select class="mb-2 form-control" name="customer" id="customer">			
		   </select>
		 </div>
	    </div>	  
	  </div>   
    <div class="form-row">
	     <div class="col-md-12 text-center">
		  <button id="submit" class="btn btn-primary mr-2 mb-2 block-element-btn-example">
                                                    Filter</button> 
		 <div id="filter_loder" style="display:none;width:70px;height:80px;border:0px solid black;position:absolute;top:40%;left:40%;padding:3px;"><img src='https://www.w3schools.com/jquery/demo_wait.gif' width="64" height="64" />
		 </div>  
		 </div>  
	    </div>
		<br> 
		<table class="table table-bordered data-table" style="width: 100%;">
				<thead>
					<tr>
						<th>Warehouse</th>
						<th>Warehouse Type</th>
					 
						<th>Region</th>
						<th>Sub Region</th>
						<th>Status</th>
						<th>Action</th>
						
					</tr>
				 </thead>
				 <tbody>
				</tbody>
           </table>
       	
		<br>
		  				 
	    <!--Accourdion tab for Route Warehouse-->
		 <div class="form-row " id="accordion1" style="display:none">	 	 
		  </div>
	       <!--tab-->	   
	        <!--Accourdion tab for outlet Warehouse-->
		     <div class="form-row" id="accordion2" style="display:none">		 
		   </div>
	     <!--tab-->	                
		 <br>
		 <br>
		  <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div>		
          <!--End filter-->
	       
      </div>
     </div>
   </div>
 @include('theme_layout/footer')
 </div> <!--app-main__outer-->
 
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
          url:"{{ URL('warehouse_list_ajax') }}",
          type: 'GET',

          data: function (d){
            d.region = jq('#region').val(),
            d.sub_region = jq('#subregion').val(),
            d.customer = jq('#customer').val()
          }
      },
      order: [[ 0 , "desc" ]],
 columns: [
          {data: 'warehouse', name: 'warehouse', "class" : "align_left"},
          {data: 'warehouse_type', name: 'warehouse_type', "class" : "align_left"},
         
          {data: 'region', name: 'region', "class" : "align_left"},
          {data: 'sub_region', name: 'sub_region', "class" : "align_left"},
          {data: 'status', name: 'status'},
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

	@if(count($region)<=1)
			   
			var region = jq('#region').val();
			var url_subregion=0;
			get_subregion(region,url_subregion);
	
		   @endif
	   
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
 
	$('#region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
    $("#region").change(function(){
     var region = jq('#region').val();
	 var url_subregion=0;
    get_subregion(region,url_subregion);
	
 });
 
 $("#subregion").change(function(){
   var subregion = jq('#subregion').val();
      var url_customer=0;
      get_customer(subregion,url_customer);
 });
    
 <!--get_material_price-->
function get_subregion(region,region_url)
{
	
    jq.ajax({
    url: "{{ URL('get_warehouse_region_filter') }}"+"/" +region+"/"+region_url,       
    type:"GET",
    success:function(respons)
    {
           jq('#subregion').html(respons); 
		   $('#subregion').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		   $('#subregion')[0].sumo.reload();  
        
    }
   });
 }
   
   <!--get_material_price-->
function get_customer(subregion,url_customer)
{
	
    jq.ajax({
    url: "{{ URL('get_warehouse_customer_filter') }}"+"/" +subregion+"/"+url_customer,       
    type:"GET",
    success:function(respons)
    {
           jq('#customer').html(respons); 
		   $('#customer').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		   $('#customer')[0].sumo.reload();  
        
    }
   });
 }
function get_datefilter(fromdate,todate)
{
    jq.ajax({
    url: "{{ URL('salesman_invoice_list/') }}",       
    type:"GET",
    data:{fromdate:fromdate,
    todate:todate },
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