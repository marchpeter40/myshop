<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function create()
    {
        return view('user.feedback');
    }

    public function store(Request $request)
    {
        $rules = [
            'message' => 'required|string|min:5',
        ];
        if (!$request->user()) {
            $rules['name'] = 'required|string|max:120';
            $rules['email'] = 'required|email|max:150';
        }
        $data = $request->validate($rules);

        $feedback = new Feedback();
        $feedback->message = $data['message'];
        $feedback->user_id = $request->user()?->id;
        $feedback->name = $data['name'] ?? null;
        $feedback->email = $data['email'] ?? null;
        $feedback->save();

        return redirect()->route('home')->with('success','Thanks for your feedback.');
    }
}
