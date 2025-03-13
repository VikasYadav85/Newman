<!-- WAREHOUSE DROPDOWN START -->
@if($type=='warehouse')
  @if(count($warehousedata)>1)
            <div class="col-md-4" >
                 <div class="position-relative form-group">
                   <label for="select_warehouse" class="font-weight-bold"> Warehouse</label> 
                      <select class="mb-2 form-control warehouse" name="warehouse" id="warehouse_id" >
                           <option value=""> </option>
                           @foreach($warehousedata as $warehouse_name)
                             <option value="{{$warehouse_name->id}}">{{$warehouse_name->warehouse_code}} - {{$warehouse_name->warehouse_name}}  </option>
                           @endforeach
                        </select>
                  </div>         <!--position-relative form-group-->
            </div> 
          @else
          <input  maxlength="120" readonly name="warehouse" id="warehouse_id"  type="hidden" class="form-control" value="{{ (isset($warehousedata[0]) ? $warehousedata[0]->id : '') }}" autocomplete="off" required>
    @endif
@endif

<!-- WAREHOUSE DROPDOWN END -->

<!-- ROUTE DROPDOWN START -->

@if($type=='route')
   @if(count($routedata)>1)
       <div class="col-md-4"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Route<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		         <select class="mb-2 form-control country1" name="route" id="routename" required >  
                     <option value=""> </option>
                        @foreach($routedata as $routename)
                        <option value ="{{$routename->id}}-{{$routename->warehouse_id}}">{{$routename->route_code}} - {{ucfirst($routename->route_name)}}</option>
                        @endforeach
			    </select>
	    	</div>       <!--position-relative form-group-->
		</div>
     @else
         @if(count($routedata))
           <input  maxlength="120" readonly name="route" id="routename"  type="hidden" class="form-control" value="{{ isset($routedata[0]) ? $routedata[0]->id.' - '.$routedata[0]->warehouse_id  : ''}}" autocomplete="off" required>
         @endif
       @endif
@endif

<!-- ROUTE DROPDOWN END -->

<!-- REGION DROPDOWN START -->

@if($type=='region')

   @if(count($regiondata)>1)
       <div class="col-md-4"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Region<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		         <select class="mb-2 form-control country1" name="region" id="region" required >  
                     <option value=""> </option>
                        @foreach($regiondata as $region)
                        <option value ="{{$region->id}}">{{$region->region_code}} - {{ucfirst($region->region_name)}}</option>
                        @endforeach
			    </select>
	    	</div>       <!--position-relative form-group-->
		</div>
     @else
          <input  maxlength="120" readonly name="region" id="region"  type="hidden" class="form-control" value="{{(isset($regiondata[0])? $regiondata[0]->id : '')}}" autocomplete="off" required>
       @endif
@endif

<!-- REGION DROPDOWN END -->


<!-- DISTRIBUTOR DROPDOWN START -->

@if($type=='distributor')
   @if(count($distributordata)>1)
       <div class="col-md-4 distributer_div"> 
		   <div class="position-relative form-group">
		      <label class="font-weight-bold ml-2" for="route" class="">Distributor<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		         <select class="mb-2 form-control country1" name="distributor" id="distributor" required >  
                     <option value=""> </option>
                        @foreach($distributordata as $distributor)
                        <option value ="{{$distributor->id}}">{{$distributor->customer_code}} - {{ucfirst($distributor->customer_name)}}</option>
                        @endforeach
			    </select>
	    	</div>       <!--position-relative form-group-->
		</div>
     @else  
          <input  maxlength="120" readonly name="distributor" id="distributor"  type="hidden" class="form-control" value="{{(isset($distributordata[0]) ? $distributordata[0]->id : '')}}" autocomplete="off" required>
       @endif
@endif

<!-- DISTRIBUTOR DROPDOWN END -->

<!-- DISTRIBUTOR DROPDOWN START -->

@if($type=='sales_area')
   @if(count($sales_areadata)>1)
       <div class="col-md-4 distributer_div"> 
		   <div class="position-relative form-group">
		      <label class="font-weight-bold ml-2" for="route" class="">Sales Area<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		         <select class="mb-2 form-control country1" name="salesarea" id="salesarea" required >  
                     <option value=""> </option>
                        @foreach($sales_areadata as $sales_are)
                        <option value ="{{$sales_are->id}}">{{$sales_are->sales_area_code}} - {{ucfirst($sales_are->sales_area_name)}}</option>
                        @endforeach
			    </select>
	    	</div>       <!--position-relative form-group-->
		</div>
     @else  
          <input  maxlength="120" readonly name="salesarea" id="salesarea"  type="hidden" class="form-control" value="{{(isset($sales_areadata[0]) ? $sales_areadata[0]->id : '')}}" autocomplete="off" required>
       @endif
@endif

<!-- DISTRIBUTOR DROPDOWN END -->

<!-- SALESMAN DROPDOWN START -->

@if($type=='salesman')
   @if(count($salesmandata)>1)
       <div class="col-md-4 "> 
		   <div class="position-relative form-group">
		      <label class="font-weight-bold ml-2" for="route" class="">Salesman<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		         <select class="mb-2 form-control country1" name="salesman_id" id="salesman_id" required >  
                     <option value=""> </option>
                     @foreach($salesmandata as $salesmanname)
                     <option value ="{{$salesmanname->id}}">{{$salesmanname->salesman_code}} - {{$salesmanname->salesman_name}}</option>
                     @endforeach
			    </select>
	    	</div>       <!--position-relative form-group-->
		</div>
     @else  
          <input  maxlength="120" readonly name="salesman_id" id="salesman_id"  type="hidden" class="form-control" value="{{(isset($salesmandata[0]) ? $salesmandata[0]->id : '')}}" autocomplete="off" required>
       @endif
@endif

<!-- SALESMAN DROPDOWN END -->

<!-- CUSTOMER  DROPDOWN  START -->

@if($type=='customer')
   @if(count($customerdata)>1)
   <div class="col-md-4"> 
		<div class="position-relative form-group ">		   		  
		  <label class="font-weight-bold ml-2" for="customer" class="">Customer<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
               </label>
	        <select  class="mb-6 form-control" name="customer" id="customer" required > 
		     
			   <option value=""> </option>
			    @foreach($customerdata as $customername)
		        <option value ="{{$customername->id}}">{{$customername->customer_code}} - {{$customername->customer_name}}</option>
		        @endforeach
		     
		    </select>
	      </div>
          </div> 
     @else  
          <input  maxlength="120" readonly name="customer" id="customer"  type="hidden" class="form-control" value="{{(isset($customerdata[0]) ? $customerdata[0]->id : '')}}" autocomplete="off" required>
       @endif
@endif

<!-- CUSTOMER DROPDOWN END -->

@if($type=='vender')
   @if(count($venderdata)>1)
   <div class="col-md-4"> 
		<div class="position-relative form-group ">		   		  
		  <label class="font-weight-bold ml-2" for="vender" class="">Vender<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
               </label>
	        <select  class="mb-6 form-control" name="vender" id="vender" required > 
		     
			   <option value=""> </option>
			    @foreach($venderdata as $vendername)
		        <option value ="{{$vendername->id}}">{{$vendername->supplier_code}} - {{$vendername->supplier_name}}</option>
		        @endforeach
		     
		    </select>
	      </div>
          </div> 
     @else  
          <input  maxlength="120" readonly name="vender" id="vender"  type="hidden" class="form-control" value="{{(isset($venderdata[0]) ? $venderdata[0]->id :'')}}" autocomplete="off" required>
       @endif
@endif