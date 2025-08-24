<?php

namespace App\Repository\Admin\Pharmacy;

use App\Models\Pharmacist;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Events\PharmacistStatusChanged;
use App\Interfaces\Admin\Pharmacy\PharmacyRepositoryInterface;

class PharmacyRepository implements PharmacyRepositoryInterface
{
    public function index()
    {
        $pharmacies = Pharmacist::all();
        return view('admin.pharmacies.index', compact('pharmacies'));
    }

    public function disable_pharmacy()
    {
        $pharmacies = Pharmacist::where('status','disable')->get();
        return view('admin.pharmacies.disable_pharmacy', compact('pharmacies'));
    }

    public function create()
    {
        return view('admin.pharmacies.create');
    }

    public function store($request)
    {
        DB::beginTransaction();
        try {
            Pharmacist::create([
                'name' => $request->name,
                'email' => $request->email,
                'Phone' => $request->Phone,
                'password' => Hash::make($request->Phone),
                'address' => $request->address,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'status' => 'enable',
                'certificateId' => $request->certificateId,
            ]);
            DB::commit();
            session()->flash('add');
            return redirect()->route('admin.Pharmacies.index')->with('success', 'data added successfully');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'something went wrong');
        }
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $pharmacy = Pharmacist::where('id', $id)->first();
        return view('admin.pharmacies.edit', compact('pharmacy'));
    }

    public function update($request, $id)
    {
        DB::beginTransaction();
        try {
            Pharmacist::where('id', $id)->update([
                'name' => $request->name,
                'email' => $request->email,
                'Phone' => $request->Phone,
                'password' => Hash::make($request->Phone),
                'address' => $request->address,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'status' => 'enable',
                'certificateId' => $request->certificateId,
            ]);
            DB::commit();
            session()->flash('edit');
            return redirect()->route('admin.Pharmacies.index')->with('success', 'data updated successfully');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'something went wrong');
        }
    }

    public function destroy($id)
    {
        Pharmacist::where('id', $id)->delete();
        session()->flash('delete');
        return redirect()->route('admin.Pharmacies.index')->with('success', 'data deleted successfully');
    }

    public function update_status($request)
    {
        try {
            $pharmacy = Pharmacist::where('id', $request->id)->first();
            $pharmacy->update([
                'status' => $request->status
            ]);
            event(new PharmacistStatusChanged($pharmacy));
            session()->flash('edit');
            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update_password($request)
    {
        try {
            $doctor = Pharmacist::findorfail($request->id);
            $doctor->update([
                'password' => Hash::make($request->password)
            ]);
            session()->flash('edit');
            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
} 