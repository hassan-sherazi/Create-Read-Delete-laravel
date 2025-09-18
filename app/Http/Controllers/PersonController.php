<?php

namespace App\Http\Controllers;
use App\Models\Person;
use App\Models\Post;


use Illuminate\Http\Request;

class PersonController extends Controller
{
    public function index()
    {
        $people = Person::all();
        return view('people', compact('people'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'age'  => 'required|integer|min:0',
        ]);

        Person::create($request->only('name', 'age'));

        return redirect()->back()->with('success', 'Person added successfully!');
    }

  

    public function destroy($id)
    {
        $person = Person::findOrFail($id);
        $person->delete();
    
        return redirect()->back()->with('success', 'Person deleted successfully.');
    }
    
    
}
