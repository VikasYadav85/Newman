<div class="app-wrapper-footer">
 <div class="app-footer">
  <div class="app-footer__inner">
   
   <div class="app-footer-right">
		<span>Copyright @ EliteSale</span>
		
   </div>
   
  </div>     <!--app-footer__inner-->
 </div>     <!--app-footer-->
</div>      <!--app-wrapper-footer-->  
</div>
</div>
</div>

 <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
 <script>
    var jq = $.noConflict();
    jq(document).ready(function(){
    @if(Session::has('NotPermission'))
    var toster1=jq('#universalnot_permission').val();
    if(toster1!=''){
        Swal.fire({
          
          icon: 'error',
          title: ''+toster1,
          showConfirmButton: false,
          timer: 2000
            })
        }
         {{ Session::forget('NotPermission') }}
        
    @endif

    @if(Session::has('system-cache-clear'))
    var toster1=jq('#universalcache_cleared').val();
    if(toster1!=''){
        Swal.fire({
          
          icon: 'success',
          title: ''+toster1,
          showConfirmButton: false,
          timer: 2000
            })
        }
         {{ Session::forget('system-cache-clear') }}
        
    @endif
    
    });
    
    
</script>
<script type="text/javascript" src="{{ url('../public/js/fancy.min.js')}}"></script> 
 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script type="text/javascript" src="{{ url('../public/js/jquery.sumoselect.js')}}"></script> 
<script type="text/javascript" src="{{ url('../public/js/sweetalert2.all.min.js')}}"></script> 

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.0.0/jquery.magnific-popup.min.js"></script>

<script type="text/javascript" src="{{ url('../public/js/datatables.net/js/jquery.dataTables.min.js')}}"></script>
<script type="text/javascript" src="{{ url('../public/js/datatables.net-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script type="text/javascript" src="{{ url('../public/js/datatables.net-responsive/js/dataTables.responsive.min.js')}}"></script>
<script type="text/javascript" src="{{ url('../public/js/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js')}}"></script>
 

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
 

<script type="text/javascript" src="{{ url('../public/js/app.js')}}"></script>
<script type="text/javascript" src="{{ url('../public/js/lightbox.js')}}"></script>
<script type="text/javascript" src="{{ url('../public/js/hummingbird-treeview.js')}}"></script>
<script type="text/javascript" src="{{ url('../public/css/dist/yearpicker.js') }}"></script>


</body>
</html>

