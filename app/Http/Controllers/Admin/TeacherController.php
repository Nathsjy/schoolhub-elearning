<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class TeacherController extends Controller
{
    public function index(Request $request): View
    {
        $query = Teacher::with(['user', 'homeroomClasses'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nip', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $teachers = $query->paginate(10)->withQueryString();

        return view('admin.teachers.index', compact('teachers'));
    }

    public function create(): View
    {
        return view('admin.teachers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'nip' => ['required', 'string', 'max:50', 'unique:teachers,nip'],
            'gender' => ['required', 'in:L,P'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'qualification' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'phone' => $validated['phone_number'] ?? null,
                'is_active' => true,
            ]);

            $teacherRole = Role::firstOrCreate(['name' => 'teacher', 'guard_name' => 'web']);
            $user->assignRole($teacherRole);

            Teacher::create([
                'user_id' => $user->id,
                'nip' => $validated['nip'],
                'gender' => $validated['gender'],
                'phone_number' => $validated['phone_number'] ?? null,
                'qualification' => $validated['qualification'] ?? null,
                'address' => $validated['address'] ?? null,
            ]);
        });

        return redirect()->route('admin.teachers.index')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function show(Teacher $teacher): RedirectResponse
    {
        return redirect()->route('admin.teachers.edit', $teacher);
    }

    public function edit(Teacher $teacher): View
    {
        $teacher->load('user');

        return view('admin.teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($teacher->user_id)],
            'password' => ['nullable', 'string', 'min:6'],
            'nip' => ['required', 'string', 'max:50', Rule::unique('teachers', 'nip')->ignore($teacher->id)],
            'gender' => ['required', 'in:L,P'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'qualification' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated, $teacher) {
            $userUpdate = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone_number'] ?? null,
            ];

            if (! empty($validated['password'])) {
                $userUpdate['password'] = Hash::make($validated['password']);
            }

            $teacher->user->update($userUpdate);

            $teacher->update([
                'nip' => $validated['nip'],
                'gender' => $validated['gender'],
                'phone_number' => $validated['phone_number'] ?? null,
                'qualification' => $validated['qualification'] ?? null,
                'address' => $validated['address'] ?? null,
            ]);
        });

        return redirect()->route('admin.teachers.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Teacher $teacher): RedirectResponse
    {
        DB::transaction(function () use ($teacher) {
            $user = $teacher->user;
            $teacher->delete();
            $user->delete();
        });

        return redirect()->route('admin.teachers.index')->with('success', 'Data guru berhasil dihapus.');
    }
}
