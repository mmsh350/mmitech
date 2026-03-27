<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    /**
     * Display listing of leads.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $count = Lead::count();
        \Illuminate\Support\Facades\Log::info("Leads index visited. Total leads in DB: " . $count);
        $leads = Lead::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.leads.index', compact('leads'));
    }

    /**
     * Display a single lead details.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $lead = Lead::findOrFail($id);
        return view('admin.leads.show', compact('lead'));
    }

    /**
     * Update lead status.
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:new,contacted,closed',
        ]);

        $lead = Lead::findOrFail($id);
        $lead->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Lead status updated successfully.');
    }
}
