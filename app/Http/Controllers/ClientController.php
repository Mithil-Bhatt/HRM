<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
     public function index()
    {
        $totalClients = Client::count();
        $clients = Client::latest()->get();
        return view('clients.index', compact('totalClients','clients'));
    }

    public function edit(Client $client){
         return view('clients.edit', compact('client'));

    }

    // Store client
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable',
            'company_name' => 'nullable',
            'address' => 'nullable',
        ]);

        Client::create($request->all());

        return redirect()->back()->with('success', 'Client added successfully!');
    }
}
