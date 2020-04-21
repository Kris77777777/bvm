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
       dd(MaintenanceType::all());
    }
    public function create($id)
    {
        $maintenance = Maintenance::find($id);
        return view('maintenance_type.create',compact('maintenance'));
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
//            SelectedMaintenanceType::create([
//                'maintenance_id' =>$request->maintenance_id,
//                'maintenance_type_id'=>$maintenance
//            ]);
        DB::commit();

        return redirect()->to('/maintenance/'.$request->maintenance_id.'/edit');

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
                return redirect('/trip_issue');
            }
        }catch (Exception $exception){
            report($exception);
        }
    }

    public function destroy($id)
    {

    }
}
