<?php

namespace App\Interfaces\Pharmacy\Servies;

interface ServiseRepositoryInterface
{
    public function index();
    public function create();
    public function store($request);
    public function edit($id);
    public function update($request, $id);
    public function destroy($id);
    public function update_status($request);
    public function set_appointment();
    public function storeAppointments($request);
}
