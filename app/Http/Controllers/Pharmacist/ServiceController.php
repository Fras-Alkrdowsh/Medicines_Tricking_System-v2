<?php

namespace App\Http\Controllers\Pharmacist;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\Interfaces\Pharmacy\Servies\ServiseRepositoryInterface;

use App\Http\Requests\Service\ServiceRequest;
use App\Http\Requests\Service\UpdateServiceRequest;

class ServiceController extends Controller
{
    private $servies;
  
   public function __construct(ServiseRepositoryInterface $servieRepository)
   {
       $this->servies = $servieRepository;
   }

    public function index()
    {
        return $this->servies->index();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return $this->servies->create();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ServiceRequest $request)
    {
        return $this->servies->store($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return $this->servies->edit($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateServiceRequest $request, string $id)
    {
        return $this->servies->update($request, $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return $this->servies->destroy($id);
    }

    public function update_status(Request $request)
    {
        return $this->servies->update_status($request);
    }

    public function set_appointment()
    {
        return $this->servies->set_appointment();
    }

    public function storeAppointments(Request $request)
    {
        return $this->servies->storeAppointments($request);
    }
}
