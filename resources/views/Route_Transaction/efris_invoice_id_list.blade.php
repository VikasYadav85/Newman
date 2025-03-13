@include('theme_layout/header')
 @include('theme_layout/nav')
    <style>
    .text-center {
     text-align: center;
     }
    .modal-body{
     max-width: 1500px;
     overflow-x: auto !important;
     }
	  .container{
	   max-width:150%;
     overflow-x: auto !important;
     }
    </style>

   <div class="app-main__outer">
    <div class="app-main__inner">
	<br>
      <div class="app-page-title">
       <div class="page-title-wrapper">
	   
        <div class="page-title-heading">
      <div  class=" mb-2">EFRIS Return Invoice List 
      @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
       @elseif(Session::has('alertMessage'))
			<input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
		  @endif 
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
   </div>
  </div>        <!--page-title-wrapper-->
</div>          <!--app-page-title-->  

  <div class="main-card mb-3 card">
   <div class="card-body">
    <!-- date filte-->
    
	  
	<div class="form-row">
	 <input type="hidden" class="form-control" name="report_with" id="report_with" value="2" autocomplete="off">
    <div class="col-md-4" id="myDatepicker4">
	 <label for="" class="font-weight-bold mb-2">Enter FDN Number</label>
		 <input type="text" class="form-control" name="invoice" id="invoice" value="" autocomplete="off">
	</div> 
	</div>
	</br> 
	 
	<div class="full-width-box text-center mt-3">
	  <div class="col-md-12 text-center"> 
		<button id="submit1" class="mt-3 btn btn-primary btn-lg">Search</button>
		 
		</div>	
     </div>	
	 
  <br><br>
 
   <form id="" class="" action="{{ route('efris_invoice_id_list') }}" method="post">
    {{ csrf_field() }}
     <input autocomplete="off" name="invoice1" id="invoice1" value="s" type="hidden">
       
        <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
        </form>   
       <div class="container" id="report_data">	
      </div>
    

  
      
     
          <form id="demo" style="display:none; " class="" action="{{ route('efris_invoice_id_store') }}" method="post">
			{{ csrf_field() }}
      <div  class=""  id="sales_body_id" > 
      </div>
              
        <div class="full-width-box text-center">	   
        @if(request()->route('id'))
        @else
        <button id="submit" class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Save</button>
        @endif
        <a href=" " class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>   
                  
        </div>
		  </form>	 
     
   </div>
 </div>
 </div>
	@include('theme_layout/footer')	
    <script>
     var jq = $.noConflict();
       jq(document).ready(function(){  
      $("#submit1").click(function(){ 
        
        var invoice = jq('#invoice').val();
        jq('#invoice1').val(invoice);
	     
        var invoice = jq('#invoice').val();
	if(invoice=='' || invoice==null)
	  {
		  invoice='s';
	  }
	 // alert(invoice);
  ifris_details(invoice);
	  
   });
   
   
	function ifris_details(invoice)
	{
	  jq.ajax({
      url: "{{ URL('list_t108_ifris_details/') }}"+"/"+invoice,      
      type:"GET",
      success:function(respons)
         { 
			 if(respons){ 
				var data = jQuery.parseJSON(respons);
				$('#report_data').html(data.html);
				var  no_data= jq('#no_data').text();
				 if(no_data)
				   jq('#export').hide();
				 else
                   jq('#export').hide();						
			  }  
	        }
		  }); 
	    }
      
      
    jq('#sales_body_id').delegate('.quantity','keyup',function(){ 
        var tr=jq(this).parent().parent();
        var quantity=tr.find('.quantity').val();
      /*   var uniteprice=tr.find('.uniteprice').text();
        var vat=tr.find('.vat').text();
        var netamount=tr.find('.netamount').text();
        var totalamount=tr.find('.totalamount').text();
       
        var  total_amount = (Number(quantity) * Number(uniteprice));

        alert(total_amount); 
		    */

      if(quantity==''){ 
        reset_value();
       function reset_value(){
          tr.find('.totalamount').text('');
           tr.find('.vat').val('');
           tr.find('.net_amount').val('');
           tr.find('.totala').val('');
        
          tr.find('.netamount').text('');
          tr.find('.vattd').text(''); 
         // tr.find('.lvat').text('');
        }
      
        }
      else{ 
          var price=tr.find('.price').val();
      
     /*  const options = { 
          minimumFractionDigits: 2,
          maximumFractionDigits: 2 
        }; */
     //   const formatted = Number(price).toLocaleString('en', options); 
       // tr.find('.lprice').text(formatted);
  
        <!--calculate vat for setting in input-->
             
          var totals=(quantity*price);
          var vats=(totals-totals/1.18);
          var vat_v = vats.toFixed(2);
            //  tr.find('.totalamount').text(totals);
              tr.find('.totala').val(totals);
            //  tr.find('.vattd').text(vats);
              tr.find('.vat').val(vat_v); 
          <!--for lebel -->
          
                var total_value1 = totals.toLocaleString(
                    undefined, 
                    { minimumFractionDigits: 2 }
                    );
                tr.find('.totalamount').text(total_value1);
              
                var vat_value1 = vats.toFixed(2);
                tr.find('.vattd').text(vat_value1);

                var net_am=(totals-vat_value1);
                   // alert(net_am);
                   var net_value1 = net_am.toLocaleString(
                    undefined, 
                    { minimumFractionDigits: 2 }
                    );
               // var net_value1 = net_am.toFixed(2);
                tr.find('.netamount').text(net_value1);
                tr.find('.net_amount').val(net_am); 
                
                //var invoice_total=tr.find('.invoice_amount_total').text();
          //   alert(invoice_total);
          <!--getting stored vat-->
       
        /*   var net_amount=(total-get_vat);
          tr.find('.net_amount').val(net_amount); */
          }
        calculate();  
    });

    function calculate(){
	 var ftotal=0;
	 var fgross=0;
	 var fprice=0;
	 var fnet_total=0;
   var fnet_totals=0;
	 var fvat=0;
<!-- total calculation-->
        setTimeout(function(){
                        
                  jq('.totala').each(function() {
                  var total=jq(this).val()-0;
			      ftotal+=total;
			 
                     });
                   /*   var total_values = ftotal.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                    ); */
                    var total_values = ftotal.toFixed(2);
                    var total_f = ftotal.toFixed(2);
                    //alert(total_values);
                   document.getElementById("invoice_amount_total").innerHTML  = total_values;
                   document.getElementById("gross_amount_total").innerHTML  = total_values;

				          document.getElementById("invoice_amount_totali").value = total_f;
                   
               }, 200);

			  
  <!-- vat total-->
   setTimeout(function(){
   jq('.vat').each(function() {
   var vat_total=jq(this).val()-0;
  
   fvat+=vat_total;
	});
	 /* var vat_values = fvat.toLocaleString(
     undefined, 
     { minimumFractionDigits: 2 }); */
     var vat_values = fvat.toFixed(2);
     var demosss = fvat.toFixed(2);
    // alert(vat_values);
     document.getElementById("vat_amount_total").innerHTML  = vat_values;
     document.getElementById("vat_amount_totali").value = demosss;
     }, 200);

	 <!-- net total-->
	   setTimeout(function(){
       jq('.net_amount').each(function() {
       var net_total=jq(this).val()-0;
       fnet_total+=net_total;
		});
	  /*  var net_total_values = fnet_total.toLocaleString(
       undefined, 
       { minimumFractionDigits: 2 }); */
       var net_total_values = fnet_total.toFixed(2);
     var fnet_totals = fnet_total.toFixed(2);
	  
       document.getElementById("net_amount_total").innerHTML  = net_total_values;
       document.getElementById("net_amount_totali").value = fnet_totals;
       }, 200);
				 
   		
    } 
 

    $(document).on('click', '.invoice_value_report_modal', function(e) {
        
        e.preventDefault();
    var mat_id  = $(this).attr('data-customer-id');
	  jq.ajax({
      url: "{{ URL('efris_route_invoice_return/') }}"+"/"+mat_id,      
      type:"GET",
      success:function(respons)
         { 
			 if(respons){ 
				var data = jQuery.parseJSON(respons);
				$('#sales_body_id').html(data.html);
        $('#route_id').val(data);
				var  no_data1= jq('#demo').text();
				 if(no_data1)

				   jq('#demo').show();
				 else
                   jq('#demo').show();						
			  }  
	        }
		  }); 
	    });

      jq('#sales_body_id').delegate('.validqty','keyup',function(){ 
        var tr=jq(this).parent().parent();
        var validqty=tr.find('.validqty').val();
        var valid_hiddenqty=tr.find('.valid_hiddenqty').val();
 
        if(Number(validqty)>Number(valid_hiddenqty))
		 {
			 Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Enter Qty Greater Than current Qty!',
				})
		    
	       document.getElementById("submit").disabled = true;
		 }
		 else
		 {
		  document.getElementById("submit").disabled = false;
	     }
      });
      

/* 
$("#ura_argest_type").click(function(){
		var ura_argest_type =$('#ura_argest_type'). val();
		if(jQuery.inArray("104", ura_argest_type) !== -1){
			$(".ura_remark").show();
		}
		else{
			$(".ura_remark").hide();
		}
		
	}); */
  @if(Session::has('successMessage'))
			var toster=jq('#toster_id').val();
			if(toster!=''){
			Swal.fire({
			 
        icon: 'success',
			title: ''+toster,
		//	showConfirmButton: false,
      showCancelButton: false,
   //confirmButtonColor: '#3085d6',
    // cancelButtonColor: '#d33',
     confirmButtonText: 'Ok'
		/* 	icon: 'success',
			title: ''+toster,
			showConfirmButton: false,
			timer: 2000 */
			})
			}
      @elseif(Session::has('alertMessage'))
			var toster=jq('#toster_id').val();
			if(toster != ''){
			Swal.fire({
			 
       	 
			icon: 'error',
			title: ''+toster,
		//	showConfirmButton: false,
      showCancelButton: false,
  //confirmButtonColor: '#3085d6',
 // cancelButtonColor: '#d33',
  confirmButtonText: 'Ok'
       
			//timer: 4000
		/* 	icon: 'warning',
			title: ''+toster,
			showConfirmButton: false,
			timer: 4000 */
			})
			}
			{{ Session::forget('alertMessage') }}

		@endif
   
		 
	   }); 
   /*   <!-- reseting Value-->
    	 function reset_value1(r){ 
		        document.getElementById('net_amount'+r+'').value ='';
				 <!--for lebel-->
				document.getElementById('vat'+r+'').value='';
		       
		        document.getElementById('totala'+r+'').value='';
				;
		     } */
     <!-- Deleting row-->
  function deleteRow(r) {
	 
        if(r==0){
            Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
        }
		else{
       // calculate();
      var i = r.parentElement.parentElement.rowIndex;
     document.getElementById("myTable").deleteRow(i);
		}
}
   </script>			
    			