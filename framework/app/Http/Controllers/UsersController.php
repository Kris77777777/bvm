<?php

namespace App\Http\Controllers;
use App\Http\Requests\EditUserRequest;
use App\Http\Requests\UserRequest;
use App\Model\Module;
use App\Model\Role;
use App\Model\User;
use App\Model\UserPermission;
use App\Model\VehicleGroupModel;
use App\Model\Permission;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Input;
use Redirect;
use Validator;
class UsersController extends Controller {
	public function index() {
        $only_columns = ['name','created_at'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $sort=request()->get('sort');

        $q =User::where('deleted_at', null)
            ->when(filled(request('name')), function ($q) {
                $q->where('name','LIKE', '%' . request()->get('name') . '%');
            })
            ->when(filled(request('email')), function ($q) {
                $q->where('email','LIKE', '%' . request()->get('email') . '%');
            })
            ->orderBy($order, request()->get('sort') ?? 'desc');

          $index['data']= $q->paginate(request('limit') ?? 15)
              ->appends([
                  'name' => request('name'),
                  'email' => request('email'),
                  'sort' => request('sort'),
                  'order' => request('order'),
              ]);

		return view("users.index", $index);
	}

	public function create() {
		$groups = VehicleGroupModel::all();

        $roles = Role::where('enable_status','1')->get(['id', 'name']);
        
        $users = User::all(['id', 'name']);
        
		return view("users.create", compact('groups', 'roles', 'users'));
	}

	public function destroy(Request $request) {
        $user = User::where('id', '<>', 1)->find($request->id);
        if(!$user) {
            return $this->showNotFound();
        }
        $user->delete();

		return redirect()->route('users.index');
	}

	private function upload_file($file, $field, $id) {
		$destinationPath = './uploads'; // upload path
		$extension = $file->getClientOriginalExtension();
		$fileName1 = Str::uuid() . '.' . $extension;
		$file->move($destinationPath, $fileName1);
		$user = User::find($id);
		$user->setMeta([$field => $fileName1]);
		$user->save();
	}

	public function store(UserRequest $request)
    {
        try {
            DB::beginTransaction();
            $user = User::create([
                "name" => $request->get("first_name") . " " . $request->get("last_name"),
                "email" => $request->get("email"),
                "password" => bcrypt($request->get("password")),
                "user_type" => 'O',
                "group_id" => $request->get("group_id"),
                'api_token' => Str::random(60),
            ]);

            $user->language = 'English-en';
            $user->manager_id = $request->manager_id;
            $user->save();

            if (Input::hasFile('profile_image') && Input::file('profile_image')->isValid()) {
                $this->upload_file(Input::file('profile_image'), "profile_image", $user->id);
            }

            $user->roles()->sync($request->roles);
            DB::commit();
            return redirect()->route("users.index");
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors($e->getMessage());
        }
	}

	public function edit(User $user)
    {
		$groups= VehicleGroupModel::all();

		$user->load('roles');

        $roles = Role::where('enable_status','1')->get(['id', 'name']);

        $users = User::where('id', '<>', $user->id)->get(['id', 'name']);

        return view("users.edit", ['data' => $user] + compact('groups', 'roles', 'users'));
	}

	public function update(EditUserRequest $request)
    {
        try {
            DB::beginTransaction();
            $user = User::whereId($request->get("id"))->first();
            $user->name = $request->get("first_name") . " " . $request->get("last_name");
            $user->email = $request->get("email");
            $user->group_id = $request->get("group_id");
            $user->module = serialize($request->get('module'));
            $user->manager_id = $request->manager_id;
            $user->status = 'pending';
            $user->save();

            if (Input::hasFile('profile_image') && Input::file('profile_image')->isValid()) {
                $this->upload_file(Input::file('profile_image'), "profile_image", $user->id);
            }

            $user->roles()->sync($request->roles);

            DB::commit();
            return redirect()->route("users.index");
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors($e->getMessage());
        }
	}

    public function password_change(Request $request) {

        $validator = Validator::make($request->all(), [
            'password' => 'required_with:password_confirmation|same:password_confirmation',
            'password_confirmation' =>'required'
        ]);

        if ($validator->passes()) {

            $user = User::find($request->get("user_id"));
            $user->password = bcrypt($request->get("password"));
            $user->save();
            return response()->json(['success'=>'Added new records.']);
        } else {
            return response()->json(['error'=>$validator->errors()->all()]);

        }
    }

    public function approve(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $data = User::find($id);

            if(!$data) {
                return $this->showNotFound();
            }

            $data->update([
                'status' => 'approved',
                'approved_by' => auth()->user()->id
            ]);

            session()->put('success', 'User has been approved successfully');
            DB::commit();

            return redirect()->to('/users');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->fail($e->getMessage(), 500);
        }
    }
}
