<?php

namespace App\Http\Controllers;
use App\Http\Requests\EditUserRequest;
use App\Http\Requests\UserRequest;
use App\Model\Module;
use App\Model\User;
use App\Model\UserPermission;
use App\Model\VehicleGroupModel;
use App\Model\Permission;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Input;
use Redirect;

class UsersController extends Controller {
	public function index() {
		$index['data'] = User::whereUser_type("O")->orWhere('user_type', 'S')->get();
//		$p =User::find(1)->permissions()->get()->pluck('id');
		return view("users.index", $index);
	}

	public function create() {
		$groups = VehicleGroupModel::all();

		$modules = Module::with('actions')->get();

		return view("users.create", compact('groups', 'modules'));
	}

	public function destroy(Request $request) {
		User::find($request->get('id'))->delete();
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

	public function store(UserRequest $request) {
		if ($request->get('is_admin') == '1') {
			$user_type = 'S';
		} else {
			$user_type = 'O';
		}

        $user = User::create([
            "name" => $request->get("first_name") . " " . $request->get("last_name"),
            "email" => $request->get("email"),
            "password" => bcrypt($request->get("password")),
            "user_type" => $user_type,
            "group_id" => $request->get("group_id"),
            'api_token' => Str::random(60),
        ]);

		$user->language = 'English-en';
		$user->save();

		if (Input::hasFile('profile_image') && Input::file('profile_image')->isValid()) {
			$this->upload_file(Input::file('profile_image'), "profile_image", $user->id);
		}

		$user->permissions()->sync(array_keys($request->permission));

		return Redirect::route("users.index");
	}

	public function edit(User $user)
    {
		$groups= VehicleGroupModel::all();

		$user->load('permissions');

        $modules = Module::with('actions')->get();

        return view("users.edit", compact("user", 'groups', 'modules'));
	}

	public function update(EditUserRequest $request)
    {
		$user = User::whereId($request->get("id"))->first();
		$user->name = $request->get("first_name") . " " . $request->get("last_name");
		$user->email = $request->get("email");
		$user->group_id = $request->get("group_id");
		$user->module = serialize($request->get('module'));

		if ($request->get('is_admin') == '1') {
			$user->user_type = 'S';
		} else {
			$user->user_type = 'O';
		}

		if (Auth::user()->user_type == "S" && $user->id == Auth::user()->id) {
			$user->user_type = 'S';
		}

		$user->save();

		if (Input::hasFile('profile_image') && Input::file('profile_image')->isValid()) {
			$this->upload_file(Input::file('profile_image'), "profile_image", $user->id);
		}

        $user->permissions()->sync(array_keys($request->permission));

		return Redirect::route("users.index");
	}

}
