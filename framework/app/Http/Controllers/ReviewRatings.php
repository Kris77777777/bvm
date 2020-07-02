<?php

namespace App\Http\Controllers;
use App\Model\ReviewModel;

class ReviewRatings extends Controller {
	public function index() {
//		$data['reviews'] = ReviewModel::get();

        $only_columns = ['name'];

        $order = in_array(request('order'), $only_columns) ? request('order') : 'created_at';

        $data =ReviewModel::when(filled(request('search')), function ($q) {

            $q->whereHas('user', function ($query) {

                    $query->where('name', 'LIKE', '%' . request()->get('search') . '%');

                });

        })->orderBy($order ?? created_at, request('sort') ?? 'desc')

            ->paginate(request('limit') ?? 15)
            ->appends([
                'search' => request('search'),
                'sort' => request('sort'),
                'order' => request('order'),
            ]);

		return view('reviews', compact('data'));
	}
}
