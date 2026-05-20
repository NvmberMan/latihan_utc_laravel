<?php

namespace App\Http\Controllers;

use App\Models\Events;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(){
        $events = Events::get();
        return view('events.index', compact('events'));
    }

    public function create(){
        return view('events.create');
    }

    public function insert(Request $request){
        $name = $request->input('name');
        $location = $request->input('location');
        $date = $request->input('date');
        $ticket = $request->input('capacity');

        $insert_data = Events::create([
            'event_name' => $name,
            'event_location' => $location,
            'event_date' => $date,
            'total_ticket' => $ticket
        ]);

        if($insert_data){
            return redirect()->route('events.index');
        }

        return back()->withInput()->with('error_message', 'Failed to insert data');
    }

    public function edit($id){
        $event = Events::where('id', $id)->first();

        return view('events.update', compact('event'));
    }

    public function update($id, Request $request){
        //5. Admin dapat melakukan update event data
        $event = Events::find($id);
        $event->update($request->all());
        $event->save();

        if($event){
            return redirect()->route('events.index');
        }

        return back()->withInput()->with('error_message', 'Failed to update data'); 
    }

    public function detail($id){
        $event = Events::with('transactions')->where('id', $id)->first();

        return view('events.detail', compact('event'));
    }

    public function delete($id){
        $query = Events::where('id', $id)->delete();

        if($query){
            return redirect()->route('events.index');
        }

        return back()->withInput()->with('error_message', 'Failed to delete data'); 
    }
}
