<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Interfaces\Admin\Pharmacy\PharmacyRepositoryInterface;
use App\Http\Requests\Pharmacist\PharmacyRequest;
use App\Http\Requests\Pharmacist\UpdatePharmacyRequest;

class PharmacyController extends Controller
{
    private $pharmacies;

    public function __construct(PharmacyRepositoryInterface $pharmacyRepository)
    {
        $this->pharmacies = $pharmacyRepository;
    }

    public function index()
    {
        return $this->pharmacies->index();
    }

    public function disable_pharmacy()
    {
        return $this->pharmacies->disable_pharmacy();
    }

    public function create()
    {
        return $this->pharmacies->create();
    }

    public function store(PharmacyRequest $request)
    {
        return $this->pharmacies->store($request);
        }

    public function show(string $id)
    {
        return $this->pharmacies->show($id);
    }

    public function edit(string $id)
    {
        return $this->pharmacies->edit($id);
    }

    public function update(UpdatePharmacyRequest $request, string $id)
    {
        return $this->pharmacies->update($request, $id);
    }

    public function destroy(string $id)
    {
        return $this->pharmacies->destroy($id);
    }

    public function update_status(Request $request)
    {
        return $this->pharmacies->update_status($request);
    }

    public function update_password(Request $request)
    {
        return $this->pharmacies->update_password($request);
        }
}
