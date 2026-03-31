<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laundry;
class LaundryController extends Controller
{

public function index()
{
$laundry = Laundry::first();

return view('laundry-info',compact('laundry'));
}


public function update(Request $request)
{

$laundry = Laundry::first();

$laundry->update($request->all());

return back()->with('success','Updated successfully');

}

}

