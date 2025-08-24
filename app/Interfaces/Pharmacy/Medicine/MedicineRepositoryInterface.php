<?php

namespace App\Interfaces\Pharmacy\Medicine;

interface MedicineRepositoryInterface
{
    public function index();
    public function create();
    public function store($request);
    public function show($id);
    public function edit($id);
    public function update($request, $id);
    public function destroy($request, $id);
    public function assignAlternatives();
    public function storeAlternatives($request);
} 