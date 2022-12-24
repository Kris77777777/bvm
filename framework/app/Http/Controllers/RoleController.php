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
        $data = Role::when(filled(request('name')), function($query) {
                        $query->where('name','LIKE', '%' . request('name') . '%');
                    })
                    ->where('id', '<>', 1)
                    ->orderBy(request('order') ?? 'created_at', request('sort') ?? 'desc')
                    ->paginate(request('limit') ?? 15)
                    ->appends([
                        'name' => request('name'),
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
                'enable_status' => $request->get('enable_status', 0)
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

            $role = Role::with('users')->where('id', '<>', 1)->where('id', $id)->first();

            if(!$role) return $this->fail('Role not found', 404);

            // $enable_status = $request->get('enable_status', false);
            // if (!$enable_status) {
            //     if ($role->users->count()) {
            //         return $this->fail('Can not deactivated, role already in used.', 200);
            //     }
            // }

            $role->permissions()->sync($request->permissions);

            $request->merge(['status' => 'pending']);
            $role->update($request->only('name', 'description', 'enable_status', 'status'));

            DB::commit();

            return $this->ok();
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors('Can not delete role');
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $role = Role::with('users')->where('id', '<>', 1)->find($id);

            if(!$role) {
                return $this->showNotFound();
            }

            if ($role->users->count()) {
                return back()->with(['error' => __('fleet.can_not_delete_resource_in_used', ['attribute' => 'role'])]);
            }

            $role->delete();

            DB::commit();
            return redirect()->to('/roles');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors('Can not delete role');
        }
    }

    public function approve(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $data = Role::find($id);

            if(!$data) {
                return $this->showNotFound();
            }

            $data->update([
                'status' => 'approved',
                'approved_by' => auth()->user()->id
            ]);

            session()->put('success', 'Role has been approved successfully');
            DB::commit();

            return redirect()->to('/roles');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->fail($e->getMessage(), 500);
        }
    }
}
