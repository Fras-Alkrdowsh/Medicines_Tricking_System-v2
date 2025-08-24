<?php

namespace App\Interfaces\Pharmacy\Category;

interface CategoryRepositoryInterface
{
    public function index();
    public function create();
    public function store($request);
    public function show($id);
    public function edit($id);
    public function update($request, $id);
    public function destroy($request, $id);
} 