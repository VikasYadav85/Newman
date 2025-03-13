@include('theme_layout/header')
@include('theme_layout/nav')
                 
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title custom_list">
    </div>  <!--app-page-title-->

    <div class="app-page-title" >
      <div class="page-title-wrapper">
       <div class="page-title-heading">
        
      <div > 
        Advance Payment List
        </div>
       </div>     <!--page-title-heading-->
                               
     <div class="page-title-actions" > 
        <div class="d-inline-block dropdown">
       <a href="{{route("advance_payment")}}" class="mt-3 btn btn-primary btn-lg text-white"> 
        <i class="fa-w-10 text-white">
        </i> Add Advance Payment</a>
        </div>
       </div>      <!--page-title-actions-->
      </div>        <!--page-title-wrapper-->
     </div>       <!--app-page-title--> 

	<div class="main-card mb-3 card">
     <div class="card-body">
	    @if(Session::has('successMessage')) 
		  <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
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
		  
            @if(count($distibutor)>0)
            <div class="col-md-4 distributer_div" style="display:none;">
            <div class="position-relative form-group">
              <label for="select_warehouse" class="font-weight-bold mb-2">Customer</label> 
                <select class="mb-2 form-control" name="customer" id="customer_id">
                @if(isset($_GET['customer']))
                    @foreach($distibutor as $distibutor_name)
                      <option value=""> </option>
                        <option {{$_GET['customer'] == $distibutor_name->id ? 'selected' : '' }} value="{{$distibutor_name->id}}">{{$distibutor_name->customer_code}} - {{$distibutor_name->customer_name}}</option>
                    @endforeach
                      @else
                      <option value=""> </option>
                        @foreach($distibutor as $distibutor_name)
                          <option value="{{$distibutor_name->id}}">{{$distibutor_name->customer_code}} - {{$distibutor_name->customer_name}}</option>
                        @endforeach
                        @endif
                   </select>  
            </div>
            </div>
             
            @else
            <div class="col-md-4" >
            <div class="position-relative form-group">
              <label for="select_warehouse" class="font-weight-bold mb-2">Customer</label> 
                <select class="mb-2 form-control" name="customer" id="customer_id">
                  @if(isset($_GET['customer']))
                    @foreach($distibutor as $distibutor_name)
                      <option value=""> </option>
                        <option {{$_GET['customer'] == $distibutor_name->id ? 'selected' : '' }} value="{{$distibutor_name->id}}">{{$distibutor_name->customer_code}} - {{$distibutor_name->customer_name}}</option>
                    @endforeach
                      @else
                      <option value=""> </option>
                        @foreach($distibutor as $distibutor_name)
                          <option value="{{$distibutor_name->id}}">{{$distibutor_name->customer_code}} - {{$distibutor_name->customer_name}}</option>
                        @endforeach
                  @endif
                </select>
            </div>
            </div>
            @endif
		   </div>   <!-- end row-->  
		
        	
		
          <div class="form-row">
            <div class="col-md-12 text-center">
              <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
            </div>             
          </div>  <!--form row-->	
        <br><br>    <!--end form-->     
      
        <div class="overflow-visible overflow-x-auto">

        <table class="table table-bordered data-table" style="width:100% !important">
          <thead>
            <tr>
              <th style="width:100px;">Receipt No</th>
              <th style="width:150px;">Date</th>
              <th style="width:250px;">Distributor</th>
              <th style="width:250px;">Request Amount</th>
              <th style="width:250px;">Action</th>
             </tr>
           </thead>
           <tbody>  
          </tbody>
             </table>


     </div> <!--card body-->
     </div> <!--card body-->
   </div>  <!--main-card mb-3 card-->
  </div>   <!--app-main__inner-->
@include('theme_layout/footer')
  </div> <!--app-main__outer-->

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
              url:"{{ URL('advance_payment_list_ajax/') }}",
              type: 'GET',
  
              data: function (d){
               
              d.customer = jq('#customer_id').val(),
              d.fromdate = jq('#fromdate').val(),
              d.todate = jq('#todate').val()
             
                    }
          },
      
     columns: [
              {data: 'receipt_no', name: 'receipt_no', "class" : "align_left"},
              {data: 'created_at', name: 'created_at', "class" : "align_left"},
              {data: 'customer_name', name: 'customer_name', "class" : "align_left"},
              {data: 'total_amt', name: 'total_amt', "class" : "align_right"},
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
  $('#customer_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
@if(Session::has('successMessage'))
var toster=jq('#toster_id').val();
if(toster!=''){
	Swal.fire({
	  
	  icon: 'success',
	  title: ''+toster,
	  showConfirmButton: false,
	  timer: 2500
		})
	}
	
	 {{ Session::forget('successMessage') }}
	
@endif

       @if(count($distibutor)<=1)
          var customer=jq("#customer_id").val();
         
			    jq(".distributer_div").hide();
		    @endif
        @if(count($distibutor)>=2)
        var customer=jq("#customer_id").val();
        
			    jq(".distributer_div").show();
		    @endif

});

</script>
  