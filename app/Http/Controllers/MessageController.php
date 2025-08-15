<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $r)
    {
        $u = $r->user();
        $messages = $u->isStudent()
            ? $u->sentMessages()->with('receiver')->latest()->get()
            : Message::with('sender','receiver')->where('receiver_id',$u->id)->latest()->get();

        return view('messages.index', compact('messages'));
    }

    public function create()
    {
        $admin = User::where('role','admin')->first();
        return view('messages.create', ['admin'=>$admin]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'receiver_id'=>'required|exists:users,id',
            'subject'=>'required|max:255',
            'body'=>'required'
        ]);

        Message::create($d + ['sender_id'=>$r->user()->id]);
        return redirect()->route('messages.index')->with('ok','Sent');
    }

    public function reply(Request $r, Message $message)
    {
        if (!($r->user()->isTeacher() || $r->user()->isAdmin())) abort(403);
        $r->validate(['body'=>'required']);
        Message::create([
            'sender_id'=>$r->user()->id,
            'receiver_id'=>$message->sender_id,
            'subject'=>'Re: '.$message->subject,
            'body'=>$r->body
        ]);
        return back()->with('ok','Replied');
    }
}
