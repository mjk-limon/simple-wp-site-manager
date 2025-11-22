<?php

namespace App\Http\Controllers;

use App\Jobs\ControlWpSite;
use App\Jobs\CreateWpSite;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\WpSite;
use App\WpSiteStatus;

class WpSiteController extends Controller
{
    public function index()
    {
        return Inertia::render('Sites/Index', [
            'sites' => WpSite::all(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Sites/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'domain' => ['required', 'string', 'max:255', 'unique:wp_sites'],
            'server_ip' => ['required', 'ip'],
            'server_user' => ['required', 'string'],
            'server_password' => ['nullable', 'string'],
            'server_port' => ['required', 'integer', 'min:1', 'max:65535'],
            'db_name' => ['required', 'string', 'unique:wp_sites'],
            'db_user' => ['required', 'string'],
            'db_password' => ['required', 'string'],
        ]);

        $data['server_password'] = ' ';
        $data['status'] = WpSiteStatus::DEPLOYING;

        $site = WpSite::create($data);

        CreateWpSite::dispatch($site);

        return redirect()->route('sites.index')->with('success', 'Site initiated.');
    }

    public function control(Request $request, WpSite $site)
    {
        $request->validate([
            'action' => 'required'
        ]);

        $site->status = WpSiteStatus::from($request->action)->value;

        $site->save();

        ControlWpSite::dispatch($site, $request->action);

        return redirect()->back()->with('success', 'Site action initiated.');
    }

    public function destroy(WpSite $site)
    {
        $site->delete();

        ControlWpSite::dispatch($site, 'remove');

        return redirect()->route('sites.index')->with('success', 'Site scheduled for removal.');
    }
}
