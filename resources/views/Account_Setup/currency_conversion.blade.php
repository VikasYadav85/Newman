@include('theme_layout/header')
@include('theme_layout/nav')
 

    <style>

 .loadering{
    position: absolute;
    top:0px;
    right:0px;
    width:100%;
    height:100%;
    background-color:#978e8e63;
    background-size:115px;
    background-repeat:no-repeat;
    background-position:center;
    z-index:10000000;
	}
		</style>

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	
     <div>  
	  {{ request()->route('id') ? 'Edit ' : 'Add '}} Currency Conversion
	   
     </div>
    </div> <!-- end page title heading -->
    @php 
	$role=login_role_info();
	@endphp
    <div class="page-title-actions">
     <div class="d-inline-block dropdown">
	    <a  id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	 </div>
    </div> <!-- end page title action -->  
   </div> <!-- end page title wrapper -->
  </div>  <!-- end page app title -->            
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	  <h5 class="card-title"></h5>
	 <div class="loadering" style="display: none;"></div>

	  <form id="material_form" class="" onsubmit="return checkForm(this);" action="{{ route('currency_conversion_store') }}" method="post">
		 {{ csrf_field() }}
      <div class="form-group row">
 
	   <div class="col-md-4">
	   <div class="position-relative form-group">
		<label class="font-weight-bold ml-2"  for="comment" class="">Base Currency</label>
		 <input required maxlength="100" name="base_currency" id="base_currency_id"  type="text" class="form-control" value="{{$base_currency->currency_name}}-{{$base_currency->currency_notation}}" data-id="{{$base_currency->id}}" autocomplete="off" readonly>
		</div>       <!--position-relative form-group-->
	  </div>	

	  <div class="col-md-4"> 
	   <div class="position-relative form-group">
		<label class="font-weight-bold ml-2"  for="comment" class="">Change Date</label>
		 <input required maxlength="100" name="change_date" id="change_date"  type="date" class="form-control" value="" autocomplete="off" >
		</div>       <!--position-relative form-group-->
	  </div>
	  
	  <div class="col-md-4"> 
	   <div class="position-relative form-group">
		<label class="font-weight-bold ml-2"  for="comment" class="">Effective Date</label>
		 <input required maxlength="100" name="effective_date" id="effective_date"  type="date" class="form-control" value="" autocomplete="off" >
		</div>       <!--position-relative form-group-->
	  </div>
	  </div>
    
    <!--  add row --> 
      
     <!--for distributor-->  
	
	<div class="panel panel-footer" style="width: 100%;">
	 <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}" alt="Elite SoftLab" width="120" height="50">	
       <table class="table table-bordered" id="myTable" style="width:100%; overflow-x: auto; ">
        <thead>
         <tr> 
		   <th style="min-width:357px; text-align: center;">Currency </th>
		   <th style="min-width: 140px; text-align: center;">Notation</th>
		   <th style="min-width:19%; text-align: center;">Current Rate</th>
		   <th style="min-width: 100px; text-align: center;">Revised Rate In Base</th> 
		   <th style="text-align: center;">Revised Rate In Specific</th>
		   <th></th>
		   
		</tr>   
	   </thead>
 
	   <tbody id="dynmic_row">
		  @php 
           $i=0;
		  @endphp 
		@if(count($details) >0)
		 
		@foreach($details as $key=> $details_data)

		<tr id="row_{{$key}}"> 
	   <td id="curr_{{$key}}" style="max-width:357px;">
		    <select type="text" id="currency_name_{{$key}}" name="currency_name[]" class="form-control" >
			<option value=""></option>
			@foreach($currency as $currency_name)
			<option value="{{$currency_name->id}}" {{$details_data->currency_id == $currency_name->id  ? 'selected' : ''}} >{{$currency_name->currency_code}}-{{$currency_name->currency_name}}</option>
			@endforeach
		    </select>
 
		</td>
									
		<td id="nota_{{$key}}" >
		  <input  value="{{$details_data->notation}}" id="notation_{{$key}}" type="text" name="notation[]" class="form-control" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" readonly>
       </td>
			
		<td id="rate_{{$key}}">
			<input  value="{{$details_data->revised_rate_base}}" id="currect_rate_{{$key}}" type="text" name="currect_rate[]" class="form-control" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" readonly>
			<input  value="0.00" id="currect_rate1_{{$key}}" type="hidden" name="currect_rate1[]" class="form-control" >
 
		</td> 
		
		<td id="revised_base_{{$key}}">
		   <input  value="" id="revised_base_{{$key}}" type="text" name="revised_base[]" class="form-control revised_base" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		   <input  value="{{$details_data->revised_rate_base}}" id="revised_base1_{{$key}}" type="hidden" name="revised_base_names[]" class="form-control ">
		</td>
									
		<td id="revised_base_specific_{{$key}}">
			<label class="revised_base_specific font-weight-bold ml-2" id="revised_base_specific_{{$key}}" for="comment">{{$details_data->revised_rate_specific}}</label>
			<input  value="{{$details_data->revised_rate_specific}}" id="revised_specific_{{$key}}" type="hidden" name="revised_specific_names[]" class="form-control ">
			<input type="hidden" value="" name="revised_base_specific_name[]" id="revised_base_specific_name" class="form-control revised_base_specific_name" autocomplete="off">  
		</td>
		<td>
			 <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,{{$key}})">
			 <i class="fa fa-trash" aria-hidden="true" ></i></button>
		 </td>
        </tr>

		  @php
		 $j=$key;
		 @endphp

		@endforeach
		<input value="{{$j}}" id="inc" type="hidden" name="" class="form-control">				 
		 
		@else
	 
	   <tr id="row_0"> 
	   <td id="curr_0" style="max-width:357px;">
		    <select type="text" id="currency_name_0" name="currency_name[]" class="form-control" >
			<option value=""></option>
			@foreach($currency as $currency_name)
			<option value="{{$currency_name->id}}">{{$currency_name->currency_code}}-{{$currency_name->currency_name}}</option>
			@endforeach
		    </select>
 
		</td>
									
		<td id="nota_0" >
		  <input  value="" id="notation_0" type="text" name="notation[]" class="form-control" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" readonly>
       </td>
			
		<td id="rate_0">
			<input  value="0.00" id="currect_rate_0" type="text" name="currect_rate[]" class="form-control" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" readonly>
			<input  value="0.00" id="currect_rate1_0" type="hidden" name="currect_rate1[]" class="form-control" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
 
		</td> 
		
		<td id="revised_base_0">
		   <input  value="" id="revised_base_0" type="text" name="revised_base[]" class="form-control revised_base" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
 
		</td>
									
		<td id="revised_base_specific_0">
			<label class="revised_base_specific font-weight-bold ml-2" id="revised_base_specific_0" for="comment"></label>
			<input type="hidden" value="" name="revised_base_specific_name[]" id="revised_base_specific_name" class="form-control revised_base_specific_name" autocomplete="off">  
		</td>
		<td>
		   <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,0)">
		   <i class="fa fa-trash" aria-hidden="true" ></i></button>
		 </td>
        </tr>
		 
		@endif
		 
	   </tbody>
	   </table>
	      <td>
			<button type="button" class="btn btn-primary font-weight-bold text-white addRow" id="sales_order_addrow">
			  <i class="fa fa-plus  text-white " aria-hidden="true"></i>  ADD
			</button>
		 </td>      
	   
   	  </div> 
	 
   <!-- hidden fielde-->
		 
	   
              
    <!--  End add row -->	
	 <div class="full-width-box">
	 </div>
       <center>
         
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
		 
			  <a href="{{route('currency_conversion_list')}}" class="mt-3 btn btn-danger ml-2 btn-secondary  btn-lg">Cancel</a>   
		</center>
      </form>
     </div>       <!--card-body-->
    </div>     <!--main-card mb-3 card-->
   </div>     <!--tab-pane tabs-animation fade show active-->
  </div>    <!--tab-content-->.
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

		
	 jq("#back").click(function(){
		   window.history.back();
	 })
	 
	$('#currency_name_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
 
	// $("#get_material_0").prop("disabled", true);
	 /* THIS IS FOR ROLE */
      
	$("#currency_name_0").change(function(){
		
	    var currency_name_0 = jq('#currency_name_0').val();
     
	     notation(currency_name_0);

	});

		function notation(currency_name_0)
			{
				jq.ajax({
				url: "{{ URL('notation') }}"+"/" +currency_name_0,       
				type:"GET",
				success:function(respons)
				{
                     
					 $('#notation_0').val(respons.currency_notation);
 				}
			});
			}

	 
	});
   
<!--row calculation-->
// jq('tbody').delegate('.quantity,.price','keyup',function(){
//     $('#submit').prop('disabled', true);
	
// })
jq('tbody').delegate('.revised_base','focusout',function(){

     jq('#img').show();
	 $('.loadering').show();

	 var gst=0;
	 var exc=0;
	 var per=100;
     var tr=jq(this).parent().parent();
     let revised_base=tr.find('.revised_base').val();
	//   tr.find('.revised_base').prop('readonly', true);
 
	/* End discount section */ 
	
	if(revised_base==''){
       
         reset_value();
		  function reset_value(){
		  tr.find('.revised_base_specific').val('');
		  tr.find('.revised_base_specific_name').val('');
          
	   }
		
	}
	else
	{     
 
    	   var total=(1/revised_base);
           
	 }
	//  alert(total);
		
	 setTimeout(function(){
             
					  var total_value1 = total.toLocaleString(
						  undefined, 
						  { minimumFractionDigits: 2 }
						  );
					   tr.find('.revised_base_specific').text(total_value1);
					   tr.find('.revised_base_specific_name').val(total);
					//    tr.find('.ldiscount').text('0.00');
    
			  }, 1000);

		setTimeout(function(){
			tr.find('.revised_base_specific').prop('readonly', false);
		    calculate();  
			jq('#img').hide();
		$('.loadering').hide();
		}, 1000);
		$('#submit').prop('disabled', false);
 
    });
	
<!-- reset value-->
	
	
<!--total calculation-->
   function calculate(){
	 var ftotal=0;
	  
<!-- total calculation-->
   setTimeout(function(){
   jq('.revised_base_specific_name').each(function() {
   var total=jq(this).val()-0;
   ftotal+=total;
   });
   var total_value = ftotal.toLocaleString(
   undefined, 
     { minimumFractionDigits: 2 }
    );
 
   }, 200);
 		
} 

<!--end calculation	-->	
<!--add row	-->	
    inc =  jq('#inc').val();
	var i=inc;
 
    jq('.addRow').on('click',function(){
		 i++;
		addRow(i);
        var row=0;
      });
 
    function addRow(value){
      
      var trm='<tr id="row_'+value+'">'+ 
        '<td style="max-width:357px;" id="curr_'+value+'"><select type="text" id="currency_name_'+value+'"  name="currency_name[]" class="form-control  " ></td>'+
		
        '<td id="nota_'+value+'" style="width: 10%;"><input  type="text" value="" id="notation_'+value+'" name="notation[]" class="form-control " autocomplete="off" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" readonly></td>'+
		
        '<td id="rate_'+value+'"><input  type="text" value="0.00" id="currect_rate_'+value+'" name="currect_rate[]" class="form-control" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" readonly><input  type="hidden" value="0.00" id="currect_rate1_'+value+'" name="currect_rate1[]" class="form-control" autocomplete="off" ></td>'+
		
        '<td id="revised_base_'+value+'"><input  type="text" value="" id="revised_base_'+value+'" name="revised_base[]" class="form-control revised_base" autocomplete="off" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"></td>'+
		
        '<td id="revised_base_specific_'+value+'"><label style="max-width: 100px;" class="font-weight-bold ml-2 revised_base_specific" id="revised_base_specific_'+value+'" for="comment"> </label><input  type="hidden" value="" id="revised_base_specific_name_'+value+'" name="revised_base_specific_name[]" class="form-control revised_base_specific_name"> </td>'+
		 '<td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row').append(trm);
	  
		<!--getting material name-->
		    get_curreny(value);
			    
		<!--getting material uom-->	
		    $('#currency_name_'+value+'').change(function(){
				 
			 var currency_name =  jq('#currency_name_'+value+'').val();
		       notation_add(currency_name,value);
			//    reset_value1(value);
		       calculate();
		  });
			 
	 };	

   <!--end add row	-->
  
   function notation_add(currency_name,value)
			{
				jq.ajax({
				url: "{{ URL('notation') }}"+"/" +currency_name,       
				type:"GET",
				success:function(respons)
				{
                    $('#notation_'+value+'').val(respons.currency_notation);
 				}
			});
			}

<!--get_material_name-->
function get_curreny(value){

	  jq.ajax({
      url: "{{ URL('get_currency/') }}",
      type:"GET",
      success:function(respons){
		 
        if(respons){
		
		        jq('#currency_name_'+value+'').html(respons);
						  
				$('#currency_name_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#currency_name_'+value+'')[0].sumo.reload();
			}

			
      }
   });
 }

  
<!-- reseting Value-->
// function reset_value1(row){
        
//            document.getElementById('price_'+row+'').value ='';
// 		   document.getElementById('lprice_'+row+'').innerHTML='';
		 
// }
	 
 <!-- Deleting row-->
 function deleteRow(r,row) {

		$('.loadering').show();
	 
        if(row==0){
				Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
				$('.loadering').hide();
  
        }
		else
		{
	
			
       calculate();
		
	   setTimeout(function(){	 			 
				 $('.loadering').hide();
				 }, 700);
      var i = r.parentNode.parentNode.rowIndex;
	   
      document.getElementById("myTable").deleteRow(i);
	   
	}

}    
		
</script>	


    

	

