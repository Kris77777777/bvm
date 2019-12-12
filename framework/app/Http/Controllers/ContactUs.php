<?php

namespace App\Http\Controllers;
use App\Model\MessageModel;

class ContactUs extends Controller {
	public function index() {
		$data['messages'] = MessageModel::get();
		return view('contactus', $data);

	}
}
