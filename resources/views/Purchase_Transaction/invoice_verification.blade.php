@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
      
     <div>  
		Add Vendor Invoice
	 </div>      
	</div>     <!--page-title-heading-->

	<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	 
	  <a href="{{route('invoice_verification_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>     <!--d-inline-block dropdown-->
	</div>     <!--page-title-actions-->
   </div>     <!--page-title-wrapper-->
  </div>     <!--app-page-title-->            

  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	<div class="card-body">
    @if(Session::has('alertMessage'))
			<input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
		  @endif 
    <form action="invoice_verification" onsubmit="return checkForm(this);" method="get">
        <div class="form-row">
        <div class="col-md-4">
			<div class="position-relative form-group"  id="distribution_type1">
			 <label  class="font-weight-bold mb-2" for="distribution_type" class="">Vendor Invoice No</label>
			 <input type="text" id="" name="" class="form-control" value="{{$last_code}}" autocomplete="off" readonly>
			</div>  
	    </div>

		<div class="col-md-4">
		<div class="position-relative form-group"  id="distribution_type1">
		  <label  class="font-weight-bold ml-2" for="distribution_type" class="">Order Type</label>
			<select class="mb-2 form-control" name="order_type1" id="order_type1" 
			
			  @if(isset($_GET['order_type'])) @php echo 'disabled'; @endphp @endif 
			>
              @if(isset($_GET['order_type'])) 
              <option value=""></option>  
              @foreach($supliertype as $supplier )
			    <option {{$_GET['order_type']==$supplier->id ? 'selected':''}} value="{{$supplier->id}}">{{$supplier->supplier_type_code}} - {{$supplier->supplier_type_name}} </option>
			   @endforeach
             @else				 
               <option value=""></option>  
			   @foreach($supliertype as $supplier_type )
			    <option  value="{{$supplier_type->id}}">{{$supplier_type->supplier_type_code}} - {{$supplier_type->supplier_type_name}} </option>
			   @endforeach 
			@endif
            </select>
			
			<input  maxlength="120" name="order_type" id="order_type"  type="hidden" class="form-control" value="@if(isset($_GET['order_type'])) @php echo  $_GET['order_type']; @endphp @endif" autocomplete="off">
			
	    </div>     <!--position-relative form-group-->
	   </div>

       <div class="col-md-4" style="display:none" id="manufacturer_data">
        <div class="position-relative form-group">
        <label for="supplier_id" class="font-weight-bold ml-2">Manufacturer</label>
        <input type="text"  class="mb-2 form-control outlet" name="" id="" readonly value="{{isset($supplier_manufacturer->supplier_code) ? $supplier_manufacturer->supplier_code : ''}} - {{isset($supplier_manufacturer->supplier_name) ? $supplier_manufacturer->supplier_name : ''}}"  >  
		<input type="hidden" class="mb-2 form-control outlet" name="supplier_namea" id="" value="{{isset($supplier_manufacturer->id) ? $supplier_manufacturer->id : ''}}"  >  
	
               </div>   <!--position-relative form-group-->
        </div>
    
        <div class="col-md-4" style="display:none" id="supplier_data">
        <div class="position-relative form-group">
        <label for="supplier_id" class="font-weight-bold ml-2">Supplier</label>
        <select class="mb-2 form-control" name="supplier_id" id="supplier_id">
            @if(isset($_GET['supplier_id']))
            <option value=""> </option>
                @foreach($suppliers as $supplier)
                <option {{$_GET['supplier_id'] == $supplier->id ? 'selected' : '' }} value="{{$supplier->id}}">{{$supplier->supplier_code}} - {{$supplier->supplier_name}}</option>
                @endforeach
            @else
            <option value=""> </option>
                @foreach($suppliers as $supplier)
                <option value="{{$supplier->id}}">{{$supplier->supplier_code}} - {{$supplier->supplier_name}}</option>
                @endforeach
            @endif	  
            </select>
            </div>   <!--position-relative form-group-->
        </div>
        
       
            <div class="col-md-4" >
                    <div class="position-relative form-group">
                    <label for="purchase_order_id" class="font-weight-bold ml-2">Purchase Order<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                    <select class="mb-2 form-control" name="purchase_order_id" id="purchase_order_id" required></select>
                    </div>   <!--position-relative form-group-->
            </div>


            <div class="col-md-4" >
                    <div class="position-relative form-group">
                    <label for="grn_id" class="font-weight-bold ml-2">Good Receipt Note<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                    <select class="mb-2 form-control" name="grn_id[]" id="grn_id" multiple required></select>
                    </div>   <!--position-relative form-group-->
                    

            </div>
            @if(isset($_GET['supplier_id']))
           <input type="hidden" value="{{$multipl_grn}}" id="grn_multiple" name="grn_id1[]"> 
			 
            @endif
        </div>

        <div class="form-row">
        <div class="col-md-12 text-center">
            <button id="submit" class="mt-3 btn btn-primary btn-lg">Search</button>	
        </div>
        </div>
    <br><br>
    </form>     <!--end form -->	

    <!-- <div class="mb-5" >
	   <h5>
		<p id="code" class="font-weight-bold float-right mr-5">
		 Invoice Verification Number:  #{{$last_code}} 
         
		</p>
	   </h5>
	  </div>  -->

    <form id="verification_form" action="{{ route('invoice_verification_store') }}" onsubmit="return checkForm(this);" method="post">
            {{ csrf_field() }}
            <input name="supplier_id" type="hidden" value="{{ isset($_GET['supplier_id']) ? $_GET['supplier_id']:'' }}" id="supplier_id">
            <input name="distributor_id" type="hidden" value="{{ isset($_GET['distributor_id']) ? $_GET['distributor_id']:'' }}" id="distributor_id">
                    
            <input name="purchase_order_id" type="hidden" value="{{ isset($_GET['purchase_order_id']) ? $_GET['purchase_order_id']:'' }}" id="purchase_id">
                    
            <input type="hidden" value="{{$multipl_grn}}" id="multipl_grn" name="multipl_grn">
			 @if(isset($_GET['order_type'])) 
            <input type="hidden" value="{{$_GET['order_type']}}" id="multipl_grn" name="order_type">
              @endif      
        <div id="return_table"  class="panel panel-footer" style="overflow-x: auto; width: 100%;">
                <table class="table table-bordered" id="myTable1">
                <thead>
                <tr>
                    <th style="width:15%; text-align: center;">Material Code</th>
                    <th style="width:40%; text-align: center;">Material Name</th>
                    <th style="width:12%; text-align: center;">UOM</th>
                    <th style="width:8%; text-align: center;">Qty</th>
                    <th style="width:10%; text-align: center;">Unit Price</th>
                    <th style="width:10%; text-align: center;">Discount</th>
                    <th style="width:10%; text-align: center;">Vat</th>
                    <th style="width:10%; text-align: center;">Excise</th>
                    <th style="width:15%; text-align: center;">Total</th>     
                    
                </tr>
                </thead>

                    <tbody id="dynmic_row1">
                    
                    @foreach($detail as $key=> $details)
                    @php
                    $altpacksize1=$details->base_qty/$details->quantity;
                    @endphp

                    <tr id="row_{{$key}}" >
                        <td style="width: 15%; text-align:left;" id="mitem_0" >

                        <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->material_code}} 
			            </label>

                        </td>   
                        
                        <td style="width: 15%; text-align:left;" id="mitem_0" >

                        <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly> {{$details->material_name}} 
                        </label>

                        <input value="{{$details->material_id}}"  type="hidden" name="material_name1[]" class="form-control">
                        <input type="hidden" id="invoice_code" name="invoice_code" class="form-control" value="{{$last_code}}" autocomplete="off"> 
                        </td>      

                        <td id="uitem_{{$key}}" style="width: 10%; text-align:left;">

                        <label  id="uom_0" name="uom" class=" font-weight-bold ml-2" readonly>{{$details->unit_notation}}</label>
				        <input  value="{{$details->uom}}" id="uom_{{$key}}" type="hidden" name="uom[]" class= "form-control " autocomplete="off">

                        </td>

                        <td id="qitem_{{$key}}" style="text-align:right;">

                        <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{$details->quantity}}</label>
				        <input  value="{{$details->quantity}}" id="hqty_{{$key}}" type="hidden" name="hquantity1[]" class= "form-control hquantity horder_get_qty" autocomplete="off">
                        
                        </td>

                        <td id="pitem_{{$key}}" style="text-align:right;">
                                
                        <label style="text-align:center;" class="lprice font-weight-bold ml-2" id="orderlprice_{{$key}}" for="comment">  {{number_format($details->unite_price,2)}}  
                        </label>
                                    
                        <input  value="{{$details->unite_price}}"  id="orderprice_{{$key}}" type="hidden" name="price1[]" class="form-control price" autocomplete="off">
                        
                        
                        <input autocomplete="off" value="{{$details->base_qty}}" id="opacking_size_{{$key}}" type="hidden" name="opacking_size[]" class="form-control opacking_size">
                        <input autocomplete="off" value="{{$altpacksize1}}"  id="obegpacking_size_{{$key}}" type="hidden" name="obegpacking_size[]" class="form-control obegpacking_size">
                        </td>	

                        <td id="ditem_{{$key}}" style="text-align:right;">
                        <label class="ldiscount font-weight-bold ml-2 " id="ldiscount_{{$key}}" for="comment"> {{number_format($details->discount,2)}}</label>
                        <input value=""  id="discount_{{$key}}" type="hidden" name="discount[]" class="form-control discount" autocomplete="off">
                        </td>

                            
                        <td id="vitem_{{$key}}" style="text-align:right;">
                        <label  class="lvat font-weight-bold ml-2" id="lvat_{{$key}}" for="comment">{{number_format($details->vat,2)}}</label>
                        <input value="{{$details->vat}}"  id="vat_{{$key}}" type="hidden" name="vat[]" class="form-control vat" autocomplete="off">
                        
                        
                        </td>


                        <td id="naitem_0" style="text-align:right;">
                        <label   class="lnet_amount font-weight-bold ml-4 " id="lnet_amount_0" for="comment">{{number_format($details->net_amount,2)}}</label>
                        <input autocomplete="off" value="{{$details->net_amount}}"  id="net_amount_{{$key}}" type="hidden" name="net_amount[]" class="form-control net_amount">
                                                
                        </td>

                        <td id="titem_{{$key}}" style="text-align:right;">
                            <label   class="ltotal font-weight-bold ml-2 " id="orderltotal_{{$key}}" for="comment"> 
                            {{number_format($details->total,2)}}  
                            </label>
                            <input value="{{$details->total}}"  id="ordertotal_{{$key}}" type="hidden" name="total1[]" class="form-control total" autocomplete="off">
                            
                            <input value="{{$details->gross_total}}" id="gross_{{$key}}" type="hidden" name="gross1[]" class="form-control gross" autocomplete="off">
                        </td>

                    </tr>
                    @endforeach
                    </tbody>

                </table>

        @if(isset($_GET['supplier_id']))
            <table class="table  table-bordered float-right" style="width: 30%;">
			   
				@php
				$space=" ";
				@endphp
			       
			 <tr>
			  <td  class="bg-faded" style=" background-color: #dfe2e8;"><strong class="float-left">Basic Amount:{{$space}}({{$login_user->currency_notation}})</strong></td>
			  <td id="" class="font-weight-bold" style="width: 40%;">   
			   <span class="font-weight-bold float-right" id="gross_amount_total">{{number_format($footerdetail[0]->total_gross,2)}}</span>
                <input type="hidden" value="{{$footerdetail[0]->total_gross}}" id="gross_amount_total" name="gross_amount_total">

			  </td>
			 </tr>
			        
			 <tr id="tr_vat">
			  <td  class="bg-faded" style=" background-color: #dfe2e8;">
			   	<strong class="float-left">VAT Amount:{{$space}}({{$login_user->currency_notation}} )</strong>
			  </td>
			  <td id="" class="bg-white font-weight-bold" style="width: 40%;">  
			    <span class="font-weight-bold float-right"  id="vat_amount_total">{{number_format($footerdetail[0]->total_vat,2)}} </span>
                <input type="hidden" value="{{$footerdetail[0]->total_vat}}" id="vat_amount_total" name="vat_amount_total">
			   </td>
			  </tr>
			  
               <tr id="tr_discount">
			         
                     <td class="bg-faded" style=" background-color: #dfe2e8;">
                      <strong class="float-left">Excise:{{$space}}({{$login_user->currency_notation}})</strong>
                     </td>
                              
                      <td class="bg-white font-weight-bold" style="width: 40%;"> 
                        <span class="font-weight-bold float-right" id="net_total_amount">{{number_format($footerdetail[0]->net_total_amount,2)}}</span>
                        <input type="hidden" value="{{$footerdetail[0]->net_total_amount}}" id="net_total_amount" name="net_total_amount">
                      </td>
                          
                     </tr>
			   
			   <tr>
			    <td class="bg-faded" style=" background-color: #dfe2e8;">
			       	<strong class="float-left">Invoice Value:{{$space}}({{$login_user->currency_notation}})</strong>
			    </td>
			            
			    <td id="" class="bg-white font-weight-bold" style="width: 40%;">  
			      <span class="font-weight-bold float-right" id="total_grn_value">{{number_format($footerdetail[0]->total_grn_value,2)}}</span>
                  <input type="hidden" value="{{$footerdetail[0]->total_grn_value}}" id="total_grn_value" name="total_invoice_value">
			    </td>
			   </tr>
			   
		    </table>
           @endif 
            <br><br><br><br>
		<br><br><br><br>
		<br><br><br><br>
        
    </div>  <!--return_table-->
	 
        @if(isset($details))
			
        <div class="container " style="width: 20%;">
             <div class="row">
	          <div class="col-md-5 ml-0"></div>
		       <button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
				<a href="{{route('invoice_verification_list')}}" class="mt-3 btn btn-danger ml-2  btn-lg">Cancel</a>   
			 </div>
		</div>    <!--container-->
		   @endif
	   </form>
	</div>     <!--card-body-->
	</div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>     <!--tab-content-->
 </div>     <!--app-main__inner-->
@include('theme_layout/footer')

<script>

        var jq = $.noConflict();
		function checkForm(form)
			{ 
                form.btnsubmit.disabled = true;
                return true;
			}

           

    jq(document).ready(function(){
        $('#order_type1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
        $('#grn_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
        $('#distributor_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
        $('#supplier_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

        @if(isset($_GET['order_type']))
           
           var distributor_id =  0;
           var purchase_order_id =  jq('#purchase_id').val();
           var grn_id =  jq('#grn_multiple').val();
           var flag=jq('#order_type').val();
           var order_type= jq('#order_type').val();
        //    get_supplier_type(order_type);
           var supplier_id =  jq('#supplier_id').val();
            jq('#supplier_id').val(supplier_id);
        //  alert(supplier_id);
          if(order_type==1)
           {
               $("#manufacturer_data").hide(); 
       		    $("#distibutor_data").hide();
               $("#supplier_data").show();

       		get_purchase_order(supplier_id,purchase_order_id,order_type);
            
           }
       	else{

               $("#supplier_data").show();
               get_purchase_order(supplier_id,purchase_order_id,order_type);

              
           }
          get_grn(purchase_order_id,grn_id);

        @endif

        $("#supplier_id").change(function(){
 
		    var supplier_id =  jq('#supplier_id').val();
            var purchase_order_id=0;
			var flag=jq('#order_type').val();
            get_purchase_order(supplier_id,purchase_order_id,flag);
            get_grn();
        });
		$("#distributor_id").change(function(){
		   
           var distributor_id =  0;
            var purchase_order_id=0;
			var flag=1;
			 
           get_purchase_order(distributor_id,purchase_order_id,flag);
           get_grn();
        });

 
        $("#purchase_order_id").change(function(){

            var purchase_order_id = jq('#purchase_order_id').val();
            var grn_id = 0;
            get_grn(purchase_order_id,grn_id);

        })
		
        $("#order_type1").change(function(){
            var order_type = jq('#order_type1').val();
            jq('#order_type1').prop("disabled", true);
            jq('#order_type').val(order_type);


			$("#supplier_data").show();
			$(".distibutor_data").hide();
			$("#hidden_manufuture").hide();
			//document.getElementById("distributor").value = order_type;
	       // document.getElementById("distributor").disabled = true;
			get_supplier_type(order_type)
			 
		
	  
	});

	function get_supplier_type(order_type){
       jq.ajax({
            url:"{{URL('get_supplier_type_invoice/')}}"+"/"+order_type,
			type:"GET",
			success:function(respons){
				jq('#supplier_id').html(respons);
		        $('#supplier_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		        $('#supplier_id')[0].sumo.reload();
			}
	   });
	}
        function get_purchase_order(supplier_id,purchase_order_id,flag){
        
        jq.ajax({
        url: "{{ URL('get_purchase_order') }}"+"/" +supplier_id+"/" +purchase_order_id+"/" +flag,       
        type:"GET",
        success:function(respons)
        {
            jq('#purchase_order_id').html(respons);
            $('#purchase_order_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
            $('#purchase_order_id')[0].sumo.reload();  
            
        }
        });
        }

        function get_grn(purchase_order_id,grn_id){
            
            jq.ajax({
            url: "{{ URL('get_purchase_grn') }}"+"/" +purchase_order_id+"/" +grn_id,    
            type:"GET",
            success:function(respons)
            {   
                jq('#grn_id').html(respons);
                $('#grn_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
                $('#grn_id')[0].sumo.reload();  
                
            }
            });
        }

        @if (Session::has('alertMessage'))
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

     });
    
</script>
 