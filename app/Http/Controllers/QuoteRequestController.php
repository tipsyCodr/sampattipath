<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class QuoteRequestController extends Controller
{

    public function index()
    {
        $quoteRequests = Lead::with('plan','solution')->orderBy('id','desc')->get();
        return inertia('Admin/QuoteRequests', [
            'quoteRequests' => $quoteRequests,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'solution_id' => 'required',
            'plan_id' => 'required',
        ]);

        $lead = new Lead;
        $lead->solution_id = $request->solution_id;
        $lead->plan_id = $request->plan_id;

        // Smarter field mapping - taking the first non-empty value
        $name = collect([$request->name, $request->fname, $request->full_name, $request->fullname, $request->first_name])->filter()->first();
        $email = collect([$request->email, $request->email_add, $request->email_address])->filter()->first();
        $mobile = collect([$request->mobile, $request->phone, $request->contact, $request->mobile_2, $request->phone_no])->filter()->first();
        $whatsapp = collect([$request->whatsapp, $request->whatsapp_no, $request->whatsapp_number, $request->wa_no])->filter()->first();
        $pincode = collect([$request->pincode, $request->zip, $request->zip_code, $request->area_pincode])->filter()->first();
        
        // Final heuristic search for missing fields
        $fields = $request->all();
        if (empty($name)) {
            foreach($fields as $key => $v) {
                if ((stripos($key, 'name') !== false || stripos($key, 'fname') !== false) && !is_array($v) && !empty($v)) {
                    $name = $v; break;
                }
            }
        }
        if (!$email) {
            foreach($fields as $key => $v) {
                if (stripos($key, 'email') !== false && !is_array($v) && !empty($v)) {
                    $email = $v; break;
                }
            }
        }
        if (!$mobile) {
            foreach($fields as $key => $v) {
                if ((stripos($key, 'phone') !== false || stripos($key, 'mobile') !== false || stripos($key, 'contact') !== false) && !is_array($v) && !empty($v)) {
                    $mobile = $v; break;
                }
            }
        }
        if (!$whatsapp) {
            foreach($fields as $key => $v) {
                if ((stripos($key, 'whatsapp') !== false || stripos($key, 'wa_') === 0) && !is_array($v) && !empty($v)) {
                    $whatsapp = $v; break;
                }
            }
        }

        $lead->name = $name ?: 'Interested Lead';
        $lead->email = $email ?: 'N/A';
        $lead->mobile = $mobile ?: 'N/A';
        $lead->whatsapp = $whatsapp ?: ($mobile ?: 'N/A');
        $lead->pincode = $pincode ?: 'N/A';

        // Collect all other data into extra_data
        $coreFields = ['solution_id', 'plan_id', 'name', 'mobile', 'whatsapp', 'pincode', 'email', '_token'];
        $extraData = $request->except($coreFields);
        
        $lead->extra_data = $extraData;
        $lead->save();

        return redirect()->back()->with('success', 'Quote request created successfully');
    }
}
