<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        if (!session('is_admin')) {
            return redirect()->route('login');
        }

        $applications = Application::with('user')->latest()->get();
        return view('admin.index', compact('applications'));
    }

    public function updateStatus(Request $request, Application $application)
    {
        if (!session('is_admin')) {
            return redirect()->route('login');
        }

        $request->validate([
            'status' => ['required', 'in:Новая,Мероприятие назначенно,Мероприятие завершено'],
        ]);

        $application->update(['status' => $request->status]);

        return back()->with('success', 'Статус заявки обновлен.');
    }
}
