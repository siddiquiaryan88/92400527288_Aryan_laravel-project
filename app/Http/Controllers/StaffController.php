<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStaffRequest;
use App\Http\Requests\UpdateStaffRequest;
use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount(['uploadedDocuments', 'verifiedDocuments']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('employee_id', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('staff.index', compact('users'));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();
        return view('staff.create', compact('departments'));
    }

    public function store(StoreStaffRequest $request)
    {
        $validated = $request->validated();
        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        ActivityLog::log(
            'USER_CREATED',
            "Created user account {$user->name} ({$user->email}) with role {$user->role}.",
            $user
        );

        return redirect()->route('staff.index')
            ->with('success', "User account for {$user->name} created successfully.");
    }

    public function edit(User $staff)
    {
        $departments = Department::orderBy('name')->get();
        return view('staff.edit', compact('staff', 'departments'));
    }

    public function update(UpdateStaffRequest $request, User $staff)
    {
        $validated = $request->validated();

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $staff->update($validated);

        ActivityLog::log(
            'USER_UPDATED',
            "Updated user account {$staff->name} ({$staff->email}).",
            $staff
        );

        return redirect()->route('staff.index')
            ->with('success', "User account for {$staff->name} updated successfully.");
    }

    public function toggleStatus(User $staff)
    {
        if ($staff->id === Auth::id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $newStatus = $staff->status === 'active' ? 'inactive' : 'active';
        $staff->update(['status' => $newStatus]);

        ActivityLog::log(
            'USER_STATUS_TOGGLED',
            "Changed account status of {$staff->name} to {$newStatus}.",
            $staff
        );

        return back()->with('success', "Account status of {$staff->name} set to {$newStatus}.");
    }

    public function destroy(User $staff)
    {
        if ($staff->id === Auth::id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $name = $staff->name;
        $staff->delete();

        ActivityLog::log(
            'USER_DELETED',
            "Deleted user account {$name}."
        );

        return redirect()->route('staff.index')
            ->with('success', "User account {$name} deleted successfully.");
    }
}
