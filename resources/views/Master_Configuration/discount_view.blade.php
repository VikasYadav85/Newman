@include('theme_layout/header')
@include('theme_layout/nav')

   @php 
   
	 $category_segment_id= explode(",",$get_data->cat_customer_segment); 
	$category_region_id= explode(",",$get_data->cat_region);
	
	 $product_segment_id= explode(",",$get_data->product_customer_segment); 
	$product_region_id= explode(",",$get_data->product_region);
	
	 $brand_segment_id= explode(",",$get_data->brand_customer_segment); 
	$brand_region_id= explode(",",$get_data->brand_region);
	 
 @endphp
	

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
        <div>  
		 
		  Discount View
		</div>
    </div> <!--page-title-heading-->
	
        <div class="page-title-actions">
	     <div class="d-inline-block dropdown">
		  <a href="{{route('discount_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	     </div>
	    </div> 
       </div>  <!--page-title-wrapper-->
     </div><!--app-page-title-->

    <div class="tab-content">
      <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
       <div class="main-card mb-3 card">
       <div class="card-body">
         
	    {{ csrf_field() }}  
<div class="page-title-heading"><h4 style="text-decoration: underline;"> Discount  Details</h4></div>		   
         <div class="form-row">
	      <div class="col-md-4">
	       <div class="position-relative form-group">
		   <label for="discount_code" class="ml-2 font-weight-bold">Discount Code</label>
		   <input maxlength="25" name="discount_code" id="discount_code" placeholder="" type="text" value="{{$get_data->discount_code}}" readonly="readonly" class="form-control" autocomplete="off" required readonly>
	     
	      </div>
         </div>
			
	    <div class="col-md-4">
	     <div class="position-relative form-group">
		  <label for="discount_name" class="ml-2 font-weight-bold">Discount Name</label>
		  <input maxlength="20" name="discount_name" id="discount_name" placeholder="" type="text" value=" {{ucfirst($get_data->discount_name)}} " class="form-control" autocomplete="off" required readonly>
	     </div>
	    </div>
		
	    <div class="col-md-4">
	     <div class="position-relative form-group">
		  <label for="discount_percentage" class="ml-2 font-weight-bold">From Date</label><input maxlength="25" name="from_date" id="from_date" placeholder=" " type="text" value=" {{$get_data->from_date}} " class="form-control" autocomplete="off" required readonly>
	     </div>
	    </div>
	   </div><!--form-row--> 
										
	    <div class="form-row">
	     <div class="col-md-4">
	      <div class="position-relative form-group">
           <label for="discount_amount" class="ml-2 font-weight-bold">To Date</label>
		   <input maxlength="18" name="to_date" id="to_date" placeholder="" type="text" value=" {{$get_data->to_date}} " class="form-control" autocomplete="off" required readonly>
	    </div>
	  </div>
		 
	<div class="col-md-4">
	 <div class="position-relative form-group">
	  <label for="status" class="ml-2 font-weight-bold">Status</label>
	  <input maxlength="18" name="status" id="status" placeholder="" type="text" value="{{$get_data->status =="active" ? "Active":"Inactive"}} " class="form-control" autocomplete="off" required readonly>
	  
	  </div>
	 </div> <!--col-md-4-->
	</div> <!--form-row--> 
	
	<div class="page-title-heading"><h4 style="text-decoration: underline;"> Discount Based On</h4></div>
	<div class="form-row">

	   <div class="col-md-4">
	     <div class="position-relative form-group">
		  <label for="discount_name" class="ml-2 font-weight-bold">Discount Based On</label>
		  <input readonly maxlength="20" name="discount_name" id="discount_name" placeholder="" type="text" value="{{$get_data->discount_on == 1 ? "Categorise Wise" :
      	  ($get_data->discount_on == 2 ? "Brand Wise" : "Material Wise")}}  " class="form-control" autocomplete="off" required  > 
	     </div>
	   </div>
			
	   @if($get_data->discount_on == 1 || $get_data->discount_on == 2)
	   <div class="col-md-4 discount_header ml-1" >
		<div class="position-relative form-group">
		</br>
		</br>

		<input onclick="return false" type="checkbox" id="discount_header" name="discount_header" {{($get_data->discount_header == 1 ? 'checked' : '')}} > <strong> Discount On Header</strong>

		</div>
		</div>
		@endif


	</div>  



	<div class="page-title-heading"><h4 style="text-decoration: underline;"> Discount Applied On</h4></div>
  
	<!--Brand Ends-->
      @if($get_data->discount_on == 3) 
      <section>
       <div class="form-row" id="product_wise"> 
         <div class="col-md-4">
	     <div class="position-relative form-group">
	      <label for="brand_distribution" class="ml-2 font-weight-bold">Distribution</label>
		  
		  <input maxlength="11" readonly name="brand_distribution" id="brand_distribution" placeholder="" type="text" value="{{$get_data->product_distribution == 1 ? "Distributor" :
      	  ($get_data->product_distribution == 2 ? "Route" : ($get_data->product_distribution == 3 ? "Outlet" : "Key Account"))}}  " class="form-control" autocomplete="off" > 
            </div>
           </div>
		   
		     @if($get_data->product_distribution==2)
		   
	    <div class="col-md-4"  id="productwise_customer">
	     <div class="position-relative form-group">
	      <label for="brand_customer_segment" class="ml-2 font-weight-bold">Customer Segment</label>
	 
		<input maxlength="11" data-target="#productsegment" data-toggle="modal" name="product_customer_segment[]" id="product_customer_segment" placeholder="" type="text" value="Click For Customer Segment" class="form-control" autocomplete="off" readonly>  
        </div>
       </div>   
	    
	   <div class="col-md-4"  id="productwise_region">
	     <div class="position-relative form-group">
	      <label for="brand_region" class="ml-2 font-weight-bold">Region</label>   
		   
		<input maxlength="11" data-target="#productregion" data-toggle="modal" name="product_region[]" id="product_region" placeholder="" type="text" value="Click For Region" class="form-control" autocomplete="off" readonly>  
        </div>
       </div>
	   
	    <div class="modal fade mt-5"  id="productsegment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
        <div class="modal-dialog mt-5 "  role="document">
         <div class="main-card mb-3 card">
          <div class="card-body">
           <table style="width: 100%;"  class="table table-hover table-striped table-bordered">
	        <thead>
	         <tr> 
		      <th class="text-left">Customer Segment</th> 
	         </tr>
	        </thead>  
             <tbody>  

	        @foreach($product_customer_segment as $data)
	           <tr>  
				 <td class="font-weight-bold  text-dark text-left"> 
						 {{$data->customer_category_code}} - {{$data->customer_category_name}} 
			     </td>
	           </tr>
	        @endforeach
            </tbody>	      
           </table>
          </div>    <!--card-body-->
         </div>  
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5--> 
	   
	   
	    <div class="modal fade mt-5"  id="productregion" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
        <div class="modal-dialog mt-5 "  role="document">
         <div class="main-card mb-3 card">
          <div class="card-body">
           <table style="width: 100%;"  class="table table-hover table-striped table-bordered">
	        <thead>
	         <tr> 
		      <th class="text-left">Region</th> 
	         </tr>
	        </thead>  
             <tbody>  

	        @foreach($product_region as $data)
	           <tr>  
				 <td class="font-weight-bold  text-dark text-left"> 
						 {{$data->region_code}} - {{$data->region_name}} 
			     </td>
	           </tr>
	        @endforeach
            </tbody>	      
           </table>
          </div>    <!--card-body-->
         </div>  
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5--> 
 
	   @endif
	    
	     <br>
	    <div class="col-md-12">
	   <h4 style="text-decoration: underline;">Manage Discount</h4> </div >  
									    {{ csrf_field() }}
        <table class="table table-bordered" id="myTable">
		 <thead>
		  <tr>
			<th style="width:20%; text-align: center;">Sr. No.</th>
			<th style="width:15%; text-align: center;">Discount Type</th>
			<th style="width:15%; text-align: center;">Lower Range</th>
			<th style="width:20%; text-align: center;">Upper Range</th>
			<th style="width:25%; text-align: center;">Discount Value</th>
		</tr>
		 </thead>
		 
		 
			@php $i=0; @endphp
		 <tbody id="dynmic_row">
	 	 
		  @foreach($get_material_details as $key =>  $details)	 
		  <tr id="row_{{$key}}">
			<td style="width: 30%;" id="mitem_{{$key}}" > 
			 <label maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value="" required> {{$key+1}} </label>
			</td>
			<td id="discounttype_{{$key}}" style="width: 10%;">
			   <label  maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" required> {{$details->discount_type ==1 ? "Percentage":"Amount"}} </label>
			</td> 
			<td id="lowerrange_{{$key}}">
			 <label maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" required> {{number_format($details->lower_range,2) }} </label>
			<td id="upperrange_{{$key}}">
			 <label maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" required> {{number_format($details->upper_range,2)}} </label>
			</td> 
			<td id="discountvalue_{{$key}}">
			 <label maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" required> {{$details->discount_value}} </label>
			</td> 
			</tr>
		     @php $i=$key; @endphp
		   @endforeach
		 
	     </tbody>  
        </table> 
      </div><!-- form row-->  
	   </section> 
	  @endif 
		 @if($get_data->discount_on == 2)
         <section>
         <div class="form-row" id="product_wise"> 
          <div class="col-md-4">
	       <div class="position-relative form-group">
	      <label for="brand_distribution" class="ml-2 font-weight-bold">Distribution</label>
		  
		  <input readonly maxlength="11" name="product_distribution" id="product_distribution" placeholder="" type="text" value="{{$get_data->brand_distribution == 1 ? "Distributor" :
      	  ($get_data->brand_distribution == 2 ? "Route" : ($get_data->brand_distribution == 3 ? "Outlet" : "Key Account"))}}  " class="form-control" autocomplete="off" > 
        </div>
       </div>
	   @if($get_data->brand_distribution==2)  
	    <div class="col-md-4"  id="productwise_customer">
	     <div class="position-relative form-group">
	      <label for="brand_customer_segment" class="ml-2 font-weight-bold">Customer Segment</label>
		   
		<input maxlength="11" data-target="#brandsegment" data-toggle="modal" name="product_customer_segment[]" id="product_customer_segment" placeholder="" type="text" value="Click For Customer Segment" class="form-control" autocomplete="off" readonly>
        </div>
       </div>
	   
	   <div class="col-md-4"  id="productwise_region">
	     <div class="position-relative form-group">
	      <label for="brand_region" class="ml-2 font-weight-bold">Region</label>
		  
		<input maxlength="11" data-target="#brandregion" data-toggle="modal" name="product_region[]" id="product_region" placeholder="" type="text" value="Click For Region" class="form-control" autocomplete="off" readonly>
        </div>
       </div> 
	   @endif 
	      <div class="modal fade mt-5"  id="brandsegment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
        <div class="modal-dialog mt-5 "  role="document">
         <div class="main-card mb-3 card">
          <div class="card-body">
           <table style="width: 100%;"  class="table table-hover table-striped table-bordered">
	        <thead>
	         <tr> 
		      <th class="text-left">Customer Segment</th> 
	         </tr>
	        </thead>  
             <tbody>  
	        @foreach($brand_customer_segment as $data)
	           <tr>  
				 <td class="font-weight-bold  text-dark text-left"> 
						 {{$data->customer_category_code}} -{{$data->customer_category_name}} 
			     </td>
	           </tr>
	        @endforeach
            </tbody>	      
           </table>
          </div>    <!--card-body-->
         </div>  
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5--> 
	    
	    <div class="modal fade mt-5"  id="brandregion" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
        <div class="modal-dialog mt-5 "  role="document">
         <div class="main-card mb-3 card">
          <div class="card-body">
           <table style="width: 100%;"  class="table table-hover table-striped table-bordered">
	        <thead>
	         <tr> 
		      <th class="text-left">Region</th> 
	         </tr>
	        </thead>  
             <tbody>  

	        @foreach($brand_region as $data)
	           <tr>  
				 <td class="font-weight-bold  text-dark text-left"> 
						 {{$data->region_code}} - {{$data->region_name}} 
			     </td>
	           </tr>
	        @endforeach
            </tbody>	      
           </table>
          </div>    <!--card-body-->
         </div>  
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5--> 
       
	  <br>
	  <div class="col-md-12">
	   <h4 style="text-decoration: underline;">Manage Discount</h4> </div >  
									    {{ csrf_field() }}
        <table class="table table-bordered" id="myTable">
		 <thead>
		  <tr>
			<th style="width:20%; text-align: left;">Brand</th>
			<th style="width:15%; text-align: right;">Discount Type</th>
			<th style="width:15%; text-align: right;">Lower Range</th>
			<th style="width:20%; text-align: right;">Upper Range</th>
			<th style="width:25%; text-align: right;">Discount Value</th>
		</tr>
		 </thead>
		 
		 
			@php $i=0; @endphp
		 <tbody id="dynmic_row">
	 	 
		  @foreach($get_brand_details as $key =>  $details)	 
		  <tr id="row_{{$key}}">
			<td style="width: 30%; text-align: left;" id="mitem_{{$key}}" class=""> 
			 <label  maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" required> {{$details->brand_code}} -  {{$details->brand_name}} </label>
			</td>
			<td id="discounttype_{{$key}}" style="width: 10%; text-align: right" class="">
			   <label  maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" required> {{$details->discount_type ==1 ? "Percentage":"Amount"}} </label>
			</td> 
			<td id="lowerrange_{{$key}}" style="text-align: right">
			 <label maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" required> {{number_format($details->lower_range,2)}} </label>
			<td id="upperrange_{{$key}}" style="text-align: right">
			 <label maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" required> {{number_format($details->upper_range,2)}} </label>
			</td> 
			<td id="discountvalue_{{$key}}" style="text-align: right">
			 <label maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2 " required> {{$details->discount_value}} </label>
			</td>
			</tr>
		     @php $i=$key; @endphp
		   @endforeach
		 
	     </tbody>  
        </table> 
      </div><!-- form row--> 
       
	 </section> 
	 @endif
	 
	 @if($get_data->discount_on == 1)
    <section>
     <div class="form-row" id="product_wise"> 
       <div class="col-md-4">
	     <div class="position-relative form-group">
	      <label for="brand_distribution" class="ml-2 font-weight-bold">Distribution</label>
		  
		  <input readonly maxlength="11" name="cat_distribution" id="cat_distribution" placeholder="" type="text" value="{{$get_data->cat_distribution == 1 ? "Distributor" :
      	  ($get_data->cat_distribution == 2 ? "Route" : ($get_data->cat_distribution == 3 ? "Outlet" : "Key Account"))}}  " class="form-control" autocomplete="off"  > 
        </div>
       </div> 
	   @if($get_data->cat_distribution==2)
		    
	    <div class="col-md-4"  id="productwise_customer">
	     <div class="position-relative form-group">
	      <label for="brand_customer_segment" class="ml-2 font-weight-bold">Customer Segment</label>
		   
		<input maxlength="11" data-target="#categorysegment" data-toggle="modal" name="product_customer_segment[]" id="product_customer_segment" placeholder="" type="text" value="Click For Customer Segment" class="form-control" autocomplete="off" readonly>
        </div>
       </div>
	   
	    <div class="col-md-4"  id="productwise_region">   
	     <div class="position-relative form-group">
	      <label for="brand_region" class="ml-2 font-weight-bold">Region</label> 
		   <input maxlength="11" data-target="#categoryregion" data-toggle="modal" name="product_region[]" id="product_region" placeholder="" type="text" value="Click For Region" class="form-control" autocomplete="off" readonly>
         </div>
        </div>
        </div> 
		   
	   @endif
	     
	  <div class="modal fade mt-5"  id="categorysegment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
        <div class="modal-dialog mt-5 "  role="document">
         <div class="main-card mb-3 card">
          <div class="card-body">
           <table style="width: 100%;"  class="table table-hover table-striped table-bordered">
	        <thead>
	         <tr> 
		      <th class="text-left">Customer Segment</th>    
	         </tr>
	        </thead>  
             <tbody>  

	         @foreach($cat_customer_segment as $data)
	           <tr>  
				 <td class="font-weight-bold  text-dark text-left"> 
						 {{$data->customer_category_code}} - {{$data->customer_category_name}} 
			     </td>
	           </tr>
	        @endforeach
            </tbody>	      
           </table>
           </div> <!--card-body-->
		 </div>      <!--modal-dialog mt-5-->
		 </div>      <!--modal-dialog mt-5-->
		 </div>      <!--modal-dialog mt-5-->
	  
	   
	    <div class="modal fade mt-5"  id="categoryregion" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
        <div class="modal-dialog mt-5 "  role="document">
         <div class="main-card mb-3 card">
          <div class="card-body">
           <table style="width: 100%;"  class="table table-hover table-striped table-bordered">
	        <thead>
	         <tr> 
		      <th class="text-left">Region</th> 
	         </tr>
	        </thead>  
             <tbody>  

	        @foreach($cat_region as $data)
	           <tr>  
				 <td class="font-weight-bold  text-dark text-left"> 
						 {{$data->region_code}} -{{$data->region_name}} 
			     </td>
	           </tr>
	        @endforeach
            </tbody>	      
           </table>
           </div> <!--card-body-->
		 </div>      <!--modal-dialog mt-5-->
		 </div>      <!--modal-dialog mt-5-->
		 </div>      <!--modal-dialog mt-5-->
		       
		 <br>
		    <div class="col-md-12">
		   <h4 style="text-decoration: underline;">Manage Discount</h4></div>
									    {{ csrf_field() }}
        <table class="table table-bordered" id="myTable">
		 <thead>
		  <tr>
			<th style="width:20%; text-align: center;">Category</th>
			<th style="width:15%; text-align: center;">Discount Type</th>
			<th style="width:15%; text-align: center;">Lower Range</th>
			<th style="width:20%; text-align: center;">Upper Range</th>
			<th style="width:25%; text-align: center;">Discount Value</th>
		</tr>
		 </thead>
		  
			@php $i=0; @endphp
		 <tbody id="dynmic_row">
	 	 
		  @foreach($get_category_details as $key =>  $details)	 
		  <tr id="row_{{$key}}">
			<td style="width: 30%;" id="mitem_{{$key}}" > 
			  <label  maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" required>{{$details->category_name}} </label>
			</td>
			<td id="discounttype_{{$key}}" style="width: 10%;">
			   <label  maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" required> {{$details->discount_type ==1 ? "Percentage":"Amount"}} </label>
			</td> 
			<td id="lowerrange_{{$key}}">
			 <label maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" required> {{$details->lower_range}} </label>
			<td id="upperrange_{{$key}}">
			 <label maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" required> {{$details->upper_range}} </label>
			</td> 
			<td id="discountvalue_{{$key}}">
			 <label maxlength="11" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" required> {{$details->discount_value}} </label>
			</td>
			</tr>
		     @php $i=$key; @endphp
		   @endforeach
		 
	     </tbody>  
        </table> 
        
	  </section> 
	  @endif
		 
		   
	   </div> <!--main-card mb-3 card-->
       </div> <!--tab-pane tabs-animation fade show active-->
       </div> <!--tab-pane tabs-animation fade show active-->
        
     @include('theme_layout/footer')
   
	</div >      <!--modal fade mt-5-->   
 