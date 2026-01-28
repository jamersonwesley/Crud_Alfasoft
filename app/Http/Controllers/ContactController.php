<?php

namespace App\Http\Controllers;

use App\Models\contact;
use Illuminate\Http\Request;
use App\Http\Requests\ContactResquest;
use App\Http\Requests\ContactUpdate;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contacts = contact::all();
        return view('contact.index', ['contacts'=> $contacts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('contact.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ContactResquest $request)
    {
        $contact = contact::create([
            'name' => $request['name'],
            'contact' => $request['contact'],
            'email' => $request['email'],
        ]);

        if ($contact) {
            return redirect()->route('contact.index')->with('success', 'The user has been registered.');
        } else {
            return redirect()->route('contact.index')->with('error', 'It was not possible to add the user.');
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(contact $contact)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(contact $contact)
    {


        return view('contact.update', ['contact' => $contact]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ContactUpdate $request, contact $contact)
    {
        $contact->update($request->validated());
        if ($contact) {
            return redirect()->route('contact.index')->with('success', 'The user has been edited.');
        } else {
            return redirect()->route('contact.index')->with('error', 'It was not possible to edit the user.');
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(contact $contact)
    {
        $delete = $contact->delete();

        if ($delete) {
            return redirect()->route('contact.index')->with('success', 'The user has been deleted.');
        } else {
            return redirect()->route('contact.index')->with('error', 'It was not possible to delete the user.');
        }

    }
}
