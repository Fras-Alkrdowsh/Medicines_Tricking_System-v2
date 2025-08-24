<?php

namespace App\Repository\Pharmacy\Medicine;

use App\Models\Category;
use App\Models\Medicine;
use App\Traits\UploadTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Interfaces\Pharmacy\Medicine\MedicineRepositoryInterface;

class MedicineRepository implements MedicineRepositoryInterface
{
    use UploadTrait;

    public function index()
    {
        $medicines = Medicine::where('pharmacist_id', Auth::user()->id)->with('category')->get();
        return view('pharmacist.Medicines.index', compact('medicines'));
    }

    public function create()
    {
        $categories = Category::where('pharmacist_id', Auth::user()->id)->get();
        return view('pharmacist.Medicines.create', compact('categories'));
    }

    public function store($request)
    {
        DB::beginTransaction();
        try {
            $medicines = new Medicine();
            $medicines->name = $request->name;
            $medicines->description = $request->description;
            $medicines->expirationDate = $request->expirationDate;
            $medicines->quantity = $request->quantity;
            $medicines->category_id = $request->category_id;
            $medicines->pharmacist_id = Auth::user()->id;
            $medicines->save();
            $this->verifyAndStoreImage($request, 'medicine_image', 'medicines', 'upload_image', $medicines->id, 'App\\Models\\Medicine');
            DB::commit();
            session()->flash('add');
            return redirect()->route('pharmacist.Medicine.index');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $category = Medicine::findOrFail($id)->category;
        $medicine = Medicine::with('alternatives')->findOrFail($id);
        return view('pharmacist.Medicines.show', compact('category', 'medicine'));
    }

    public function edit($id)
    {
        $medicine = Medicine::where('id', $id)->first();
        $categories = Category::where('pharmacist_id', Auth::user()->id)->get();
        return view('pharmacist.Medicines.edit', compact('categories', 'medicine'));
    }

    public function update($request, $id)
    {
        DB::beginTransaction();
        try {
            $medicine = Medicine::findorfail($id);
            $medicine->name = $request->name;
            $medicine->description = $request->description;
            $medicine->expirationDate = $request->expirationDate;
            $medicine->quantity = $request->quantity;
            $medicine->category_id = $request->category_id;
            $medicine->save();
            if ($request->has('medicine_image')) {
                if ($medicine->image) {
                    $old_img = $medicine->image->path;
                    $this->Delete_attachment('upload_image', 'medicines/' . $old_img, $id);
                }
                $this->verifyAndStoreImage($request, 'medicine_image', 'medicines', 'upload_image', $medicine->id, 'App\\Models\\Medicine');
            }
            DB::commit();
            session()->flash('edit');
            return redirect()->route('pharmacist.Medicine.index');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($request, $id)
    {
        if ($request->image) {
            $this->Delete_attachment('upload_image', 'medicines/' . $request->image, $id, $request->image);
        }
        Medicine::where('id', $id)->delete();
        session()->flash('delete');
        return redirect()->route('pharmacist.Medicine.index')->with('success', 'data deleted successfully');
    }

    public function assignAlternatives()
    {
        $medicines = Medicine::where('pharmacist_id', Auth::user()->id)->get();
        return view('pharmacist.Medicines.assign-alternatives', compact('medicines'));
    }

    public function storeAlternatives($request)
    {
        $request->validate([
            'drug_id' => 'required|exists:medicines,id',
            'alternatives' => 'nullable|array',
            'alternatives.*' => 'exists:medicines,id',
        ]);
        $drug = Medicine::findOrFail($request->drug_id);
        if ($request->has('alternatives')) {
            $drug->alternatives()->sync($request->alternatives);
        } else {
            $drug->alternatives()->detach();
        }
        session()->flash('add');
        return redirect()->route('pharmacist.Medicine.index')->with('success', 'Alternatives assigned successfully.');
    }
} 