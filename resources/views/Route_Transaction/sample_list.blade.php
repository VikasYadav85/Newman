@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner"> 
 <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	 <div class="card-body">     
			Sample List  
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  {{--  <a  class="mt-3 btn btn-primary btn-lg text-white" href=""> 
	  <i  class="fa fa-plus fa-w-20 text-right">
	  </i> Add  Tax NSSF </a>  --}}
	  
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
	     
	<div class="form-row"> 
	 <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
	 
	  <label for="select_warehouse" class="font-weight-bold"> From Date</label>
	  <input type="date" class="form-control fromdate" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	  
	 </div>        <!--col-md-6  date position-relative form-group-->
	 
	 <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
	 
      <label for="select_warehouse" class="font-weight-bold "> To Date</label>
	  <input type="date" class="form-control todate" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	  
	 </div>       <!--col-md-6  date position-relative form-group-->
	  
	  
	   
	</div>        <!--form-row-->
	 <div class="form-row">
	     <div class="col-md-12 text-center">
		  <button id="submit" class="btn btn-primary mr-2 mb-2 block-element-btn-example">
                                                    Filter</button> 
		 <div id="filter_loder" style="display:none;width:70px;height:80px;border:0px solid black;position:absolute;top:40%;left:40%;padding:3px;"><img src='https://www.w3schools.com/jquery/demo_wait.gif' width="64" height="64" />
		 </div>  
		 </div>  
	    </div>
 <!--	<div class="form-row">
	 <div class="col-md-12 text-center"> 
	 
	  <button id="submit" class="mt-3 btn btn-primary btn-lg">Search</button>
		
	 </div>	       
	</div>		      -->							 
    
  <br> 
 <div class="overflow-visible overflow-x-auto">

		<table class="table table-bordered data-table">
				<thead>
					<tr>
						<th style="min-width:100px;">Invoice Number</th>
						<th style="min-width:100px;">Customer Name </th>
						<th style="min-width:100px;">Invoice Date</th>
						<th style="min-width:130px;">Salesman Name</th>
						<th style="min-width:30px;">Action</th>
						 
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
            url:"{{ URL('sample_list_ajax/') }}",
            type: 'GET',   

            data: function (d){
				     d.fromdate = jq('#fromdate').val(),
				     d.todate = jq('#todate').val()
				    
                  } 
        },
		order: [[ 1 , "desc" ]],
	 columns: [
             {data: 'invoice_number', name: 'invoice_number', "class" : "align_left"},
            {data: 'customer_name', name: 'customer_name', "class" : "align_left"},
            {data: 'invoice_date', name: 'invoice_date', "class" : "align_left"},
            {data: 'salesman_name', name: 'salesman_name', "class" : "align_left"},
			    {
                data: 'action',
                name: 'action',
                orderable: true,
                searchable: true
            }, 
		 ]
    });

	
	$("#submit").on('click', function () {
	 table.draw(); 
    });

   // var fromdate = jq('#fromdate').val();
  // var todate = jq('#todate').val();
	 
    
  });

  function get_route_warehouse_details(warehouse)
     {
		 //alert(city);
		 jq.ajax({
		      url: "{{ URL('get_route_warehouse_details/') }}" +"/" + warehouse,
              type:"GET",
              
          success:function(respons)
          {
            
				 jq('#accordion1').html(respons);
				jq('#accordion1').show(); 
			
         
          }
       });
     }
	 function get_outlet_warehouse_details(warehouse)
     {
		 //alert(city);
		 jq.ajax({
		      url: "{{ URL('get_outlet_warehouse_details/') }}" +"/" + warehouse,
              type:"GET",
              
          success:function(respons)
          {
            
				 jq('#accordion2').html(respons);
				 jq('#accordion2').show(); 
			
         
          }
       });
     }

  
</script>


 
    <style>
	 .addbtn{
		 margin-right: 14% !important; 
	 }
	 </style>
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
			/* icon: 'warning',
			title: ''+toster,
			showConfirmButton: false,
			timer: 4000 */
			})
			}
			{{ Session::forget('alertMessage') }}

		@endif
	   
	
	   
	$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
   var fromdate = jq('#fromdate').val();
   var todate = jq('#todate').val();
   //alert(fromdate);
  //  get_datefilter(fromdate,todate);
   $("#warehouse_id").change(function(){
   var warehouse_id = jq('#warehouse_id').val();
   
    $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#warehouse_id')[0].sumo.reload();  

    var url_route=0;
     get_route(warehouse_id,url_route);
 });
    
 <!--get_material_price-->
   function get_route(route,url_route){ 
    jq.ajax({
    url: "{{ URL('get_routename_filter_for_salesInvoice') }}"+"/" +route+"/"+url_route,       
    type:"GET",
    success:function(respons){
    
           jq('#route1').html(respons); 
		   $('#route1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		   $('#route1')[0].sumo.reload();  
    }
   });
 }
   
function get_datefilter(fromdate,todate){

    jq.ajax({
    url: "{{ URL('salesman_invoice_list/') }}",       
    type:"GET",
    data:{fromdate:fromdate,
    todate:todate },
    success:function(respons){
    
            if(respons){
            
              jq('#example').html(respons);
            }
         }
       });
     } 
});

</script> 	
   