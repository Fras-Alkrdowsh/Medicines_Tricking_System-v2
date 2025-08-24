<?php

namespace App\Interfaces\Pharmacy\Profile;

interface ProfileRepositoryInterface
{
    public function edit($request);
    public function update($request);
    public function destroy($request);
} 