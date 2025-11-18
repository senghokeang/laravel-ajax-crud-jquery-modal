<?php
// Laravel Ajax CRUD with jQuery - laravelcenter.com
namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        session()->put('search', $request->get('search', session()->get('search')));
        session()->put('gender', $request->get('gender', session()->get('gender', 0)));
        session()->put('field', $request->get('field', session()->get('field', 'created_at')));
        session()->put('order', $request->get('order', session()->get('order', 'desc')));

        $customers = Customer::when(session()->get('gender') > 0, function ($query) {
            $query->where('gender', session()->get('gender'));
        })
            ->when(session()->get('search'), function ($query) {
                $query->where('name', 'like', '%' . session()->get('search') . '%');
            })->orderBy(session()->get('field'), session()->get('order'))
            ->paginate(5);

        if ($request->ajax())
            return view('customer.index', compact('customers'));
        else
            return view('customer.layout', compact('customers'));
    }

    public function edit($id)
    {
        $customer = Customer::find($id);
        return view('customer.form', compact('customer'));
    }

    public function submit(Request $request)
    {
        // validation
        $rules = [
            'name' => 'required|unique:customers,name,' . $request->id,
            'gender' => 'required',
            'email' => 'required|email:rfc,dns'
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails())
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ]);

        // save to database
        if ($request->id > 0) {
            $data = Customer::find($request->id);
        } else {
            $data = new Customer();
        }

        $data->name = $request->name;
        $data->gender = $request->gender;
        $data->email = $request->email;

        // delete uploaded file
        if ($request->is_deleted_image == 1 && $request->id > 0) {
            if (Storage::disk('public')->exists($data->image)) {
                Storage::disk('public')->delete($data->image);
            }
            $data->image = '';
        }
        // upload file
        else if ($request->hasFile('image')) {
            if ($data->image && Storage::disk('public')->exists($data->image)) {
                Storage::disk('public')->delete($data->image);
            }
            $data->image = Storage::disk('public')->put('customer', $request->image);
        }

        $data->save();
        return response()->json([
            'success' => true,
            'redirect_url' => url('/')
        ]);
    }

    public function delete(Request $request)
    {
        $data = Customer::find($request->delete_id);
        // delete uploaded file
        if ($data->image && Storage::disk('public')->exists($data->image)) {
            Storage::disk('public')->delete($data->image);
        }
        $data->delete();
        return redirect('/');
    }
}