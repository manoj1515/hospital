<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Invoice;
use App\Models\User;
class PDFController extends Controller
{
    public function downloadReceipt(Request $request)
    {
		$invoiceId = $request->query('invoice_id');
		$invoice = Invoice::with(['patient.detail'])->findOrFail($invoiceId);
		//echo"<pre>";print_R($invoice->patient->detail); 
		
		/*userInfo :: Start*/
		$user = User::findOrFail($invoice->patient->detail->user_id);
		/*userInfo :: End*/
		
		// echo "<pre>"; print_r($user); exit;
		$data = [
		  'invoice_id'=>$invoice->id,
		  'invoice_date'=>$invoice->invoice_date,
		  'dob'=>$invoice->patient->detail->dob??'N/A',
		  'gender'=>$invoice->patient->detail->gender??'N/A',
		  'patient_id'=>$invoice->patient_id,
		  'name'=>$user->name,
		  'grand_total'=> number_format($invoice->grand_total, 2),
		  'invoice_type'=>$invoice->invoice_type,
		  'grand_total_word'=>\App\Helpers\NumberToWordHelper::convertToIndianCurrency($invoice->grand_total),
		
		]; 
		
	 
		
		
		 
         
		if(isset($_GET['downlaod'])){
			$pdf = Pdf::loadView('pdf.receipt', $data);
			return $pdf->download('receipt.pdf');
			
		}else{
			return view('pdf.receipt',$data);
        
		}
    }
}
