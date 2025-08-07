<?php

namespace App\Http\Controllers\Admin;

use App\Models\Payment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;

class PaymentController extends Controller
{
    //direct payment list
    public function list(){
        $payments = Payment::when(request('searchKey'),function($query){
                            $query->whereAny(['payments.account_number','payments.account_name','payments.type'],'like','%'.request('searchKey').'%');
                        })
                           ->orderBy('created_at', 'desc')->paginate(5);



        return view('admin.payment.list',compact('payments'));
    }

    //create payment
    public function create(Request $request){
        $this->checkValidation($request);

        Payment::create([
            'account_number' => $request->accountNumber,
            'account_name' => $request->accountName,
            'type' => $request->accountType,
        ]);
        Alert::success('Success Title', 'Payment Created Successfully');
        return back();

    }

    // edit payment
    public function edit($id)
    {
       $payment=Payment::where('id',$id)->first();
       return view('admin.payment.edit',compact('payment'));
    }

    //update payment
    public function update($id,Request $request){
        $request['id']=$id;
        $this->checkValidation($request);

        Payment::where('id', $id)->update([

             'account_number' => $request->accountNumber,
            'account_name' => $request->accountName,
            'type' => $request->accountType,
        ]);
        Alert::success('Success Title', 'Payment Updated Successfully');
        return to_route('payment#list');

    }

    //delete payment
    public function delete($id)
    {
        Payment::where('id', $id)->delete();
        return back();
    }

    //check validation
    private function checkValidation($request)
    {
        $request->validate([
            'accountNumber' => 'required|max:40|unique:payments,account_number,'.$request->id,
            'accountName' => 'required|min:2|max:30,'.$request->id,
            'accountType' => 'required|min:2|max:30,'.$request->id,

        ]);
    }
}
