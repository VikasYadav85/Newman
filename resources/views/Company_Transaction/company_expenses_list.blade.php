@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner"> 
 <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	 <div>     
			  Administration Expenses List
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route('company_expenses')}}"> 
	  <i  class="fa fa-plus fa-w-20 text-right">
	  </i> Add  Administration Expenses</a>
	  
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
        <label for="select_warehouse" class="font-weight-bold mb-2"> From Date</label>
        <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
       </div>
         
       <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
        <label for="select_warehouse" class="font-weight-bold mb-2"> To Date</label>
        <input type="date" class="form-control" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
       </div>
 
     @if(count($distibutor)>1)
	  
       <div class="col-md-4"> 
		   <div class="position-relative form-group">
		      <label class="font-weight-bold ml-2" for="route" class="">Customer<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		         <select class="mb-2 form-control country1" name="distributor" id="distributor" required >  
                     <option value=""> </option>
                        @foreach($distibutor as $distributor_name)
                        <option value ="{{$distributor_name->id}}">{{$distributor_name->customer_code}} - {{ucfirst($distributor_name->customer_name)}}</option>
                        @endforeach  
			    </select>
	    	</div>       <!--position-relative form-group-->
		</div>
     @else 
	     <input  maxlength="120" readonly name="distributor" id="distributor"  type="hidden" class="form-control" value="{{isset($distibutor[0]->id) ? $distibutor[0]->id : ''}}" autocomplete="off" required>
       @endif
       @if(count($distibutor)>0) 
	     <div class="col-md-4" >
		<div class="position-relative form-group">
		 <label for="select_warehouse" class="font-weight-bold mb-2">Warehouse</label> 
		 <select class="mb-2 form-control" name="warehouse" id="warehouse_id">
		 </select>
		</div>	<!--position-relative form-group-->
	   </div>
     @endif
      </div> 	<!--form row-->
	  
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
		<table class="table table-bordered data-table">
				<thead>
					<tr>
						<th style="min-width:110px;">Exp Code</th>
						<th style="min-width:100px;">Exp Date</th>
						<th style="min-width:130px;">Exp Type</th>
						<th style="min-width:220px;">Warehouse</th>
						<th style="min-width:140px;">Amount</th>
						<th style="min-width:90px;">Status</th> 
						 <th style="min-width:60px;">Action</th> 
					</tr>
				 </thead>
				 <tbody>
				</tbody>
           </table>
       	
		<br>
	</div>       <!--card-body-->
	
   </div>        <!--main-card mb-3 card-->
  
  </div>       <!--app-main__inner-->
  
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
            url:"{{ URL('company_expenses_list_ajax/') }}",
            type: 'GET',

            data: function (d){
				     d.fromdate = jq('#fromdate').val(),
				     d.todate = jq('#todate').val(), 
					 d.warehouse_id = jq('#warehouse_id').val() 
					// alert(warehouse);
                  } 
        }, 
        order: [[ 0 , "desc" ]],
	 columns: [
            {data: 'expense_no', name: 'expense_no', "class" : "align_left"},
            {data: 'expense_date', name: 'expense_date', "class" : "align_left"},
			{data: 'expense_name', name: 'expense_name', "class" : "align_left"},
			{data: 'warehouse_name', name: 'warehouse_name', "class" : "align_left"},
            {data: 'expense_amount', name: 'expense_amount', "class" : "align_right"},
            {data: 'status', name: 'status', "class" : "align_left"},
           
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

  
</script>

    <style>
	 .addbtn{
		 margin-right: 14% !important; 
	 }
	 </style>

<script>

var grid = new Fancy.Grid({
  
  renderTo: document.querySelector('#container'),
  paging: true,
  title: ' Administration Expenses List<a href="{{route("company_expenses")}}" class="mb-2 mr-2 btn-square btn btn-outline-info"> <i class="fa fa-plus fa-w-20"></i> Add  Administration Expenses</a>',
  renderTo: 'container',
  
  height: 500,
  trackOver: true,
   
tbar: [{
      type: 'search',
      width: 350,
      emptyText: 'Search',
      paramsMenu: false,
      paramsText: 'Parameters'
    }],
cellTrackOver: true, 

  paging: {
    pageSize: 20,
    pageSizeData: [5,10,20,50]
  },
  data: {
        remoteSort: true,
        remoteFilter: true,
        remotePage: true,
          proxy: { 
            url: "{{ URL('company_expenses_list_ajax') }}", 
          }
  }, defaults: {
      type: 'string',
      width: 100,
      sortable: true
    },
columns: [{ 
          index: 'expense_no',
          width: 120,
          locked: true,
          title: 'Exp Code',
           
         },
		 { 
          index: 'expense_date',
          width: 120,
          locked: true,
          title: 'Exp Date',
           
         },
        {
          index: 'expense_name',
          title: 'Exp Type',
          width: 220
           
        }, 
        {
          index: 'warehouse_name',
          width: 280,
		  
          title: 'Warehouse'
        }, 
       {
          index: 'expense_amount',
          width:  150,
          title: 'Amount',
          
        },
        {
            type: 'string',
			width: 100,
            title: 'Action',
            render: function(o){
              var data = o.id;
              
              o.value = [ '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="company_expenses/' + o.id + '"><i class="fas fa-edit" aria-hidden="true"> Edit </i> </a> <a class="dropdown-item" href="company_expenses_view/' + o.id + '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> </ul>  </div>'

            ].join('');
              
            return o;
            },
            flex: 1
      } 
     
    ]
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
		
		$('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 
    var fromdate = jq('#fromdate').val();
    var todate = jq('#todate').val();

    @if(count($distibutor)<=1)
      var customer_id = jq('#distributor').val();
      var url_warehouse=0;
   get_warehouse(customer_id,url_warehouse);
        @endif

    $("#distributor").change(function(){
   var customer_id = jq('#distributor').val();
   
    $('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	  $('#distributor')[0].sumo.reload();    
     var url_warehouse=0;
     get_warehouse(customer_id,url_warehouse);
 });
    
  <!--get_material_price-->
 function get_warehouse(warehouse,url_warehouse)
{
	
    jq.ajax({
    url: "{{ URL('get_warehousename_filter_expense')}}"+"/" +warehouse+"/"+url_warehouse,      
    type:"GET",
    success:function(respons)
    {
           jq('#warehouse_id').html(respons);
		   $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		   $('#warehouse_id')[0].sumo.reload();  
        
    }
   });
 }
   
  function get_datefilter(fromdate,todate)
   {
      jq.ajax({
      url: "{{ URL('salesman_invoice_list/') }}",       
      type:"GET",
      data:{fromdate:fromdate,
      todate:todate
   },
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

