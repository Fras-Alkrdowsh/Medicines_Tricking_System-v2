<?php

namespace App\Interfaces\User\Profile;

interface ProfileRepositoryInterface
{
    public function edit($request);
    public function update($request);
    public function destroy($request);
} 