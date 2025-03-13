@include('theme_layout/header')
@include('theme_layout/nav')
 		
   <style>
div.1 {
  
  width: 100px;
  
}
 
</style>
<div class="app-main__outer">
 <div class="app-main__inner">
      
	
 <div class="app-page-title">
        <div class="page-title-wrapper">
        <div class="page-title-heading"> 
        <div>  
        Counter Sales List
        </div> 
        </div>
        <div class="page-title-actions"> 
        <div class="d-inline-block dropdown">
        <a href="{{route('counter_sales')}}" class="mt-3 btn btn-primary btn-lg">Add Counter Sales</a> 
        </div>
        </div>  
        </div>
  </div> 
       @if(Session::has('successMessage')) 
		  <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
		 @endif
		 
		 	
  <div class="main-card mb-3 card">
   <div class="card-body">
    
   
<!-- date filte-->

<div class="form-row"> 
     <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
	 
	  <label for="select_warehouse" class="font-weight-bold mb-2"> From Date</label>
	  <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	 
	 </div>
	       <!--"col-md-6  date position-relative form-group"-->

	 
	 <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
	 
	 <label for="select_warehouse" class="font-weight-bold mb-2"> To Date</label>
	 <input type="date" class="form-control" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	
	</div>    <!--col-md-6  date position-relative form-group-->
	 
	 @if($login_details['role']==1)
		 
	    @if(count($warehouse)>1)
			<div class="col-md-4" >
			  <div class="position-relative form-group">
			   <label for="select_warehouse" class="font-weight-bold mb-2">Warehouse</label>
			   <select class="mb-2 form-control" name="warehouse" id="warehouse_stock1" >
				   @if(isset($_GET['warehouse']))

					@foreach($warehouse as $warehouse_name)
					<option value=""> </option>
					<option {{$_GET['warehouse'] == $warehouse_name->id ? 'selected' : '' }} value="{{$warehouse_name->id}}">{{$warehouse_name->warehouse_code}} - {{$warehouse_name->warehouse_name}}</option>
				   @endforeach
				   @else
			        <option value=""> </option>
				  @foreach($warehouse as $warehouse_name)
			         <option value="{{$warehouse_name->id}}">{{$warehouse_name->warehouse_code}} - {{$warehouse_name->warehouse_name}}</option>
				   @endforeach
				   @endif	
			   </select>
			   
			  </div>      <!--position-relative form-group-->
	       </div> 
		   
		     
	   @endif
   @else   
	  <div class="col-md-4" >
	  <div class="position-relative form-group">
	   <label for="select_warehouse" class="font-weight-bold mb-2">Warehouse</label>
	   <select class="mb-2 form-control" name="warehouse" id="warehouse_stock1" >
		       <option value=""> </option>
		      @foreach($warehouse as $warehouse_name)
	            <option value="{{$warehouse_name->id}}">{{$warehouse_name->warehouse_code}} - {{$warehouse_name->warehouse_name}}</option>
		      @endforeach
		   
	   </select>
	   
	  </div>      <!--position-relative form-group-->
	 </div> 
	 
   @endif	 
    </div>      <!--form-row-->
	
	 
		
	 <div class="form-row">
	     <div class="col-md-12 text-center">
		  <button id="submit" class="btn btn-primary mr-2 mb-2 block-element-btn-example">
                                                    Filter</button> 
		 <div id="filter_loder" style="display:none;width:70px;height:80px;border:0px solid black;position:absolute;top:40%;left:40%;padding:3px;"><img src='https://www.w3schools.com/jquery/demo_wait.gif' width="64" height="64" />
		 </div>  
		 </div>  
	    </div>  <!--form-row-->								 
    
            <br>
	

	{{--   <div style="height:calc(100% - 20px);padding:10px;">
          <div id="container" style="height: 100%;"></div>
        </div>   --}}
 <br>
<div class="overflow-visible overflow-x-auto">

        <table style="width:100%;" class="table table-bordered data-table" >
		<thead>
			<tr>
			   <th style="width:150px;">Counter Sales Number</th>
			   <th style="width:140px;">Date</th>
			   <th style="width:90px;">Warehouse</th> 
			   <th style="width:130px;">Customer</th> 
			   <th style="width:250px;">Remark</th>  
			   <th style="width:160px;">Invoice Total</th>
               <th style="width:50px;">Status</th>  
               <th style="width:90px;">Collection Status</th>  
			   <th>Action</th> 
						
				</tr> 
				</thead> 
				<tbody>
				</tbody>
           </table>
</div>
		  
	
         </div>      <!--card-body-->
  </div>       <!--main-card mb-3 card-->
 </div>      <!--app-main__inner-->   
 <!--start reson-->
	   				
		 <div class="modal fade mt-5 overflow-x-auto"  id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true"  >
       <div class="modal-dialog mt-5 "  role="document">
        <div class="modal-content " style="width: 156%" >
         <div class="modal-header">
          
          <h5 class="modal-title" id="exampleModalLabel">Collection</h5>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
         
		 </div>      <!--modal-header-->
		 
		 <div class="modal-body " id=""> 
									   <!--start region form-->
                                
		  <div class="container " id="region_body_id">
		  
		  <form id="form_return" class="" onsubmit="return checkForm(this);"  method="post">
		 {{ csrf_field() }}
			 <input type="hidden" value="{{request()->route('id')}}" id="counter_sales_id" name="counter_sales_id">
		  <section>  
	<div class="" >
       <table class="table table-bordered" id="myTable">
        <thead>
		 <tr>
		 <th style="min-width:200px; text-align: center;">Payment Gl</th>
		   <th style="min-width: 150px; text-align: center;">Amount</th> 
			<th > </th>
		 </tr>
		</thead>
				
		<tbody id="dynmic_row">
		 <tr id="row_0">
		  	<td style="width: 60%;" id="mitem_0" > 
			 <select class="form-control payment_gl" id="payment_gl_0" name="payment_gl" required>
			<option value=""> </option>
			@foreach($payment_gl as $payment_gl)
			<option class="form-control" value="{{$payment_gl->id}}">{{$payment_gl->gl_code}}-{{$payment_gl->gl_name}}</option>
			@endforeach
			</select> 
			</td> 
			<td id="uitem_0" style="width: 60%;">
			 <input id="amount_0" name="amount"  type="text" value="" class="form-control amount" required>	
			</td> 
			<td> 
			<button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,0)"><i class="fa fa-trash" aria-hidden="true" ></i></button>
			</td> 
		 </tr>
		</tbody>
       </table>
			
			<td>
			<button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			<i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
			</td>
	  </div>       <!--panel panel-footer-->
		</section>
		 <input id="row_amount_total" name=""  type="hidden" value="0" class="form-control">	
		 <input id="remaining_collection" name=""  type="hidden" value="0" class="form-control">	
		  <input id="counter_amount_total" name=""  type="hidden" value="0" class="form-control " >	
		 
		 <table class="table  table-bordered float-right" style="width: 40%;">   
		 
        <tr>
            <td  class="bg-faded" style=" background-color: #dfe2e8;">
			 <strong class="float-left">Amount Total: </strong>
			</td>
            <td id="" class="font-weight-bold" style="width: 40%;">  
			 <span  class="font-weight-bold ml-1 float-right " id="amount_id">0.00</span>
			</td> 
        </tr> 
		 <tr>
            <td  class="bg-faded" style=" background-color: #dfe2e8;">
			 <strong class="float-left">Row Wise Total: </strong>
			</td>
            <td id="" class="font-weight-bold" style="width: 40%;">  
			 <span  class="font-weight-bold ml-1 float-right " id="total_row_amount">0.00</span>
			</td> 
        </tr> 
		       
       </table>
		   <!--form-row--> 			
		   
		  </form>	
		  <div class="form-row">
            <div class="col-md-5"></div>  
			
		   </div>      <!--form-row-->
		  </div>	       <!--container-->
              <button type="button" id="submit1" class="mt-3 btn btn-primary btn-lg" style="margin-left: 48%;">Collect</button>     <!--end  region form-->   										 
         </div>      <!--modal-body-->
        </div>      <!--modal-content-->
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5-->
           
			<!--end reson -->   
      

@include('theme_layout/footer')
</div>	<!--app-main__outer-->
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
		
    ordering: true,
	order: [
            [1, 'desc'] // column index 1 (invoice_date) in descending order
        ],
          ajax:{
              url:"{{ URL('counter_sales_ajax_list') }}",
              type: 'GET',
			  
              data: function (d){
                d.fromdate = jq('#fromdate').val(),
                d.todate = jq('#todate').val(),
                d.warehouse = jq('#warehouse_stock1').val()
              }
          },
    columns: [
              {data: 'counter_sales_code', name: 'counter_sales_code', "class" : "align_left"},
              {data: 'invoice_date', name: 'invoice_date', "class" : "align_left"},
              {data: 'warehouse_id', name: 'warehouse_id', "class" : "align_left"},
              {data: 'customer_name', name: 'customer_name', "class" : "align_left"},
              {data: 'remark', name: 'remark',"class" :"align_right"}, 
              {data: 'invoice_total', name: 'invoice_total',"class" :"align_right"},
              {data: 'status', name: 'status',"class" :"align_right"},
              {data: 'collection_status', name: 'collection_status',"class" :"align_right"},
              {data: 'action', name: 'action'},
      ],
	  createdRow: function (row, data, dataIndex) {
			// Get the value of the 'status' column
			var status = data.status;
			var collection_status = data.collection_status;

			// Add a class based on the 'status' value
			if (status === 'Pending') {
			$('td:eq(6)', row).addClass('text-danger');
			} else if (status === 'Collected') {
			$('td:eq(6)', row).addClass('text-success');
			}
			else if (status === 'Approved') {
			$('td:eq(6)', row).addClass('');
			}
 
			if (collection_status === 'Pending') {
			$('td:eq(7)', row).addClass('text-danger');
			} else if (collection_status === 'Paid') {
			$('td:eq(7)', row).addClass('text-success');
			}
			else if (collection_status === 'Partial') {
			$('td:eq(7)', row).addClass('text-warning');
			}
    
     },
      });

    $("#submit").on('click', function () {
    table.draw();
    });

    });
 
	jq(document).ready(function() {
		
    
		function formatNumber(number, decimalPlaces) {
		return number.toFixed(decimalPlaces).replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1,");
		}

	jq(document).on("click",".collec-button",function() {
		
         $counter_value = 0;
        var counter_data = $(this).data('id');

	
		var split_info=counter_data.split("-");
		var counter_id=split_info[0];
		var counter_value=split_info[1];
		   var formattedNu = Number(counter_value);
           const formattedNum = Number(counter_value).toLocaleString(
           //   var formattedNum = counter_value.toLocaleString(
                     undefined, 
                     { minimumFractionDigits: 2 }
                      );
                   document.getElementById("amount_id").innerHTML  = formattedNum; 
				   document.getElementById("counter_amount_total").value  = formattedNu; 
				   document.getElementById("counter_sales_id").value  = counter_id; 

          }); 
 
		      var row_amount_total12 = jq('#row_amount_total').val();
             if(row_amount_total12==0)
			 {
                $("#submit1").attr("disabled", true);
			 }else{
				 

				$("#submit1").prop('disabled',false);

			 }

		$("#submit1").click(function(){  
				const final_gl_id=[];
				const final_amount=[];  

			  var row_amount_total = jq('#row_amount_total').val();
			  var counter_amount_total = jq('#counter_amount_total').val();
			  var remaining_collection = jq('#remaining_collection').val();
			  var counter_value = jq('#count_id').val();
			   
             if(parseFloat(counter_amount_total) >= parseFloat(row_amount_total))
			  {  
                   
				var counter_id=$('#counter_sales_id').val();
				 
				$.each($(".payment_gl"), function() {
				    final_gl_id.push($(this).val()); 
				}); 
 
				$.each($(".amount"), function() {
					final_amount.push($(this).val()); 
				});
   
				let formData = new FormData(); 
					 
				formData.append("counter_sales_id", counter_id);  
				formData.append("payment_gl", final_gl_id); 
				formData.append("amount", final_amount); 
				formData.append("row_amount_total", row_amount_total); 
				formData.append("counter_amount_total", counter_amount_total); 
				formData.append("remaining_collection", remaining_collection); 
			  
						$.ajaxSetup({
						headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
						}
						});

						$.ajax({
						url:"{{route('counter_invoice_value')}}",    
						data: formData,
						processData: false,
						contentType: false,
						type: 'POST',

						success: function (responce) { 
						if(responce.status==true){
							Swal.fire({ 
							icon: 'success',
							title: ''+responce.message,
							showConfirmButton: false,
							timer: 1000
							}); 

							setTimeout(function(){
								location.replace("{{ URL('counter_sales_list/') }}");

						}, 1000);
							
							}
							else{
							
							Swal.fire({
							icon: 'error',
							title: ''+responce.message,
							showCancelButton: false,
							confirmButtonText: 'Ok'
							}) 
							
						}

						}

						});
			     
				}
			  else
			   { 
					$('#payment_id').attr("required", true); 
					Swal.fire({
					icon: 'error',
					title: 'Amount total and row wise amount not same',
					showCancelButton: false,
					confirmButtonText: 'Ok'
					}); 
				
        	   }
				return false;

				}); 

		jq('tbody').delegate('.amount','keyup',function(){
		  
				var tr=jq(this).parent().parent();
				var price_row=tr.find('.amount').val();
				var payment_gl123=tr.find('.payment_gl').val();
				var value=tr.find('.rowm').val();
				var dtotal=0; 
				 
				if(payment_gl123=='')
				 {
					Swal.fire({
					icon: 'error',
					title: 'Select Payment Gl',
					showCancelButton: false,
					confirmButtonText: 'Ok'
					}); 
				 }

		     calculate();   
			 $("#submit1").prop('disabled',false);
 
    }); 
	


 var i=0;
 jq('.addRow').on('click',function(){
		i++;
        addRow(i);
    });

	   function addRow(value)
    {   
        var tr='<tr id="row_'+value+'">'+
        '<td style="width: 15%;" id="mitem_"><select type="text" id="payment_gl_'+value+'"  name="payment_gl[]" class="form-control payment_gl" required=""></td>'+
		
        '<td id="uitem_'+value+'" style="width: 10%;"><input type="text" id="amount_'+value+'" name="amount[]" class="form-control amount"></td>'+ 
        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';

		jq('#dynmic_row').append(tr); 
			get_payment_gl(value);
		$('#payment_gl_'+value+'').change(function(){
			var element = $(this).find('option:selected'); 
	    	var payment_gl = element.attr("payment_gl");
			$('#glname_'+value+'').text(payment_gl);
		
		});
    }

});
	function get_payment_gl(value){
			   jq.ajax({
						url: "{{ URL('get_payment_gl_collection_add_row_counter') }}",
						type:"GET",

						 success:function(respons){
						  if(respons)
							{
								jq('#payment_gl_'+value+'').html(respons);
								$('#payment_gl_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
								$('#payment_gl_'+value+'')[0].sumo.reload(); 
							}
		                 }
		              });
	    	   }


			   <!--total calculation-->
		function calculate(){ 
			var famount_total=0; 
		
        	   <!-- spare total-->
		    	   setTimeout(function(){                        
                   jq('.amount').each(function() {
                   var amount_totals=jq(this).val()-0;
			       famount_total+=amount_totals;			 
                     });  
					  var amount_value = famount_total.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                      );
                   document.getElementById("total_row_amount").innerHTML  = amount_value;
			       document.getElementById("row_amount_total").value  = famount_total;

			       var counter_amount_total = jq('#counter_amount_total').val();

			       document.getElementById("remaining_collection").value  = (counter_amount_total)-(famount_total);
                }, 200);  

           } 	


  function deleteRow(r,row) {  
        if(row==0){
           Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
             }
		    else{
       var i = r.parentNode.parentNode.rowIndex;
       document.getElementById("myTable").deleteRow(i); 
	  calculate();  
		}
}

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
			
		@endif
	   
	    $('#warehouse_stock1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	    $('#payment_gl_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

	   
	         var fromdate = jq('#fromdate').val();
			 var todate = jq('#todate').val();
		
			 //alert(fromdate);
          //  get_datefilter(fromdate,todate);
		jq("#warehouse_stock1").change(function(){
             var warehouse = jq('#warehouse_stock1').val();
            get_route(warehouse);

        });
		   <!--get_material_price-->
	 function get_route(warehouse) {
			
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
	

   });
</script>			
    			