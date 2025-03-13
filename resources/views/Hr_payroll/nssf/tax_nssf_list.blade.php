@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner"> 
 <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	 <div>     
			 Tax NSSF List 
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route('add_nssf')}}"> 
	  <i  class="fa fa-plus fa-w-20 text-right">
	  </i> Add  Tax NSSF </a>
	  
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
	<div class="col-md-4 date position-relative form-group" id="myDatepicker4">
    <label for="select_warehouse" class="font-weight-bold">Year</label>
    <select name="year" id="year" class="form-control">
	@foreach ($years as $year)
			<option value="{{$year}}">{{$year}}</option>
		@endforeach
    </select>
</div>     <!--col-md-6  date position-relative form-group-->
	 
	
	  
	  
	   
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
	<hr>				 
<div id='main'>
    <div class="form-group row"> 
		<div class="col-md-4">
			<div class="position-relative form-group">
				<label  class="font-weight-bold" for="customer_type" class="">Tax Type</label>
		
				<label readonly autocomplete="off"  type="text" id="tax_type" name="" class="form-control"></label>
			</div>     <!--position-relative form-group--> 
		   </div> 
	
		   <div class="col-md-4">
			<div class="position-relative form-group">
				<label  class="font-weight-bold" for="customer_type" class="">Valid From</label>
			  
		
				<label readonly autocomplete="off"  type="text" id="Valid_From" name="" class="form-control"></label>
			  
			</div>     <!--position-relative form-group--> 
		   </div>     
	
		 
			   
		   <div class="col-md-4"> 
			<div class="position-relative form-group">
			   <label  class="font-weight-bold ml-2" for="customer_type" class="">Valid  To </label>
			   <label readonly autocomplete="off"  type="text" id="Valid_to" name="" class="form-control"></label>

			</div>      <!--position-relative form-group--> 
		   </div> 
	
		   <div class="col-md-4"> 
			<div class="position-relative form-group">
			   <label  class="font-weight-bold ml-2" for="customer_type" class="">Status</label>
			   <label readonly autocomplete="off"  type="text" id="status" name="" class="form-control"></label>

			</div>      <!--position-relative form-group--> 
		   </div>   
	  
		   <div class="col-md-4">
			  <div class="position-relative form-group">
				<label  class="font-weight-bold" for="customer_type" class="">Applied By</label>
				<label readonly autocomplete="off"  type="text" id="Applied" name="" class="form-control"></label>

			
				
			  </div>     <!--position-relative form-group--> 
		   </div>  
		   <div class="dropdown">
			<button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary" style="margin-left: 413%;margin-top: 72%;">
				<i class="fas fa-ellipsis-v"></i>
			</button>
			<ul class="dropdown-menu" style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
			<li><a class="dropdown-item" href="tax_nssf_view/" id="viewLink"><i class="fas fa-eye" aria-hidden="true"></i> View</a></li>
				<li><a class="dropdown-item" href="tax_nssf_edit/" id="editLink"><i class="fas fa-edit" aria-hidden="true"></i> Edit</a></li>
			</ul>
		</div>   


		   
			 </div> 
			
	
	<table class="table table-bordered" id="myTable" style="width:100%;">
        <thead>
         <tr> 
		   <th style="min-width:100px; text-align: center;">Lower Cap</th>
		   <th style="min-width: 80px; text-align: center;">Tax Computation</th>
		   
		 </tr>
	    </thead>
	   
	
		<tbody id="dynmic_row">
	
		
		 	
		</tbody> 
       </table>
  <br> 
</div>
<label  class="font-weight-bold" id="error_message" class="" style="    margin-left: 44%;padding: 1%;color: red;">No data found</label>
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

	var year = jq('#year').val();

	
	
	
    });

   // var fromdate = jq('#fromdate').val();
  // var todate = jq('#todate').val();
	 
    
 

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
	 //
//how to make three dots 

    $("#submit").on('click', function () {
	   var year =$('#year').val();
	
	    	 jq.ajax({
		      url: "{{ URL('tax_nssf_list_ajax/')}}" +"/"+year,
              type:"GET",
              
			  success: function(respons) {
      console.log(respons.getData.id);

        if (respons.getData) {
			$('#viewLink').attr('href', 'tax_nssf_view/'+respons.getData.id);
			$('#editLink').attr('href', 'tax_nssf_edit/'+respons.getData.id);
            jq('#tax_type').html(respons.getData.Tax_Type || '');
            jq('#Valid_From').html(respons.getData.Valid_from || '');
            jq('#Valid_to').html(respons.getData.Valid_to || '');
            jq('#Applied').html(respons.getData.applied_by || '');
            jq('#status').html(respons.getData.status || '');
            jq('#hd_id').html(respons.getData.id || '');
			$('#dynmic_row').empty().append(respons.getdatadetail);
			$('#error_message').hide();
	    	$('#main').show();

        }
    },
    error: function(xhr, status, error) {

		$('#error_message').show();
		$('#main').hide();
        jq('#error_message').text("No data found");
    }
       });
	});
	//
	var year =$('#year').val();
	
		   jq.ajax({
		      url: "{{ URL('tax_nssf_list_ajax/')}}" +"/"+year,
              type:"GET",
              
			  success: function(respons) {
      

			if (respons.getData) {
				$('#viewLink').attr('href', 'tax_nssf_view/'+respons.getData.id);
				$('#editLink').attr('href', 'tax_nssf_edit/'+respons.getData.id);
				jq('#tax_type').html(respons.getData.Tax_Type || '');
				jq('#Valid_From').html(respons.getData.Valid_from || '');
				jq('#Valid_to').html(respons.getData.Valid_to || '');
				jq('#Applied').html(respons.getData.applied_by || '');
				jq('#status').html(respons.getData.status || '');
				$('#dynmic_row').empty().append(respons.getdatadetail);
				$('#error_message').hide();

			} 
  },
  error: function(xhr, status, error) {

	$('#error_message').show();
		$('#main').hide();
        jq('#error_message').text("No data found");
  }
        });

  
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
	   
	
	   
	$('#year').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
   var year = jq('#year').val();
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
   