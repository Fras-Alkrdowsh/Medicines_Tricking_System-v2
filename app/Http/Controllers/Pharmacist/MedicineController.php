<?php

namespace App\Http\Controllers\Pharmacist;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Interfaces\Pharmacy\Medicine\MedicineRepositoryInterface;
use App\Http\Requests\Medicine\MedicineRequest;
use App\Http\Requests\Medicine\UpdateMedicineRequest;

class MedicineController extends Controller
{
    private $medicines;

    public function __construct(MedicineRepositoryInterface $medicineRepository)
    {
        $this->medicines = $medicineRepository;
    }

    public function index()
    {
        return $this->medicines->index();
    }

    public function create()
    {
        return $this->medicines->create();
    }

    public function store(MedicineRequest $request)
    {
        return $this->medicines->store($request);
    }

    public function show(string $id)
    {
        return $this->medicines->show($id);
    }

    public function edit(string $id)
    {
        return $this->medicines->edit($id);
    }

    public function update(UpdateMedicineRequest $request, string $id)
    {
        return $this->medicines->update($request, $id);
    }

    public function destroy(Request $request, string $id)
    {
        return $this->medicines->destroy($request, $id);
    }

    public function assignAlternatives()
    {
        return $this->medicines->assignAlternatives();
    }

    public function storeAlternatives(Request $request)
    {
        return $this->medicines->storeAlternatives($request);
    }
}
