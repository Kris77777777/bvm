<?php

namespace App\Http\Controllers;

use App\Model\Role;
use App\Model\Permission;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
{
    public function index()
    {
        $data = Role::whenSearch(request('search'))
                    ->whenWhere('enable_status', request('enable_status'))
                    ->where('id', '<>', 1)
                    ->orderBy(request('order') ?? 'created_at', request('sort') ?? 'desc')
                    ->paginate(request('limit') ?? 15)
                    ->appends([
                        'search' => request('search'),
                        'sort' => request('sort'),
                        'order' => request('order'),
                    ]);

        return view('roles.index', compact('data'));
    }

    public function create()
    {
        $permissions = Permission::with( 'module', 'action')
                                ->has('module')
                                ->has('action')
                                ->get()
                                ->sortBy(function ($permission) {
                                    return [$permission->module->sort, $permission->id];
                                })
                                ->groupBy('module.slug');

        return view('roles.create', compact('permissions'));
    }

    public function show($id)
    {
        $data = Role::find($id);

        $data->permissions = $data->permissions()->pluck('id');

        $permissions = Permission::with( 'module', 'action')
                                ->has('module')
                                ->has('action')
                                ->get()
                                ->sortBy(function ($permission) {
                                    return [$permission->module->sort, $permission->id];
                                })
                                ->groupBy('module.slug');

        return view('roles.edit', compact('permissions', 'data'));
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|unique:roles,name,NULL,id,deleted_at,NULL',
            ]);

            if ($validator->fails()) {
                return $this->fail($validator->errors()->getMessages()['name'][0], 200);
            }

            if($request->is)

            DB::beginTransaction();
            $role = Role::create($request->only('name', 'description') + [
                'enable_status' => !!$request->enable_status
            ]);

            $role->permissions()->sync($request->permissions);
            DB::commit();
            return $this->ok();
        } catch (Exception $e) {
            DB::rollBack();
            return $this->fail('Can not add role', 200);
        }
    }

    public function update($id, Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|unique:roles,name,' . $id . ',id,deleted_at,NULL',
            ]);

            if ($validator->fails()) {
                return $this->fail($validator->errors()->getMessages()['name'][0], 200);
            }

            DB::beginTransaction();

            $role = Role::where('id', '<>', 1)->where('id', $id)->first();

            if(!$role) return $this->fail('Role not found', 200);

            $role->permissions()->sync($request->permissions);

            $role->update($request->only('name', 'description', 'enable_status'));

            DB::commit();

            return $this->ok();
        } catch (Exception $e) {
            DB::rollBack();
            return $this->fail('Can not add role', 200);
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            Role::where('id', '<>', 1)->where('id', $id)->delete();

            DB::commit();
            return redirect()->to('/roles');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors('Can not delete role');
        }
    }
}
