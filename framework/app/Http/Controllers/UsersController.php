<?php

namespace App\Http\Controllers;
use Auth;
use Input;
use Redirect;
use Validator;
use App\Model\Role;
use App\Model\User;
use App\Model\Media;
use App\Model\Module;
use App\Core\MediaLib;
use App\Model\UserRole;
use App\Model\Permission;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Model\UserPermission;
use App\Model\VehicleGroupModel;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\EditUserRequest;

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
        $roles = Role::where('enable_status','1')->get(['id', 'name']);
        
        $users = User::all(['id', 'name']);
        
		return view("users.create", compact('roles', 'users'));
	}

	public function destroy(Request $request) {
        $user = User::where('id', '<>', 1)->find($request->id);
        if(!$user) {
            return $this->showNotFound();
        }
        $user->delete();

		return redirect()->route('users.index');
	}

	public function store(UserRequest $request)
    {
        try {
            \DB::beginTransaction();
            $user = User::create([
                "name" => $request->get("first_name") . " " . $request->get("last_name"),
                "email" => $request->get("email"),
                "password" => $request->password,
                "user_type" => 'O',
                "manager_id" => $request->get("manager_id"),
                'api_token' => Str::random(60),
            ]);

            $user->language = 'English-en';
            $user->manager_id = $request->manager_id;
            $user->save();

            if(filled($request->image)) {
				$user->update([
					'image' => MediaLib::generateImageBase64($request->image)
				]);
            }

            if(filled($request->images)) {
                Media::store($request->images, User::class, $user->id);
            }

            if(filled($request->documents)) {
                Media::store($request->documents, User::class, $user->id, true);
            }
            
            if($user) {
                UserRole::store($request->role_ids, $user->id);
            }

            \DB::commit();

            return $this->ok($user);
        } catch (Exception $e) {
            \DB::rollBack();
            return back()->withInput()->withErrors($e->getMessage());
        }
	}

	public function edit($id)
    {
        $user = User::with('images', 'documents')->find($id)->append(['role_ids']);
        if(!$user) return $this->showNotFound();

        $user->image = asset($user->image) ?? '';
        $user->name = $user->name." ";
        $name = explode(' ', $user->name);
        $user['first_name'] = $name ? $name[0] : '';
        $user['last_name'] = $name ? $name[1] : '';
        $roles = Role::where('enable_status','1')->get(['id', 'name']);
        $users = User::where('id', '<>', $user->id)->get(['id', 'name']);

        return view("users.edit", compact('roles', 'users', 'user'));
	}

	public function update(EditUserRequest $request, $id)
    {
        try {
            \DB::beginTransaction();
            $user = User::find($id);
            if(!$user) return $this->showNotFound();

            $user->update([
                'name' => $request->first_name. " ".$request->last_name,
                'email' => $request->email,
                'manager_id' => $request->manager_id,
                'password' => $request->password,
                'status' => 'pending',
            ]);

            if(filled($request->image)) {
				$user->update([
					'image' => MediaLib::generateImageBase64($request->image)
				]);
            }

            if(filled($request->images)) {
                Media::store($request->images, User::class, $id);
            }

            if(filled($request->documents)) {
                Media::store($request->documents, User::class, $id, true);
            }

            if($user) {
                UserRole::store($request->role_ids, $user->id);
            }

            \DB::commit();
            return $this->ok($user);
        } catch (Exception $e) {
            \DB::rollBack();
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
