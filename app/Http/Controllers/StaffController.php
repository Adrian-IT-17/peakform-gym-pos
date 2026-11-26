<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStaffRequest;
use App\Http\Requests\UpdateStaffRequest;
use App\Models\User;
use App\Services\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function __construct(private readonly ImageUploader $images) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $staffMembers = User::query()->when($search, fn ($query) => $query->where(fn ($q) => $q->where('full_name', 'like', "%{$search}%")->orWhere('username', 'like', "%{$search}%")))->latest()->paginate(10)->withQueryString();

        return view('staff.index', compact('staffMembers', 'search'));
    }

    public function create(): View
    {
        return view('staff.create');
    }

    public function store(StoreStaffRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['avatar', 'password_confirmation']);
        if ($request->hasFile('avatar')) {
            $data['avatar'] = $this->images->upload($request->file('avatar'), 'avatars', 256);
        }
        User::create($data);

        return redirect()->route('staff.index')->with('success', 'Staff account created successfully.');
    }

    public function edit(User $staff): View
    {
        return view('staff.edit', compact('staff'));
    }

    public function update(UpdateStaffRequest $request, User $staff): RedirectResponse
    {
        $data = $request->safe()->except(['avatar', 'password_confirmation']);
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }
        if ($request->hasFile('avatar')) {
            $data['avatar'] = $this->images->upload($request->file('avatar'), 'avatars', 256, $staff->avatar);
        }
        $staff->update($data);

        return redirect()->route('staff.index')->with('success', 'Staff account updated successfully.');
    }

    public function destroy(User $staff): RedirectResponse
    {
        if ($staff->is(auth()->user())) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        if ($staff->sales()->exists()) {
            return back()->with('error', 'This staff member cannot be deleted because they recorded sales.');
        }
        $this->images->delete($staff->avatar);
        $staff->delete();

        return back()->with('success', 'Staff account deleted successfully.');
    }
}
