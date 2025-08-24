<?php

namespace App\Repository\Pharmacy\Servies;
use App\Models\Service;
use App\Models\Pharmacist;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Interfaces\Pharmacy\Servies\ServiseRepositoryInterface;

class ServiseRepository implements ServiseRepositoryInterface
{
   
    public function __construct()
    {
        //
    }

    public function index()
    {
        $services = Service::where('pharmacist_id', Auth::user()->id)->get();
        return view('pharmacist.Services.index', compact('services'));
    }

    public function create()
    {
        return view('pharmacist.Services.create');
    }

    public function store($request)
    {
        DB::beginTransaction();
        try {
            $services = new Service();
            $services->name = $request->name;
            $services->description = $request->description;
            $services->type = $request->type;
            $services->price = $request->price;
            $services->status = 'enable';
            $services->pharmacist_id = Auth::user()->id;
            $services->save();
            DB::commit();
            session()->flash('add');
            return redirect()->route('pharmacist.Service.index');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $service = Service::where('id', $id)->first();
        return view('pharmacist.Services.edit', compact('service'));
    }

    public function update($request, $id)
    {
        DB::beginTransaction();
        try {
            $service = Service::findorfail($id);
            $service->name = $request->name;
            $service->description = $request->description;
            $service->type = $request->type;
            $service->price = $request->price;
            $service->save();
            DB::commit();
            session()->flash('edit');
            return redirect()->route('pharmacist.Service.index');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        Service::where('id', $id)->delete();
        return redirect()->route('pharmacist.Service.index')->with('success', 'data deleted successfully');
    }

    public function update_status($request)
    {
        try {
            $service = Service::where('id', $request->id)->first();
            $service->update([
                'status' => $request->status
            ]);
            session()->flash('edit');
            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function set_appointment()
    {
        $appointments = Appointment::all();
        return view('pharmacist.Services.set-appoinments', compact('appointments'));
    }

    public function storeAppointments($request)
    {
        $request->validate([
            'appointments' => 'required|array',
            'appointments.*' => 'exists:appointments,id',
        ]);
        $pharmacist = Pharmacist::findOrFail(Auth::guard('pharmacist')->user()->id);
        $pharmacist->appointments()->sync($request->appointments);
        session()->flash('add');
        return redirect()->route('pharmacist.dashboard')->with('success', 'تم تعيين أوقات المناوبة بنجاح.');
    }
}
