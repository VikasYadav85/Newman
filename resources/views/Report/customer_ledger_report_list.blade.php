@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
  <div class="app-main__inner">
    <div class="app-page-title">
      <div class="page-title-wrapper">
        <div class="page-title-heading">
         <br><br>
        <div>Customer Ledger  
        
        </div>
        </div>

   <div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
      <div class="page-title-actions"> 
       </div> 
        <div tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu dropdown-menu-right">
         <ul class="nav flex-column">
          <li class="nav-item">
           <a class="nav-link">
            <i class="nav-link-icon lnr-inbox"></i>
            <span>
	        Inbox
            </span>
           <div class="ml-auto badge badge-pill badge-secondary">86</div>
           </a>
          </li>
        <li class="nav-item">
       <a class="nav-link">
      <i class="nav-link-icon lnr-book"></i>
       <span>
	     Book
       </span>
      <div class="ml-auto badge badge-pill badge-danger">5</div>
      </a>
    </li>
	
    <li class="nav-item">
     <a class="nav-link">
      <i class="nav-link-icon lnr-picture"></i>
       <span>
	    Picture
       </span>
      </a>
    </li>
    <li class="nav-item">
     <a disabled class="nav-link disabled">
       <i class="nav-link-icon lnr-file-empty"></i>
        <span>
	     File Disabled
         </span>
     </a>
     </li>
    </ul>
    </div>
    </div>
    </div>       <!--page-title-actions-->
   </div>        <!--page-title-wrapper-->
  </div>  
  <!--app-page-title-->   
  <div class="main-card mb-3 card">
   <div class="card-body">	
    <div class="form-row">
		<div class="col-md-4" id="myDatepicker4">
		<label for="" class="font-weight-bold mb-2"> From Date</label>
			<input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
		</div>
	
		<div class="col-md-4" id="myDatepicker5">
		<label for="" class="font-weight-bold mb-2"> To Date</label>
		<input type="date" class="form-control" name="todate"  id="todate"  value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
		</div>
	
	
<!--        
     @if(count($get_distributor)>1)	
    
     <div class="col-md-4 distributer_div" style="">
       <div class="position-relative form-group"><label for="distributor" class="font-weight-bold mb-2">Distributor </label> 
        <select class="mb-2 form-control" name="distributor" id="distributor" > 
          <option value=""></option>  
          @foreach($get_distributor as $distributor)
           <option  value="{{$distributor->id}}" >{{ ucfirst($distributor->customer_code) }} - {{ ucfirst($distributor->customer_name) }}</option>	
          @endforeach
	     </select> 
	    </div>
     </div>
	 
	  @else
	 
	  <input  maxlength="120" readonly name="distributor" id="distributor"  type="hidden" class="form-control" value="{{isset($get_distributor [0]) ? $get_distributor[0] : ''}}" autocomplete="off" >
	   @endif   -->

     @if(count($warehouse)>1)
    <div class="col-md-4">
	   <label  class="font-weight-bold mb-2" for="warehouse" class="">Warehouse</label> 
      <select class="mb-2 form-control" name="warehouse" id="warehouse" >
       <option value=""></option> 
       <option value="{{$warehouseId}}">Select All</option> 
           @foreach($warehouse as $warehouse_data)
           <option  value="{{$warehouse_data->id}}" >{{ ucfirst($warehouse_data->warehouse_code) }} - {{ ucfirst($warehouse_data->warehouse_name) }}</option>	
          @endforeach
      </select>   
	  </div>   
	  @else 
	 
	  <input  maxlength="120" readonly name="warehouse" id="warehouse"  type="hidden" class="form-control" value="{{isset($warehouse [0]) ? $warehouse[0] : ''}}" autocomplete="off" >
	   @endif  

    <div class="col-md-4">
	  <label  class="font-weight-bold mb-2" for="customer_id" class="">Customer</label> 
      <select class="mb-2 form-control" name="customer_id" id="customer_id" >
      <option value=""></option> 
      </select>   
	</div>  
    </div>
 
    <div class="form-row">
      <div class="col-md-12 text-center"> 
      <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
      </div>	
    </div>	 
  <br><br> 

  <form id="" action="{{route('distributor_stock_export')}} " class=""  method="post">
    {{ csrf_field() }} 
      <input autocomplete="off" name="distributor1" id="distributor1" value="s" type="hidden">
	   <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
	   <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
      <input autocomplete="off" name="warehouse1" id="warehouse1" value="s" type="hidden">
        <input autocomplete="off" name="customer_id1" id="customer_id1" value="s" type="hidden">
      <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		    </form> 
  <div class="container " id="report_data">	
  </div> 
  <br> <br>  
   </div>       <!--card-body-->
  </div>        <!--main-card mb-3 card-->
</div>         <!--app-main__inner-->
			   
		@include('theme_layout/footer')	
			 
  <script>
     var jq = $.noConflict();
     jq(document).ready(function(){ 

      
		// $('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	  	$('#customer_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		   
     
    @if(count($warehouse)>=1)
      var all_warehouse = jq('#warehouse').val();
      
      get_warehoue_customer(all_warehouse);
	     @endif

	// 	$("#distributor").change(function(){
	//    	var get_distributor = jq('#distributor').val(); 
	// 	if(get_distributor==0){
	// 		var element= $(this).find('option:selected');
	// 		var get_distributors=element.attr("data-value");
	// 		all_get_distributor=get_distributors;
	// 	}else{
	// 		var get_distributor= jq('#distributor').val();
	// 		all_get_distributor=get_distributor;
	// 	}
	// 	 get_warehouse(all_get_distributor);
  //   // alert(all_get_distributor)
	//  });
	    
  
	//  function get_warehouse(get_distributor)
  //    {
  //     jq.ajax({
  //       url: "{{ URL('get_warehouse_ledger/') }}"+"/" +get_distributor,       
  //       type:"GET",
  //       success:function(respons)
  //       {
  //       if(respons)
  //       {
  //         jq('#warehouse').html(respons);
  //       //  jq('.distributer_div').hide();	
  //         $('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
  //         $('#warehouse')[0].sumo.reload();  
  //       }
  //     }
  //   });
  //   } 
	 $("#warehouse").change(function(){  
        var warehouse = jq('#warehouse').val(); 
      if(warehouse == 0)
      {
        var element = $(this).find('option:selected'); 
        var warehouse = element.attr("data-value"); 
        all_warehouse= warehouse; 
            
      } 
      else{
          var warehouse = jq('#warehouse').val(); 
          all_warehouse= warehouse;
      } 
	       get_warehoue_customer(all_warehouse);
     }); 
  
	  function get_warehoue_customer(all_warehouse)
    {
      jq.ajax({
        url: "{{ URL('get_warehoue_customer_ledgers/') }}"+"/" +all_warehouse,       
        type:"GET",
        success:function(respons)
        {
        if(respons)
        {
          jq('#customer_id').html(respons);
          $('#customer_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#customer_id')[0].sumo.reload();  
        }
      }
    });
    } 
	 
    $("#customer_id").change(function(){ 
	     var customer = jq('#customer_id').val();
    	 
   if(customer == 0)
        {

          var element = $(this).find('option:selected'); 
          var data = element.attr("data-value"); 
          all_customer = data;  
        } 
        else{ 
          all_customer = customer; 
        }  
     }); 
     
	jq("#submit").click(function(){ 
	 // var report_selection = jq('#report_selection').val();
	    var fromdate = jq('#fromdate').val();
      var todate = jq('#todate').val();
      // var get_distributors = jq('#distributor').val(); 
      var warehouse = jq('#warehouse').val();
      var customer = jq('#customer_id').val();
      

	  // if(get_distributors == 0)
    //   {
    //     var element = jq('#distributor').find('option:selected'); 
    //     var get_distributors_id = element.attr("data-value"); 
    //     var get_distributor= get_distributors_id; 
        
    //   }
    //   else
    //   {
    //     var get_distributor = get_distributors;
    //   } 
	  
	  if(warehouse == 0)
      {
        var element = jq('#warehouse').find('option:selected'); 
        var warehouse = element.attr("data-value"); 
        var all_warehouse= warehouse; 
        
      }
      else
      {
        var all_warehouse = warehouse;
      }

	  if(customer == 0)
      {
        var element = jq('#customer_id').find('option:selected'); 
        var customer = element.attr("data-value"); 
        var all_customer= customer; 
        
      }
      else
      {
        var all_customer = customer;
      } 
      
      // if(get_distributor=='' ||  get_distributor==null)
	    //    {
		  //       get_distributor = 's';
	    //    } 
         if(warehouse =='' ||  warehouse ==null)
	       {
		        all_warehouse ='s';
	       } 
		   
		    
         if(customer =='' ||  customer ==null)
	       {
		         all_customer ='s';
	       }

         
//  if(get_distributor == 's')
//       {
// 		     Swal.fire({

//           icon: 'error',
//           title: 'Select Distributor First',
//          })
//       }
	  
	  if(all_warehouse == 's')
      {
		     Swal.fire({
            icon: 'error',
            title: 'Select Warehouse First',
         })
      }
 
	 else if(all_customer == 's')
      {
		    Swal.fire({
           icon: 'error',
           title: 'Select Customer First',
         })
      }
	 
      else{
	      jq('#fromdate1').val(fromdate);
        jq('#todate1').val(todate);
	      // jq('#distributor1').val(get_distributor);
	      jq('#warehouse1').val(all_warehouse);
	      jq('#customer_id1').val(all_customer);
    
        all_customer_ledger_report(warehouse,customer,fromdate,todate); 
       
       } 
     }); 

      
 
 
    function all_customer_ledger_report(warehouse,customer,fromdate,todate)
    	{
	          jq.ajax({
              url: "{{ URL('all_customer_ledger_report/') }}"+"/"+warehouse+'/'+fromdate+'/'+todate,
              type:"POST",
              data:{"_token": "{{ csrf_token() }}",
              customer:customer},
              success:function(respons) 
               {
                console.log(respons);
              if(respons){ 
                var data = jQuery.parseJSON(respons); 
                $('#report_data').html(data.html);
                var  no_data= jq('#no_data').text();	
              if(no_data)
                  jq('#export').hide();
                else
                  jq('#export').show(); 			
                }  
              
                }
            });
      } 

  
      });


	
</script>
   


    			