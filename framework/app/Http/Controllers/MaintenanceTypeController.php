<?php

namespace App\Http\Controllers;
use App\Core\MediaLib;
use App\Model\Maintenance;
use App\Model\MaintenanceType;
use App\Model\SelectedMaintenanceType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Flysystem\Exception;

class MaintenanceTypeController extends Controller
{
    public function index(){
        $maintenance_types=MaintenanceType::orderBy(request('order') ?? 'created_at', request('sort') ?? 'desc')->get();
        return view('maintenance_type.index',compact('maintenance_types'));
    }
    public function create()
    {
        return view('maintenance_type.create');
    }

    public function store(Request $request)
    {
            $request->validate([
                'name' => 'required',
                'icon' => 'required'
            ]);

        DB::beginTransaction();
            $maintenance=MaintenanceType::create([
                'name' => $request->name,
                'icon' => MediaLib::getFileNameFromInput('icon'),
                'description' => $request->description
            ]);
        DB::commit();

        return redirect()->to('/maintenance_type');

    }
    public function edit($id)
    {
        $maintenance_type  =MaintenanceType::find($id);
        return view('maintenance_type.edit',compact('maintenance_type'));
    }

    public function update(Request $request)
    {
        try{
             $request->validate([
                'name' => 'required',
            ]);
            $maintenance=MaintenanceType::find($request->id);
            if($maintenance) {
                if($request->icon !=null) {
                    $maintenance->update([
                        'name' => $request->name,
                        'icon' => MediaLib::getFileNameFromInput('icon'),
                        'description' => $request->description
                    ]);
                }
                else{
                    $maintenance->update([
                        'name' =>$request->name,
                        'icon' => $request->old_icon,
                        'description' =>$request->description
                    ]);
                }
                return redirect('/maintenance_type');
            }
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function destroy($id)
    {
        try {
            MaintenanceType::where('id', $id)->delete();
            return redirect('/maintenance_type');
        } catch (Exception $exception) {
            report($exception);
        }
    }
}
