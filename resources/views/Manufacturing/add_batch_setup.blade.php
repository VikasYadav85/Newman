@include('theme_layout/header')
@include('theme_layout/nav')
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="path-to-sumoselect/sumoselect.min.css" rel="stylesheet">
<script src="path-to-sumoselect/jquery.sumoselect.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-timepicker/1.11.16/jquery.timepicker.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-timepicker/1.11.16/jquery.timepicker.min.js"></script>


<style>

.carousel-control-next-icon,
.carousel-control-prev-icon {
  filter: invert(1);  
  height:15px;
  width:15px;  
}  
a.carousel-control-next,
a.carousel-control-prev{
	padding-left:50px;
	Height:50px; 
  width: 50px;  
} 

</style>

<div class="app-main__outer">
  <div class="app-main__inner">
   <div class="app-page-title">
     <div class="page-title-wrapper">
       <div class="page-title-heading"> 
          <div>
          Add Batch Setup       
		  @php 
		    $year='';
		    $month='';
		    $performance_chart='';
			$i = 0;
			 
          @endphp
        @if(request()->route('all_route'))  

          @php           
            $performance_chart = Session::get('get_data_chart');
          @endphp

        @else   
        @php
        $final_chart = ''; 
        @endphp
        @endif	
          </div>  
		  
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


   
 
  <!--app-page-title-->   
  <div class="main-card mb-3 card">
   <div class="card-body">
    

   <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('create_save') }}" method="post" enctype="multipart/form-data">
			{{ csrf_field() }}
    <div class="form-row">
     <div class="col-md-4">
       <div class="position-relative form-group"><label for="year" class="font-weight-bold mb-2">Material Type</label>

		 <select class="mb-2 form-control materealtype" name="materealtype" id="materealtype" style="appearance: none;">
             <option>Please Select</option>
             @if(!empty($data))

                 @foreach($get_data as $get_datas)
                    <option {{$get_datas->id==$data[0]->mat_type ? 'selected':''}} value="{{$get_datas->id}}">{{$get_datas->material_code}}-{{$get_datas->type}}</option>
                 @endforeach

             @else

                @foreach($get_data as $get_datas)
                    <option value="{{$get_datas->id}}">{{$get_datas->material_code}}-{{$get_datas->type}}</option>
                @endforeach

             @endif

			  </select>  <!---->
        <input class="mb-2 form-control" type="hidden" name="updated_id" value="{{request()->route('id') }}" /> 

	   </div>              
     </div>
			 <!---->								
    <div class="col-md-4">
      <div class="position-relative form-group">
         <label for="select_warehouse" class="font-weight-bold mb-2">Numeric/Alphanumeric</label> 
		 <select class="mb-2 form-control" name="alphanumeric" id="Numeric" style="appearance: none;">

              <option>Please Select</option>
              @if(!empty($data))
				        <option {{'numeric'==$data[0]->batch_type ? 'selected':''}} value='numeric'>Numeric</option>
				        <option {{'Alphanumeric'==$data[0]->batch_type ? 'selected':''}} value="Alphanumeric">Alphanumeric</option>
              @else

                <option value='numeric'>Numeric</option>
				        <option value="Alphanumeric">Alphanumeric</option>
              
              @endif

	    </select>  


	      </div> 
	      </div>
     </div>
        
<div id="carouselExampleControls" class="carousel" data-interval="false">     
  @php $j=0; @endphp
  <div class="carousel-inner"> 
  
  @if(!empty($data))

      @php
       $none='';
      @endphp

  @else
      @php
      $none='display:none';
      @endphp

  @endif


  </div>
 </div>
 <br></br>
 <div class="overflow-visible overflow-x-auto" >
		 {{--  id="data-table  --}}
        <table class="table table-bordered data-table" id="myTable" style="width:100% !important; {{$none}} ;">
          <thead>
            <tr>
              <th style="width:50px;">Particular</th>
              <th style="width:80px;">Input Field</th>
              <th style="width:40px;">Current Number</th>
              <th style="width:50px;">Status</th>
             </tr>
           </thead>
           <tbody>  
           <tr>
              <td><h4 style="text-align: left;">Batch Number</h4></td>
              <td><input class="mb-2 form-control input_field " type="text" name="input_field[]"id="input_field" value="@if(!empty($data)) {{$data[0]->batch_input_field}} @else  @endif" /></td> 
              <td><input  class="mb-2 form-control" type="text" name="current_number[]" value="{{$last_code}}"/></td>
              <td> <select class="mb-2 form-control status11" name="status[]" id="status" >
				      <option ></option>

              @if(!empty($data))
				        <option {{'active'==$data[0]->status ? 'selected':''}} value='active'>Active</option>
				        <option {{'inactive'==$data[0]->status ? 'selected':''}} value="inactive">Inactive</option>
              @else

                 <option value='active'>Active</option>
				         <option value="inactive">Inactive</option>
              
              @endif

				    
	            </select>  </td>
          </tr>

           <tr>
               <td><h4 style="text-align: left;">Manufacturing Date</h4></td>
                          <td>
                            {{--  <input type="date" class="form-control" name="input_field[]" id="expiry_date" value="@if(!empty($data)){{$data[1]->batch_input_field}}@else  @endif" autocomplete="off">  --}}
                          </td>
              <td>
                {{--  <input  class="mb-2 form-control" type="text" name="current_number[]" value=" " />  --}}
              </td>
              <td> <select class="mb-2 form-control status11" name="status[]" id="status" >
				      <option ></option>

              @if(!empty($data) && count($data) > 1)
              <option {{'active' == $data[1]->status ? 'selected' : ''}} value='active'>Active</option>
              <option {{'inactive' == $data[1]->status ? 'selected' : ''}} value="inactive">Inactive</option>
          @else

                 <option value='active'>Active</option>
				         <option value="inactive">Inactive</option>
              
              @endif
	            </select>  </td>
          </tr>
         
      <tr>
    <td><h4 style="text-align: left;">Manufacturing Time</h4></td>
    <td>
    {{--  <input class="mb-2 form-control " type="time" name="input_field[]" value="@if(!empty($data)){{$data[2]->batch_input_field}}@else  @endif" id="time_field" />  --}}
</td>

    <td>
      {{--  <input class="mb-2 form-control" type="text" name="current_number[]" value=" " />  --}}
    </td>
    <td>
    
        <select class="mb-2 form-control status11" name="status[]" id="status">
            <option></option>
            @if(!empty($data) && count($data) > 2)
            <option {{'active' == $data[2]->status ? 'selected' : ''}} value='active'>Active</option>
            <option {{'inactive' == $data[2]->status ? 'selected' : ''}} value="inactive">Inactive</option>
        @else

                 <option value='active'>Active</option>
				         <option value="inactive">Inactive</option>
              
              @endif
        </select>
    </td>
</tr>

         <tr>
               <td><h4 style="text-align: left;">Expiry Date</h4></td>
                <td>
                  {{--  <input type="date" class="form-control" name="input_field[]" id="expiry_date" value="@if(!empty($data)){{$data[3]->batch_input_field}}@else  @endif" autocomplete="off">  --}}
                </td>
                <td>
                  {{--  <input  class="mb-2 form-control" type="text" name="current_number[]" value=" " />  --}}
                </td>
               <td> <select class="mb-2 form-control status11" name="status[]" id="status" >
				      <option ></option>
              @if(!empty($data) && count($data) > 3)
              <option {{'active' == $data[3]->status ? 'selected' : ''}} value='active'>Active</option>
              <option {{'inactive' == $data[3]->status ? 'selected' : ''}} value="inactive">Inactive</option>
          @else

                 <option value='active'>Active</option>
				         <option value="inactive">Inactive</option>
              
              @endif
	            </select>  </td>
        </tr>
       <tr>
          <td><h4 style="text-align: left;">Supplier Batch Number</h4></td>
          <td>
            {{--  <input class="mb-2 form-control input_field" type="text" name="input_field[]" id="" value="@if(!empty($data)){{$data[4]->batch_input_field}}@else  @endif" />  --}}
          </td>
          <td>
            {{--  <input class="mb-2 form-control" type="text" name="current_number[]" value=" " />  --}}
          </td>
       <td> <select class="mb-2 form-control status11" name="status[]" id="status" >
				      <option ></option>
              @if(!empty($data) && isset($data[4]))
              <option {{'active' == $data[4]->status ? 'selected' : ''}} value='active'>Active</option>
              <option {{'inactive' == $data[4]->status ? 'selected' : ''}} value="inactive">Inactive</option>
          @else
                 <option value='active'>Active</option>
				         <option value="inactive">Inactive</option>
              
              @endif
	            </select>  </td>
     </tr>

          </tbody>
             </table>
      {{--  <button id="add-row">Add Row</button>  --}}

	</div>
      @if(request()->route('id')) 
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit1" >Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit1 " style="margin-left: 49% !important;">Save</button> 
			@endif

</form>
</div> 
</div> 
     
</div> 
  
@include('theme_layout/footer')	   

</div>

//<script src="{{ asset('public/js/batch_setup.js') }}"></script>


<script>
  @if(request()->route('id'))
       document.getElementById("Numeric").style.pointerEvents = "none";
        document.getElementById("materealtype").style.pointerEvents = "none";
        
    @endif
  $('.materealtype').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});



</script>


	
    			