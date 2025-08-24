<?php

namespace App\Interfaces\Admin\Pharmacy;

interface PharmacyRepositoryInterface
{
    public function index();
    public function disable_pharmacy();
    public function create();
    public function store($request);
    public function show($id);
    public function edit($id);
    public function update($request, $id);
    public function destroy($id);
    public function update_status($request);
    public function update_password($request);
} 