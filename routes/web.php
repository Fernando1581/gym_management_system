<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\TrainerController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', function () {
    return redirect()->route('register.show');
})->name('login');

// Member Registration routes
Route::get('/register', [MemberController::class, 'showRegistration'])->name('register.show');
Route::post('/register', [MemberController::class, 'storeRegistration'])->name('register.submit');

// Unified login submission
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.submit');

// Member Portal
Route::middleware('auth')->group(function () {
    Route::get('/member-portal', [MemberController::class, 'index'])->name('member.portal');
    Route::post('/member/logout', [MemberController::class, 'logout'])->name('member.logout');
});

Route::get('/admin/login', [AuthController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'authenticate'])->name('admin.login.submit');

Route::middleware('auth:manager')->prefix('admin')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        $totalMembers = \App\Models\Member::count();
        $totalTrainers = \App\Models\Trainer::count();
        $totalEquipments = \App\Models\Equipment::count();
        
        $recentMembers = \App\Models\Member::latest()->take(5)->get()->map(function($item) {
            return [
                'type' => 'member',
                'action' => 'New member registered',
                'name' => $item->first_name . ' ' . $item->last_name,
                'detail' => $item->email,
                'time' => $item->created_at
            ];
        });
        
        $recentTrainers = \App\Models\Trainer::latest()->take(5)->get()->map(function($item) {
            return [
                'type' => 'trainer',
                'action' => 'New trainer added',
                'name' => $item->first_name . ' ' . $item->last_name,
                'detail' => $item->specialty,
                'time' => $item->created_at
            ];
        });
        
        $recentEquipments = \App\Models\Equipment::latest()->take(5)->get()->map(function($item) {
            return [
                'type' => 'equipment',
                'action' => 'Equipment added',
                'name' => $item->name,
                'detail' => $item->amount . ' units',
                'time' => $item->created_at
            ];
        });
        
        $allActivities = $recentMembers->concat($recentTrainers)->concat($recentEquipments)
                            ->sortByDesc('time')
                            ->values();
        
        $page = request()->get('activity_page', 1);
        $perPage = 5;
        $total = $allActivities->count();
        $activities = new \Illuminate\Pagination\LengthAwarePaginator(
            $allActivities->forPage($page, $perPage),
            $total,
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query(), 'pageName' => 'activity_page']
        );
        
        return view('dashboard-overview', compact(
            'totalMembers', 
            'totalTrainers', 
            'totalEquipments', 
            'activities'
        ));
    })->name('dashboard');
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
    
    Route::get('/members', function () {
        $members = \App\Models\Member::orderBy('created_at', 'desc')->paginate(5);
        return view('members', compact('members'));
    })->name('members.index');
    
    Route::get('/members/create', function () {
        return view('members.create');
    })->name('members.create');
    
    Route::post('/members/store', [MemberController::class, 'storeByAdmin'])->name('members.store');
    
    Route::get('/members/{id}/edit', function ($id) {
        $member = \App\Models\Member::findOrFail($id);
        return view('member-edit', compact('member'));
    })->name('members.edit');
    
    Route::put('/members/{id}/update-plan', [MemberController::class, 'updatePlan'])->name('members.update-plan');
    Route::put('/members/{id}/update', [MemberController::class, 'updateMember'])->name('members.update');
    
    Route::delete('/members/{id}', function ($id) {
        \App\Models\Member::destroy($id);
        return back()->with('success', 'Member deleted successfully');
    })->name('members.destroy');
    
    // Equipment Management
    Route::get('/equipments', function () {
        $equipments = \App\Models\Equipment::orderBy('created_at', 'desc')->paginate(5);
        return view('equipments', compact('equipments'));
    })->name('equipments.index');
    
    Route::resource('equipments', EquipmentController::class)->except(['index']);
    
    // Trainer Management
    Route::get('/trainers', function () {
        $trainers = \App\Models\Trainer::orderBy('created_at', 'desc')->paginate(5);
        return view('trainers', compact('trainers'));
    })->name('trainers.index');
    
    Route::resource('trainers', TrainerController::class)->except(['index']);
});