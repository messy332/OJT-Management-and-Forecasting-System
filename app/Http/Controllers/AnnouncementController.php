<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Announcement;

class AnnouncementController extends Controller
{
    /**
     * Display announcements for the current user's role
     */
    public function index()
    {
        $user = Auth::user();
        $role = $this->getUserRole($user);
        
        $announcements = Announcement::getForRole($role);
        
        return view('announcements.index', compact('announcements', 'role'));
    }

    /**
     * Show the form for creating a new announcement (Admin, Coordinator, Supervisor only)
     */
    public function create()
    {
        $user = Auth::user();
        
        if (!$this->canPostAnnouncement($user)) {
            abort(403, 'Unauthorized to post announcements.');
        }
        
        return view('announcements.create');
    }

    /**
     * Store a newly created announcement
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        if (!$this->canPostAnnouncement($user)) {
            abort(403, 'Unauthorized to post announcements.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'visible_to_roles' => 'required|array',
            'visible_to_roles.*' => 'in:ojt_student,supervisor,coordinator,admin',
            'priority' => 'required|in:low,normal,high,urgent',
            'published_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:published_at',
        ]);

        $announcement = Announcement::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'posted_by' => $user->name,
            'posted_by_role' => $this->getUserRole($user),
            'visible_to_roles' => $validated['visible_to_roles'],
            'priority' => $validated['priority'],
            'published_at' => $validated['published_at'] ?? now(),
            'expires_at' => $validated['expires_at'] ?? null,
            'status' => 'active',
        ]);

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement posted successfully!');
    }

    /**
     * Display the specified announcement
     */
    public function show($id)
    {
        $user = Auth::user();
        $role = $this->getUserRole($user);
        
        $announcement = Announcement::findOrFail($id);
        
        // Check if user has permission to view this announcement
        if (!in_array($role, $announcement->visible_to_roles)) {
            abort(403, 'Unauthorized to view this announcement.');
        }
        
        return view('announcements.show', compact('announcement'));
    }

    /**
     * Show the form for editing the specified announcement
     */
    public function edit($id)
    {
        $user = Auth::user();
        
        if (!$this->canPostAnnouncement($user)) {
            abort(403, 'Unauthorized to edit announcements.');
        }
        
        $announcement = Announcement::findOrFail($id);
        
        return view('announcements.edit', compact('announcement'));
    }

    /**
     * Update the specified announcement
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        
        if (!$this->canPostAnnouncement($user)) {
            abort(403, 'Unauthorized to update announcements.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'visible_to_roles' => 'required|array',
            'visible_to_roles.*' => 'in:ojt_student,supervisor,coordinator,admin',
            'priority' => 'required|in:low,normal,high,urgent',
            'published_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:published_at',
            'status' => 'required|in:active,archived',
        ]);

        $announcement = Announcement::findOrFail($id);
        $announcement->update($validated);

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement updated successfully!');
    }

    /**
     * Remove the specified announcement
     */
    public function destroy($id)
    {
        $user = Auth::user();
        
        if (!$user->isSuperAdmin()) {
            abort(403, 'Unauthorized to delete announcements.');
        }

        $announcement = Announcement::findOrFail($id);
        $announcement->delete();

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement deleted successfully!');
    }

    /**
     * Archive an announcement
     */
    public function archive($id)
    {
        $user = Auth::user();
        
        if (!$this->canPostAnnouncement($user)) {
            abort(403, 'Unauthorized to archive announcements.');
        }

        $announcement = Announcement::findOrFail($id);
        $announcement->update(['status' => 'archived']);

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement archived successfully!');
    }

    /**
     * Helper: Get user role
     */
    private function getUserRole($user)
    {
        if ($user->isSuperAdmin()) {
            return 'admin';
        } elseif ($user->isCoordinator()) {
            return 'coordinator';
        } elseif ($user->isSupervisor()) {
            return 'supervisor';
        } elseif ($user->isOjtStudent()) {
            return 'ojt_student';
        }
        
        return 'ojt_student'; // Default
    }

    /**
     * Helper: Check if user can post announcements
     */
    private function canPostAnnouncement($user)
    {
        return $user->isSuperAdmin() || $user->isCoordinator() || $user->isSupervisor();
    }
}
