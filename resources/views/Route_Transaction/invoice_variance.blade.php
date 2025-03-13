<br>
<br>
<br>
<br>
<br>
<table>
                      <thead>
                      <tr>			
                          <th>Invoice No</th>
                          <th>Headers</th>
                          <th>Details</th>
                      </tr>
                      </thead>
                      <tbody>

        <?php  


        $get_datas = DB::table('tbl_route_invoice_header')
                    ->select('tbl_route_invoice_header.*')
                   ->get();
                   //dd($get_datas->id);
                   $final_arrray = array();
                   $total_details = array();
                   $total_headers = array();
                   $invoice_no = array();
                   $total_det = 0;
                   $total_hea = 0;
                   foreach($get_datas as $details){
       
                       $total_det = 0;
                   $get_data_details =DB::table('tbl_route_invoice_details')
                     ->select('tbl_route_invoice_details.*' )
                     ->where('tbl_route_invoice_details.header_id', '=', $details->id)->get();
                     foreach($get_data_details as $details_all){
                       
                      $total_det += round($details_all->total,2) ;
                     }
       
                      $total_hea = round($details->footer_total,2);
                  
                      
                      if(strval(intval($total_hea)) != strval(intval($total_det))){
                     
                       ?>
                       <tr> 
                       <td>{{$details->invoice_number}}</td>
                       <td>{{$total_hea}}</td>
                       <td>{{ $total_det}}</td>
                        
                      
                   </tr>
                  
       <?php
                      }

                  
                      
                         
                     
                     


                   }

                 ?>
 </tbody>
                  </table>