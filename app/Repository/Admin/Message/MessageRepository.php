<?php

namespace App\Repository\Admin\Message;

use App\Models\User;
use App\Models\Message;
use App\Models\Pharmacist;
use App\Jobs\MessageJob;
use App\Interfaces\Admin\Message\MessageRepositoryInterface;

class MessageRepository implements MessageRepositoryInterface
{
    public function index()
    {
        $messages = Message::where('receiveable_type', 'App\\Models\\Admin')->with(['sendable'])->get();
        return view('admin.Messages.index', compact('messages'));
    }

    public function create()
    {
        $users = User::all();
        $pharmacists = Pharmacist::all();
        return view('admin.Messages.create', compact('users', 'pharmacists'));
    }

    public function store($request)
    {
        $recipients = $request->recipients ?? [];
        $type = $request->reseive_type;
        if ($type === 'users') {
            foreach ($recipients as $userId) {
                Message::create([
                    'subject' => $request->subject,
                    'message' => $request->message,
                    'receiveable_type' => 'App\\Models\\User',
                    'receiveable_id' => $userId,
                    'sendable_type' => 'App\\Models\\Admin',
                    'sendable_id' => auth('admin')->id() ?? 1,
                ]);
            }
        } elseif ($type === 'pharmacists') {
            foreach ($recipients as $pharmacistId) {
                Message::create([
                    'subject' => $request->subject,
                    'message' => $request->message,
                    'receiveable_type' => 'App\\Models\\Pharmacist',
                    'receiveable_id' => $pharmacistId,
                    'sendable_type' => 'App\\Models\\Admin',
                    'sendable_id' => auth('admin')->id() ?? 1,
                ]);
            }
        } else {
            // إرسال لشخص واحد فقط (افتراضي)
            Message::create([
                'subject' => $request->subject,
                'message' => $request->message,
                'receiveable_type' => 'App\\Models\\Admin',
                'receiveable_id' => 1,
                'sendable_type' => 'App\\Models\\Admin',
                'sendable_id' => auth('admin')->id() ?? 1,
            ]);
        }
        session()->flash('add');
        return redirect()->back();
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update($request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
} 