<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Response;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Sorting functionality
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDirection = $request->get('sort_direction', 'desc');
        
        if (in_array($sortBy, ['name', 'email', 'phone', 'created_at'])) {
            $query->orderBy($sortBy, $sortDirection);
        }

        // Pagination
        $users = $query->paginate(10)->withQueryString();

        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $userData = $request->only(['name', 'email', 'phone']);
        $userData['password'] = Hash::make($request->password);

        // Handle profile picture upload
        if ($request->hasFile('profile_pic')) {
            $profilePic = $request->file('profile_pic');
            $profilePicName = time() . '_' . $profilePic->getClientOriginalName();
            $profilePic->storeAs('public/profile_pics', $profilePicName);
            $userData['profile_pic'] = 'profile_pics/' . $profilePicName;
        }

        // Handle resume upload
        if ($request->hasFile('resume')) {
            $resume = $request->file('resume');
            $resumeName = time() . '_' . $resume->getClientOriginalName();
            $resume->storeAs('public/resumes', $resumeName);
            $userData['resume'] = 'resumes/' . $resumeName;
        }

        User::create($userData);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $userData = $request->only(['name', 'email', 'phone']);
        
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        // Handle profile picture upload
        if ($request->hasFile('profile_pic')) {
            // Delete old profile picture
            if ($user->profile_pic) {
                Storage::delete('public/' . $user->profile_pic);
            }
            
            $profilePic = $request->file('profile_pic');
            $profilePicName = time() . '_' . $profilePic->getClientOriginalName();
            $profilePic->storeAs('public/profile_pics', $profilePicName);
            $userData['profile_pic'] = 'profile_pics/' . $profilePicName;
        }

        // Handle resume upload
        if ($request->hasFile('resume')) {
            // Delete old resume
            if ($user->resume) {
                Storage::delete('public/' . $user->resume);
            }
            
            $resume = $request->file('resume');
            $resumeName = time() . '_' . $resume->getClientOriginalName();
            $resume->storeAs('public/resumes', $resumeName);
            $userData['resume'] = 'resumes/' . $resumeName;
        }

        $user->update($userData);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // Delete associated files
        if ($user->profile_pic) {
            Storage::delete('public/' . $user->profile_pic);
        }
        if ($user->resume) {
            Storage::delete('public/' . $user->resume);
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Export users data to CSV
     */
    public function exportCsv()
    {
        $users = User::all();
        
        $filename = 'users_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, ['ID', 'Name', 'Email', 'Phone', 'Profile Picture', 'Resume', 'Created At']);
            
            // CSV data
            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->phone,
                    $user->profile_pic ? 'Yes' : 'No',
                    $user->resume ? 'Yes' : 'No',
                    $user->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export users data to PDF
     */
    public function exportPdf()
    {
        $users = User::all();
        
        $pdf = Pdf::loadView('users.pdf', compact('users'));
        
        return $pdf->download('users_' . date('Y-m-d_H-i-s') . '.pdf');
    }

    /**
     * Download user's resume
     */
    public function downloadResume(User $user)
    {
        if (!$user->resume || !Storage::exists('public/' . $user->resume)) {
            abort(404, 'Resume not found');
        }

        return Storage::download('public/' . $user->resume);
    }

    /**
     * Download user's profile picture
     */
    public function downloadProfilePic(User $user)
    {
        if (!$user->profile_pic || !Storage::exists('public/' . $user->profile_pic)) {
            abort(404, 'Profile picture not found');
        }

        return Storage::download('public/' . $user->profile_pic);
    }
}
