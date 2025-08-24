<?php

namespace App\Http\Controllers\Pharmacist;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Interfaces\Pharmacy\Message\MessageRepositoryInterface;

class MessageController extends Controller
{
    private $messages;

    public function __construct(MessageRepositoryInterface $messageRepository)
    {
        $this->messages = $messageRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->messages->index();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return $this->messages->create();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return $this->messages->store($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return $this->messages->show($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return $this->messages->edit($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        return $this->messages->update($request, $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return $this->messages->destroy($id);
    }
}
