<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function cabinet()
    {
        $applications = Auth::user()->applications()->latest()->get();
        $reviews = Auth::user()->reviews()->latest()->get();
        return view('cabinet', compact('applications', 'reviews'));
    }

    public function create()
    {
        return view('applications.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_type' => ['required', 'string'],
            'start_date' => ['required', 'date'],
            'payment_method' => ['required', 'string'],
        ]);

        Auth::user()->applications()->create($data);

        return redirect()->route('cabinet')->with('success', 'Заявка успешно отправлена на согласование администратору.');
    }

    public function storeReview(Request $request)
    {
        $data = $request->validate([
            'content' => ['required', 'string', 'min:3'],
        ]);

        Auth::user()->reviews()->create($data);

        return redirect()->route('cabinet')->with('success', 'Спасибо за ваш отзыв!');
    }
}