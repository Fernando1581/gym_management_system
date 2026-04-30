<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Member;
use App\Models\MemberPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    // Display the Member Portal (requires login)
    public function index()
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('register.show');
        }

        $member = Member::where('email', $user->email)->first();

        return view('member-portal', compact('member'));
    }

    // Show the Registration Form
    public function showRegistration()
    {
        return view('registration');
    }

    // Process the Registration
    public function storeRegistration(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|unique:members,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|confirmed|min:8',
        ]);

        $memberId = 'FC-' . strtoupper(Str::random(6));

        $user = User::create([
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'phone' => $validated['phone'],
            'member_id' => $memberId,
        ]);

        // Only basic info - plan data goes in member_plans table
        $member = Member::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'phone_number' => $validated['phone'],
            'email' => $validated['email'],
        ]);

        Auth::login($user);
        return redirect()->route('member.portal');
    }

    // Update member plan from admin dashboard
    public function updatePlan(Request $request, $id)
    {
        // Create plan record in member_plans table (linked by member_id)
        MemberPlan::create([
            'member_id' => $id,
            'membership_plan' => $request->plan,
            'due_date' => $request->due_date,
            'status' => $request->status ?? 'Active',
        ]);
        
        return redirect()->route('members.index')->with('success', 'Member plan updated successfully!');
    }

    public function updateMember(Request $request, $id)
    {
        $member = Member::findOrFail($id);
        
        $member->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone_number' => $request->phone_number,
            'email' => $request->email,
        ]);
        
        // Also update the user account
        $user = User::where('email', $member->email)->first();
        if ($user) {
            $user->update([
                'name' => $request->first_name . ' ' . $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone_number,
            ]);
        }
        
        if ($request->plan) {
            MemberPlan::create([
                'member_id' => $id,
                'membership_plan' => $request->plan,
                'due_date' => $request->due_date,
                'status' => $request->status ?? 'Active',
            ]);
        }
        
        return redirect()->route('members.index')->with('success', 'Member updated successfully!');
    }

    // Logout Function
    public function logout()
    {
        Auth::logout();
        return redirect('/')->with('success', 'Logged out successfully.');
    }

    public function storeByAdmin(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|unique:members,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|min:8',
        ]);

        $memberId = 'FC-' . strtoupper(Str::random(6));

        $user = User::create([
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'phone' => $validated['phone'],
            'member_id' => $memberId,
        ]);

        Member::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'phone_number' => $validated['phone'],
            'email' => $validated['email'],
        ]);

        return redirect()->route('members.index')->with('success', 'Member added successfully!');
    }

}