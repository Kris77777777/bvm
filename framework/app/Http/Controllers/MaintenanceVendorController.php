<?php

namespace App\Http\Controllers;

use App\Core\MediaLib;
use App\Model\DailyInspection;
use App\Model\Maintenance;
use App\Model\MaintenanceVendor;
use App\Model\MaintenanceVendorFile;
use App\Model\MaintenanceInspection;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MaintenanceVendorController extends Controller
{
    public function store(Request $request)
    {
        $validation = Validator::make($request->all(), [
            // 'vendor_id' => 'required',
            'maintenance_id' => 'required',
            'amount' => 'required|numeric|min:0',
        ]);

        if($validation->fails())
        {
            if(isset($validation->errors()->getMessages()['amount'][0])) {
                $message = $validation->errors()->getMessages()['amount'][0];
            } else {
                $message = 'Something went wrong';
            }
            return $this->fail($message, 200);
        }

        DB::beginTransaction();
        if($request->maintenance_id == -1) {
            $maintenance = Maintenance::create([]);
            $request->merge(['maintenance_id' => $maintenance->id]);
            $maintenance->delete();
        }

        $maintenance_vendor = MaintenanceVendor::create($request->only('maintenance_id', 'vendor_id', 'amount', 'note', 'status'));

        foreach ($request->maintenance_vendor_files as $file)
        {
            MaintenanceVendorFile::create([
                'maintenance_vendor_id' => $maintenance_vendor->id,
                'url' => MediaLib::generateFileBase64($file['url'], $file['file_ext']),
                'file_name' => $file['file_name']
            ]);
        }

        $maintenance_vendor->maintenance_types()->sync($request->maintenance_type_ids);

        Maintenance::checkStatus($maintenance_vendor->maintenance_id);

        DB::commit();

        return $this->ok([
            'maintenance_id' => $request->maintenance_id,
            'id' => $maintenance_vendor->id
        ]);
    }

    public function update($id, Request $request)
    {
        $validation = Validator::make($request->all(), [
            // 'vendor_id' => 'required',
            'amount' => 'required|numeric|min:0',
        ]);

        if($validation->fails())
        {
            if(isset($validation->errors()->getMessages()['amount'][0])) {
                $message = $validation->errors()->getMessages()['amount'][0];
            } else {
                $message = 'Something went wrong';
            }
            return $this->fail($message, 200);
        }

        $maintenance_vendor = MaintenanceVendor::find($id);

        if(!$maintenance_vendor) return $this->ok('Not found.');

        DB::beginTransaction();
        $maintenance_vendor->update($request->only('vendor_id', 'amount', 'note', 'status'));

        $ids = [];
        foreach ($request->maintenance_vendor_files as $file)
        {
            if(isset($file['id'])) {
                $ids[] = $file['id'];
            } else {
                $ids[] = MaintenanceVendorFile::create([
                    'maintenance_vendor_id' => $maintenance_vendor->id,
                    'url' => MediaLib::generateFileBase64($file['url'], $file['file_ext']),
                    'file_name' => $file['file_name']
                ])->id;
            }
        }

        MaintenanceVendorFile::where('maintenance_vendor_id', $maintenance_vendor->id)->whereNotIn('id', $ids)->delete();

        $maintenance_vendor->maintenance_types()->sync($request->maintenance_type_ids);

        Maintenance::checkStatus($maintenance_vendor->maintenance_id);

        DB::commit();

        return $this->ok();
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $maintenance_vendor = MaintenanceVendor::where('id', $id)->first();
            if($maintenance_vendor) {
                $maintenance_id = $maintenance_vendor->maintenance_id;
                $maintenance_vendor->delete();
                Maintenance::checkStatus($maintenance_id);
            }
            DB::commit();
            return $this->ok();
        } catch (Exception $e) {
            DB::rollBack();
            return $this->fail('Something went wrong');
        }
    }
}
