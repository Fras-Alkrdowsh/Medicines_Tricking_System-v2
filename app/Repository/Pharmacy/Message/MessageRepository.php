<?php

namespace App\Repository\Pharmacy\Message;

use App\Models\Message;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Interfaces\Pharmacy\Message\MessageRepositoryInterface;

class MessageRepository implements MessageRepositoryInterface
{
    public function index()
    {
        $messages = Message::where([
            ['receiveable_type', 'App\\Models\\Pharmacist'],
            ['receiveable_id', auth('pharmacist')->id()]
        ])->with(['sendable'])->get();
        return view('pharmacist.Messages.index', compact('messages'));
    }

    public function create()
    {
        return view('pharmacist.Messages.create');
    }

    public function store($request)
    {
        DB::beginTransaction();
        try {
            $messages = new Message();
            $messages->subject = $request->subject;
            $messages->message = $request->message;
            $messages->receiveable_type = 'App\\Models\\Admin';
            $messages->receiveable_id = 1;
            $messages->sendable_type = 'App\\Models\\Pharmacist';
            $messages->sendable_id = Auth::user()->id;
            $messages->save();
            DB::commit();
            session()->flash('add');
            return redirect()->route('pharmacist.Messages.create');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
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