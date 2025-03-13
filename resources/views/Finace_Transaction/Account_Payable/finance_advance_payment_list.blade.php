@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner"> 
 <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	 <div>     
			  Advance Payment List
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route('finance_advance_payment')}}"> 
	  <i  class="fa fa-plus fa-w-20 text-right">
	  </i> Add  Advance Payment</a>
	  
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
 
    
	  
       <div class="col-md-4"> 
		   <div class="position-relative form-group">
		      <label class="font-weight-bold ml-2" for="route" class="">Vender<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		         <select class="mb-2 form-control country1" name="supplier_id" id="supplier_id" required >  
                     <option value=""> </option>
                        @foreach($vender as $supplier_id_name)
                        <option value ="{{$supplier_id_name->id}}">{{$supplier_id_name->supplier_code}} - {{ucfirst($supplier_id_name->supplier_name)}}</option>
                        @endforeach  
			    </select>
	    	</div>       <!--position-relative form-group-->
		</div>
    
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
<div class="overflow-visible overflow-x-auto">

		<table class="table table-bordered data-table">
				<thead>
					<tr>
						<th style="min-width:auto;">Advance Payment Code</th>
						<th style="min-width:auto;"> Date</th>
						<th style="min-width:auto;">Vender</th>
						<th style="min-width:auto;">Paid By</th>
						<th style="min-width:auto;">Advance Amount</th>
						<th style="min-width:auto;">Status</th> 
						 <th style="min-width:auto;">Action</th> 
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
.data-table

{
width: 100% !important;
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
            url:"{{ URL('finance_advance_payment_list_ajax/') }}",
            type: 'GET',

            data: function (d){
				     d.fromdate = jq('#fromdate').val(),
				     d.todate = jq('#todate').val(),
				     d.supplier_id = jq('#supplier_id').val()
					  
					// alert(warehouse);
                  } 
        }, 
        "order": [0, 'desc'],
	 columns: [
            {data: 'fin_advance_paym_code', name: 'fin_advance_paym_code', "class" : "align_left"},
            {data: 'adv_date', name: 'adv_date', "class" : "align_left"},
			{data: 'supplier_name', name: 'supplier_name', "class" : "align_left"},
			{data: 'gl_name', name: 'gl_name', "class" : "align_left"},
            {data: 'adv_amount', name: 'adv_amount', "class" : "align_right"},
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
  title: ' Advance Payment List<a href="{{route("finance_advance_payment")}}" class="mb-2 mr-2 btn-square btn btn-outline-info"> <i class="fa fa-plus fa-w-20"></i> Add  Advance Payment</a>',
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
            url: "{{ URL('finance_advance_payment_list_ajax') }}", 
          }
  }, defaults: {
      type: 'string',
      width: 100,
      sortable: true
    },
columns: [{ 
          index: 'fin_advance_paym_code',
          width: 200,
          locked: true,
          title: 'Advance Payment Code',
           
         },
		 { 
          index: 'adv_date',
          width: 160,
          locked: true,
          title: ' Date',
           
         },
        {
          index: 'supplier_name',
          title: 'Vender',
          width: 250
           
        }, 
        {
          index: 'gl_name',
          width: 150,
		  
          title: 'Paid By'
        }, 
       {
          index: 'adv_amount',
          width:  150,
          title: 'Advance Amount',
          
        },
        {
            type: 'string',
			width: 100,
            title: 'Action',
            render: function(o){
              var data = o.id;
              
              o.value = [ '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="finance_advance_payment/' + o.id + '"><i class="fas fa-edit" aria-hidden="true"> Edit </i> </a> <a class="dropdown-item" href="finance_advance_payment_view/' + o.id + '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> </ul>  </div>'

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
		
		$('#supplier_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 
    var fromdate = jq('#fromdate').val();
    var todate = jq('#todate').val();

    

    $("#supplier_id").change(function(){
   var customer_id = jq('#supplier_id').val();
   
    $('#supplier_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	  $('#supplier_id')[0].sumo.reload();    
     
 });
    
  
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

