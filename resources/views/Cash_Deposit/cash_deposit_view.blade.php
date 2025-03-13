  @include('theme_layout/header')
@include('theme_layout/nav') 
	@php
	$row1 = date("d M Y g:i A", strtotime($get_data->load_date));
	$row2 = date("d M Y g:i A", strtotime($get_data->created_at));
	@endphp
	 
<div class="app-main__outer"  class="modal fade mt-5"  id="myModal_cash" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper"> 
    <div class="page-title-heading">
     
	 <div>
	 Cash Deposit
	 </div>      
	</div>      <!--page-title-heading-->

	<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	 
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	  
	  
	   @if($get_data->status=="pending") 
	   
      <div class="dropdown d-inline-block">
         <button style="margin: 24px 0px 0px 5px;
          padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
           <div style="margin: 0 0px 0px -260px;" tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu-lg dropdown-menu">
             <div class="dropdown-menu-header bg-primary">
                   <div class="dropdown-menu-header-inner bg-primary ">
                    <div class="menu-header-image" style="background-image: url('assets/images/dropdown-header/city2.jpg');"></div>
                    <div class="menu-header-content"><h5 class="menu-header-title">Stock Action</h5></div>
                   </div>
              </div>
               <div class="grid-menu grid-menu-3col">
                <div class="no-gutters row">
                  <div class="col-sm-6 col-xl-4">
				  
                   <button  onclick="return checkForm({{$get_data->id}});" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</button>
				   
                   </div>
				   
				   <div class="col-sm-6 col-xl-4">
                    <button id="modified" class="btn-icon-vertical btn-transition btn btn-outline-warning"><i class="pe-7s-edit btn-icon-wrapper"> </i>Modify</button>
                  </div>
				  
                   <div class="col-sm-6 col-xl-4">
                    <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Cancel </button>
                   </div>
                </div>
              </div>
          </div>
      </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right-->
	    <!--dropdown float-right-->
				
       @endif
	  
	 </div>      <!--d-inline-block dropdown-->
	</div> 		      <!--page-title-actions-->				
   </div>      <!--page-title-wrapper-->
  </div>       <!--app-page-title-->
					
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	    <!--start-->   
      	
 <!--start reson-->					
	  <div class="modal fade mt-5"  id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
       <div class="modal-dialog mt-5 "  role="document">
        <div class="modal-content " >
         <div class="modal-header"> 
          <h5 class="modal-title" id="exampleModalLabel">Reason</h5>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button> 
		 </div>      <!--modal-header-->
		 
		 <div class="modal-body" id=""> 
									   <!--start region form-->
                                
		  <div class="container" id="region_body_id">
		  
		  <form id="" class="" action="{{ route('get_cancel_load') }}" method="post">
			{{ csrf_field() }}
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value="{{request()->route('id')}}" id="load_id" name="load_id">
			  <label for="region_name" class="ml-2 font-weight-bold">Write Reason For Cancelation</label>
			  <Textarea maxlength="120" required name="region_name" id="reson_name" placeholder="" type="text" value="" class="form-control"></Textarea>
			  
			 </div>      <!--position-relative form-group-->
            </div>      <!--col-md-12-->
           </div> 
       	   
		   <!--form-row-->
		   								
		   <div class="form-row">
            <div class="col-md-5"></div> 
			
			<button href=" " id="submit"  data-toggle="modal" data-target="#myModal" class="mt-3 btn btn-primary btn-lg">Save</button>
										 
			<div class="col-md-0.5"></div>
			
			<a href=" " class="mt-3 btn btn-danger  btn-lg">Cancel</a>
			
		   </div>      <!--form-row-->
		  </form>	
		  </div>	       <!--container-->
                  <!--end  region form-->   										 
         </div>      <!--modal-body-->
        </div>      <!--modal-content-->
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5-->
                   
			<!--end reson -->				   
			<!--end-->                       
	  <div class="form-group row"> 
	   <div class="col-md-4">
		<div class="position-relative form-group">
		 
		  <label for="" class="ml-2 font-weight-bold">Route </label>
		   <input maxlength="10" name="route_name" id="route_name" placeholder="" type="text" value="{{ $get_data->route_code}} - {{ $get_data->route_name}}" readonly="readonly" class="form-control" >
		  <input value="{{$get_data->route_id}}" id="route_id" type="hidden" name="route_id" class="form-control " autocomplete="off">
										
		</div>		      <!--position-relative form-group-->									
	   </div>	      <!--col-md-6-->										
                                              	 
	   <div class="col-md-4">
		<div class="position-relative form-group">
	 
		   <label for="" class="ml-2 font-weight-bold">Salesman </label>
		  <input maxlength="10" name="salesman_name" id="salesman_name" placeholder="" type="text" value="{{$get_data->salesman_code}} - {{ucfirst($get_data->salesman_name)}}" readonly="readonly" class="form-control" >
		  <input value="{{$get_data->warehouse_id}}" id="warehouse_id" type="hidden" name="warehaouse_id" class="form-control " autocomplete="off">
	    								
	    </div>		      <!--position-relative form-group-->									
	   </div>		      <!--col-md-6-->									
      @if($get_data->status=="approved")
	    <div class="col-md-4">
		<div class="position-relative form-group">
		  
		<label for="" class="ml-2 font-weight-bold">Approved Date</label>
		 
		   <input maxlength="10" name="load_date" id="load_date" placeholder="" type="text" value="{{$row1}}" readonly="readonly" class="form-control"> 
		  
	    </div>      <!--position-relative form-group-->
       </div>      <!--col-md-6-->  
	   @endif
	   
	   
	   <div class="col-md-4">
		<div class="position-relative form-group">
		  
		<label for="" class="ml-2 font-weight-bold">Load Date</label>
		 
		   <input maxlength="10" name="load_date" id="load_date" placeholder="" type="text" value="{{$row2}}" readonly="readonly" class="form-control"> 
		  
	    </div>      <!--position-relative form-group-->
       </div> 
      </div>      <!--form-group row-->
	    @if($get_data->sign!='')
	  <div class="form-group row"> 
		 <div class="col-md-4">
		<div class="position-relative form-group">
		
		<label for="" class="ml-2 font-weight-bold">Signature</label> 
	        <a href="{{asset('public/images/salesmanload_sign/'.($get_data->sign))}}" data-lightbox="mygallery">
			<img src="{{asset('public/images/salesmanload_sign/'.($get_data->sign))}}" height="50px;" width="50px;" /></a>
                 
	    </div>      <!--position-relative form-group-->   
       </div> 	
</div>      <!--form-group row-->
  
 @endif  

			
	  <div class="mb-5" >
	   <h5><p class="font-weight-bold float-right">Stock Request No:#{{$get_data->load_number}}</bold></p></h5>
	  </div>  
<!--  add row -->
		<section>             
      <div class="panel panel-footer" >
   <!--current table-->
   <div class="panel panel-footer" style="    overflow-x: auto; width: 100%;" >	
	   <table class="table table-bordered" id="myTable">
		<thead>
		 <tr>
		  <th style="min-width:150px; text-align: left;">Material Code</th>
		  <th style="min-width:280px; text-align: left;">Material Name</th>
		  <th style="min-width:150px; text-align: left;">UOM</th>
		  <th style="min-width:120px; text-align: right;">Qty</th>
		  <th style="min-width:150px; text-align: right;">Unit Price</th>
		  <th style="min-width:180px; text-align: right;">Total</th>
		 </tr>
		</thead>
							
		<tbody id="dynmic_row">	  
		  
		  @foreach($get_data_details as $key=> $details)

		   	<?php 
					// checking availble stock
					$stock_check = DB::table('tbl_warehouse_stock') ->select(DB::raw('sum(tbl_warehouse_stock.qty) as stock_total'))->where('warehouse_id','=',$get_data->warehouse_id)->where('material_id','=',$details->material_id)
					->groupBy('tbl_warehouse_stock.warehouse_id','tbl_warehouse_stock.material_id')
					->get()->all();
					$total=count($stock_check);
					$avalblestock= $total>0 ? $stock_check[0]->stock_total:$total;
					$style= $details->base_qty>$avalblestock? 'solid red':'1px solid #e9ecef';
					
				?>
		 
		 <tr id="roww_0" style="border:{{$style}}" > 
		  <td id="mitem_0" style="text-align: left;" >
		   <label readonly type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2 " > {{$details->material_code}}
		   </label>
          </td>

		  <td id="mitem_0" style="text-align: left;" >
		   <label readonly type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2 " >{{$details->material_name}}
		   </label>
          </td>

		  <td id="uitem_0" style="text-align: left;" >
		   <label readonly  id="uom_0" name="uom[]" class="lget_material font-weight-bold ml-2 ">{{$details->unit_notation}}</label>
		   </td>
		  <td id="qitem_0" style="text-align: right;" >
		   <label   id="qty_0" type="text" name="quantity[]" class="lqty font-weight-bold ml-2 " readonly ="">{{$details->quantity}}</label>
		    <input autocomplete="off" id="is_greatter_qty{{$key}}" type="hidden" name="is_greatter_qty[]" value="{{$details->base_qty>$avalblestock? '1':'0'}}" class="form-control is_greatter_qty">
		  </td> 
		  <td  id="pitem_0" style="text-align: right;" >
		   <label style="text-align: center;" value="" readonly id="price_0" type="text" name="price[]" class="lqty font-weight-bold ml-2 ">{{number_format($details->price,2)}}</label>
		  </td>
		  <td   id="titem_0" style="text-align: right;" >
		   <label style="text-align: center;"  value="" readonly id="total_0" type="text" name="total[]" class="lqty font-weight-bold ml-2 ">{{number_format($details->total,2)}}</label>
		  </td>
	     </tr>
								
		   		@endforeach
		</tbody>
	   </table>
	   </div>
				   <!--end current table-->
				   <!--modify table table-->
			@php
			$j='';
			@endphp
			 
	  <div style="display:none" id="distributor_table" class="panel panel-footer">
	   <form id="material_form" action="{{ route('salesman_load_modified') }}" method="post"  onsubmit="return checkForms(this);"> 
									    {{ csrf_field() }}
	  	
	   <table class="table table-bordered" id="myTable1">
		<thead>
		 <tr>
		  <th style="width:25%; text-align: center;">Material </th>
		  
		  <th style="width:15%; text-align: center;">UOM</th>
		  <th style="width:12%; text-align: center;">Qty</th>
		  <th style="width:15%; text-align: center;">Price</th>
		  <th style="width:20%; text-align: center;">Total</th>     
		  <th>Action</th>
		 </tr>
		</thead>
							
		<tbody id="dynmic_row1">
			 
			 <input type="hidden" value="{{$get_data->warehouse_id}}" id="warehouse_stock_id" >
			@foreach($get_data_details as $key=> $details)
			@php
			 $altpacksize1=$details->base_qty/$details->quantity;
			@endphp	
			<?php 
					// checking availble stock
					$stock_check = DB::table('tbl_warehouse_stock') ->select(DB::raw('sum(tbl_warehouse_stock.qty) as stock_total'))->where('warehouse_id','=',$get_data->warehouse_id)->where('material_id','=',$details->material_id)
					->groupBy('tbl_warehouse_stock.warehouse_id','tbl_warehouse_stock.material_id')
					->get()->all();
					$total=count($stock_check);
					$avalblestocks= $total>0 ? $stock_check[0]->stock_total:$total;
					$style= $details->base_qty>$avalblestocks? 'solid red':'1px solid #e9ecef';
			
				?>  
							
		 <tr id="row_{{$key}}"   style="border:{{$style}}">
		  
		  <td style="width: 15%;" id="mitem_0" >
		    <label readonly type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2 get_material11" > {{$details->material_code}} - {{$details->material_name}}
			</label>
		    <input  value="{{$details->material_id}}"  id="get_material_{{$key}}" type="hidden" name="material_name[]" class="form-control get_material11 get_material" autocomplete="off">
		  </td>
 
		  <td id="uitem_{{$key}}" style="width: 10%;">
			<label readonly  id="uom_0" name="uom[]" class="lget_material font-weight-bold ml-2 ">{{$details->unit_notation}}</label>
			<input  value="{{$details->uom_id}}"  id="uom_{{$key}}" type="hidden" name="uom[]" class="form-control uom" autocomplete="off">
			<input type="hidden" value="{{request()->route('id')}}" id="load_id1" name="load_id1">
		  </td>		 
		  <td id="qitem_{{$key}}">
			<input value="{{$details->quantity}}" id="qty_{{$key}}" type="text" name="quantity[]" class="form-control quantity" autocomplete="off">
			 <input autocomplete="off" id="rowm_{{$key}}" type="hidden" name="rowm[]" value="{{$key}}" class="form-control rowm" required> 
			  <input autocomplete="off" id="is_g_qty{{$key}}" type="hidden" name="is_g_qty[]" value="{{$details->base_qty>$avalblestocks? '1':'0'}}" class="form-control is_g_qty"> 
		      
		  </td>
		  <td id="pitem_{{$key}}">
			<label  style="text-align:center;"  class="lprice font-weight-bold ml-2 " id="lprice_{{$key}}" for="comment">   {{number_format($details->price,2)}} 
			 </label>
			<input  value="{{$details->price}}"  id="price_{{$key}}" type="hidden" name="price[]" class="form-control price" autocomplete="off">
		   <input autocomplete="off" value="{{$details->base_qty}}"  id="packing_size_{{$key}}" type="hidden" name="packing_size[]" class="form-control packing_size">
			 <input autocomplete="off" value="{{$altpacksize1}}"  id="begpacking_size_{{$key}}" type="hidden" name="begpacking_size[]" class="form-control begpacking_size">
	        </td> 	
		  <td id="titem_{{$key}}">
			<label   class="ltotal font-weight-bold ml-2 " id="ltotal_{{$key}}" for="comment">  {{number_format($details->total,2)}}   </label>
			<input value="{{$details->total}}"  id="total_{{$key}}" type="hidden" name="total[]" class="form-control total" autocomplete="off">
          </td>
			
		  <td>
			<button type="button" class="btn btn-danger font-weight-bold" onclick="deleteRow(this,{{$key}})">
			<i class="fa fa-trash" aria-hidden="true" ></i>
			</button>
		  </td>
	     </tr>
	     </tr>	
			@php
			$j=$key;
			@endphp
			@endforeach		
			
			<input value="{{$j}}" id="inc" type="hidden" name="" class="form-control">
            <input  autocomplete="off" value="{{$get_data->total_load_value}}" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control ">							   
						
		</tbody>
	   </table>
		
		<td>
		 <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
		 <i class="fa fa-plus  text-white " aria-hidden="true"></i> 
		    ADD
		 </button>
		</td>
		 
	  <div class="row " class="full-width-box text-center">
       <div class="col-md-5 ml-5"></div>
	  
		<button id="submit" class="mt-3 btn btn-primary btn-lg btnsubmit" name="btnsubmit">Save</button> 
		
	   </div>      <!--row -->  
	    </form>		
      </div>      <!--panel panel-footer-->
		<!--end modify table table-->
	 </div>      <!--panel panel-footer-->
		</section>
	  
	  <table class="table  table-bordered float-right" style="width: 50%;">
			    @php
				$space=" ";
				@endphp
	   <tr>
        <td class="bg-faded ">
		  <strong class="float-left">Load Total:{{$space}}({{$get_data->currency_notation}})</strong></td>
        <td class="font-weight-bold ml-1"  class="bg-white font-weight-bold ">  
			 
			<span class="font-weight-bold ml-1 float-righ"  id="invoice_amount_total">{{number_format($get_data->total_load_value,2)}}</span></td>
       </tr>  
      </table> 	 
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->                        
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 
  @include('theme_layout/footer')  
<script>
  var jq = $.noConflict();
  
function checkForms(form)
			{ 
			// alert("11111");
				var fqty=0;
	               jq('.is_g_qty').each(function() {
                      var count_g_qty=jq(this).val()-0;
			          fqty+=count_g_qty;
			 
                     });
				
					 if(parseInt(fqty)<=0)
                     { 
						
						form.btnsubmit.disabled = true; 
				        return true;
					 }else{
						Swal.fire({
							icon: 'error',
							title: 'Material Is Out Of Stock!',
							})
						 
						return false;

					 }
			}

 
      function checkForm(id)
			{ 
            
				var finalqty=0;
	               jq('.is_greatter_qty').each(function() {
                      var count_greatter_qty=jq(this).val()-0;
			          finalqty+=count_greatter_qty;
			 
                     });

					 if(parseInt(finalqty)<=0)
                     {
						location.replace("{{ URL('get_approved/') }}"+"/"+id);
						
					 }else{
						Swal.fire({
							icon: 'error',
							title: 'Material Is Out Of Stock!',
							})
							
						 
						return false;

					 }
			}    
    
     jq(document).ready(function(){ 
	    jq("#back").click(function(){
		   window.history.back();
	     })

		
        }  
	});
	   
	 $('.get_material11').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	  
<!--Trading Center-->
	 
		jq('#cancel').on('click',function(){
				var cancel=jq('#load_id').val();
				
		});

		jq('#modified').on('click',function(){
			
			   var modified=jq('#load_id').val();
				 
				 jq('#myTable').hide();
				 jq('#distributor_table').show();
		});

		jq('#submit').on('click',function(){
			  var cancel=jq('#load_id').val();
			   var reson_name=jq('#reson_name').val();
			
				 get_cancel(reson_name,cancel);
		});

		
		
		
		function get_cancel(reson,cancel)
		{

				jq.ajax({
				url: "{{ URL('get_cancel_load/') }}" +"/" + reson+'/'+cancel,
				type:"GET",

				success:function(respons)
					{
						if(respons)
						{
						 jq('#salesman_add').html(respons);
						}

					}
				});
		}

});

<!--row calculation-->
/* jq('tbody').delegate('.quantity,.price','keyup',function(){
var gst=18;
var per=100;
var tr=jq(this).parent().parent();
var quantity=tr.find('.quantity').val();

if(quantity=='')
{
reset_value();
function reset_value(){

tr.find('.total').val('');
tr.find('.gross').val('');
tr.find('.vat').val('');
tr.find('.net_amount').val('');
tr.find('.ltotal').text('');

}

} */


<!--row calculation  and stock availble-->
jq('tbody').delegate('.quantity,.price','keyup',function(){
			
		var gst=18;
		var per=100;
		var tr=jq(this).parent().parent();
		var quantity=tr.find('.quantity').val();
		var begpacking_size1=tr.find('.begpacking_size').val();
		var uom_id=tr.find('.uom').val();
        var material_id=tr.find('.get_material').val();
        var value=tr.find('.rowm').val();

		if(quantity==''){
		
		reset_value();
		function reset_value(){

				tr.find('.total').val('');
				tr.find('.gross').val('');
				tr.find('.vat').val('');
				tr.find('.net_amount').val('');
				tr.find('.ltotal').text('');
				tr.find('.lprice').text('');
				tr.find('.packing_size').val(0);
				  
				var warehouse1_id =  jq('#warehouse_stock_id').val();	
				 var packing_size=tr.find('.packing_size').val();	   
		    	check_availbl_stocks(warehouse1_id,uom_id,material_id,value,packing_size);
		}
		}
		
		else{
		var price=tr.find('.price').val();
		const options = { 
			  minimumFractionDigits: 2,
			  maximumFractionDigits: 2 
			};
		   const formatted = Number(price).toLocaleString('en', options);
		      tr.find('.lprice').text(formatted);
		var actual_alt_packing_size=(quantity*begpacking_size1);

		<!--calculate vat for setting in input-->
		var vat=(price*gst/per);
		//var vat1=Math.trunc(vat);
		var total=(quantity*price);
		var gross=(quantity*price);
		tr.find('.total').val(total);
		tr.find('.gross').val(total);
		tr.find('.vat').val(vat);
		tr.find('.packing_size').val(actual_alt_packing_size);
          var gross_value1 = gross.toLocaleString(
			  undefined, 
			  { minimumFractionDigits: 2 }
			  );
			  var vat_value1 = vat.toLocaleString(
			  undefined, 
			  { minimumFractionDigits: 2 }
			  );
			  var total_value1 = total.toLocaleString(
			  undefined, 
			  { minimumFractionDigits: 2 }
			  );
     tr.find('.ltotal').text(total_value1);

<!--getting stored vat-->
		var get_vat=tr.find('.vat').val();
		var net_amount=(price-get_vat);
		tr.find('.net_amount').val(net_amount);

		         
				var warehouse1_id =  jq('#warehouse_stock_id').val();	
				 var packing_size=tr.find('.packing_size').val();	   
		    	check_availbl_stocks(warehouse1_id,uom_id,material_id,value,packing_size);
		}

		calculate();   
		});

		 function calculate(){
			 var ftotal=0;
			 var fnet_total=0;
	

<!-- total calculation-->
        setTimeout(function(){
                        
                  jq('.total').each(function() {
                  var total=jq(this).val()-0;
			      ftotal+=total;
			 
                     });
                  var total_value = ftotal.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                    );
                   document.getElementById("invoice_amount_total").innerHTML  = total_value;
				   document.getElementById("invoice_amount_totali").value = ftotal;
                   
               }, 200);
    } 
<!-- reset value-->


<!--total calculation-->


<!--end calculation -->
<!--add row -->
inc1 =  jq('#inc').val();

var i=inc1;

jq('.addRow').on('click',function(){
i++;
addRow(i);
});

jq('#get_material_0').change(function(){
var material_id1 = jq('#get_material_0').val();

var row=0;
reset_value1(row);
				 
calculate(); 
get_material_details(material_id1,row);

setTimeout(function(){
var uom_id = jq('#uom_0').val();
get_material_price(uom_id,material_id1,row);
get_material_alt_packing_size(uom_id,material_id1,row);

}, 1000);

});


jq('#uom_0').change(function(){
var row=0;
var uom_id = jq('#uom_0').val();
var route_id = jq('#route_id').val();
var material_id = jq('#get_material_0').val();
                 reset_value1(row);
				 calculate(); 
//var res = uom_id.split(",");

//document.getElementById('alt_uom_'+value+'').value=res[0];
//document.getElementById('price_'+value+'').value=res[1];
//get_material_details(material_id,value);
get_material_price(uom_id,material_id,row,route_id);
get_material_alt_packing_size(uom_id,material_id,row);

});

function addRow(value)
{
var tr='<tr id="row_'+value+'">'+
'<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'" name="material_name[]" class="form-control get_material" required=""></td>'+

'<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control uom"><option value=""></option></select> </td>'+

'<td id="qitem_'+value+'"><input autocomplete="off" type="text" value="" id="qty_'+value+'" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"><input autocomplete="off" id="rowm_'+value+'" type="hidden" name="rowm[]" value="'+value+'" class="form-control rowm" required=""> <input autocomplete="off" id="is_g_qty_'+value+'" type="hidden" name="is_g_qty[]" value="0" class="form-control is_g_qty"></td>'+

'<td id="pitem_'+value+'"><label    class="lprice font-weight-bold ml-5 " id="lprice_'+value+'" for="comment">     </label><input autocomplete="off" readonly type="hidden" value="" id="price_'+value+'" name="price[]" class="form-control price"> <input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size"></td>'+

' <td id="titem_'+value+'"><label   class="ltotal font-weight-bold ml-2 " id="ltotal_'+value+'" for="comment">     </label><input autocomplete="off" readonly type="hidden" value="" id="total_'+value+'" name="total[]" class="form-control total"> </td>'+


' <td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
'</tr>';
jq('#dynmic_row1').append(tr);


get_material(value);

jq('#get_material_'+value+'').change(function(){
var material_id = jq('#get_material_'+value+'').val();
var route_id = jq('#route_id').val();

get_material_details(material_id,value);

setTimeout(function(){
var uom_id = jq('#uom_'+value+'').val();

reset_value1(value);
calculate();
get_material_price(uom_id,material_id,value,route_id);
get_material_alt_packing_size(uom_id,material_id,value);

}, 1000);



});

jq('#uom_'+value+'').change(function(){
var route_id = jq('#route_id').val();
var uom_id = jq('#uom_'+value+'').val();
var material_id = jq('#get_material_'+value+'').val();
//var res = uom_id.split(",");

//document.getElementById('alt_uom_'+value+'').value=res[0];
//document.getElementById('price_'+value+'').value=res[1];
//get_material_details(material_id,value);
 reset_value1(value);
 calculate();
get_material_price(uom_id,material_id,value,route_id);
get_material_alt_packing_size(uom_id,material_id,value);

});

};
<!--end add row -->
<!--get_material_uom-->
function get_material_details(material_id1,row)
{
 
jq.ajax({
url: "{{ URL('get_material_detailsUom11/') }}"+"/" +material_id1+'/'+row,
type:"GET",

success:function(respons)
{
if(respons)
{
jq('#uom_'+row+'').html(respons);
}

}
});
}

 <!-- reseting Value-->
    	 function reset_value1(row){
		        document.getElementById('price_'+row+'').value ='';
		    
		        document.getElementById('total_'+row+'').value ='';
		     
		        document.getElementById('qty_'+row+'').value ='';
		       
		     
		        <!--for lebel-->
				document.getElementById('lprice_'+row+'').innerHTML='';
		       
		        document.getElementById('ltotal_'+row+'').innerHTML='';
				
		     }
<!--get_material_price-->
function get_material_price(uom_id1,material_id1,row,route_id)
{

jq.ajax({
url: "{{ URL('get_material_price11') }}"+"/" +uom_id1+'/'+material_id1+'/'+route_id,
type:"GET",

success:function(respons)
{
if(respons)
{

// document.getElementById('price_'+row+'').value =respons;
//  document.getElementById('lprice_'+row+'').innerHTML  = new Intl.NumberFormat('en-IN', { minimumFractionDigits: 2 }).format(respons);

var price_result=respons.split("-");
console.log(price_result);
document.getElementById('price_'+row+'').value =price_result[0];
document.getElementById('pricing_plan'+row+'').value =price_result[1];

}

}
});
}

function get_material_alt_packing_size(uom_id1,material_id1,row){
			
		 jq.ajax({
		      url: "{{ URL('get_load_material_alt_packing_size/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
              
          success:function(respons){
          
            if(respons)
			{	
		         
				 document.getElementById('packing_size_'+row+'').value =respons;
				 document.getElementById('begpacking_size_'+row+'').value =respons;
			}
          }
       });
     }

<!--get_material_name-->
function get_material(value)
{

jq.ajax({
url: "{{ URL('get_material1/') }}",
type:"GET",

success:function(respons)
{
if(respons)
{
jq('#get_material_'+value+'').html(respons);
}

}
});
}

    function check_availbl_stocks(warehouse1_id,uom_id1,material_id1,row,quantity){
				    console.log(warehouse1_id+','+uom_id1+','+material_id1+','+row,quantity);
				jq.ajax({
				url: "{{ URL('check_availbl_stocks/') }}"+"/" +warehouse1_id+'/'+uom_id1+'/'+material_id1,       
				type:"GET",
				
			success:function(respons){
			
				if(respons)
				{
					if(parseInt(quantity)>parseInt(respons)){
						jq('#is_g_qty'+row+'').val(1);
						document.getElementById('row_'+row+'').style.border = "solid red";
					}
					else
					{
						document.getElementById('row_'+row+'').style.border = "1px solid #e9ecef";
						//get_material_price(warehouse1_id,uom_id1,material_id1,row); 
						jq('#is_g_qty'+row+'').val(0);
					}	
				}
			  }
	    	});
		}
		
  /* <!-- Deleting row-->
function deleteRow(r,row) {

if(row==0){
alert("you can not remove first row");
}
else{

var i = r.parentNode.parentNode.rowIndex;
document.getElementById("myTable1").deleteRow(i);
}
calculate();
} */
<!-- Deleting row-->
		function deleteRow(r,row) {

		

		var i = r.parentNode.parentNode.rowIndex;
document.getElementById("myTable1").deleteRow(i);

calculate();
		} 
 
  
</script>
