<?php

namespace App\Http\Controllers\Projects;

use App\Http\Controllers\Controller;
use App\Mail\ProjectInvitationMail;
use App\Models\Project;
use App\Models\ProjectInvitation;
use App\Models\ProjectMember;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ProjectInvitationController extends Controller
{
    /**
     * Kirim invitation
     */
    public function sendInvitation(Project $project, $email, $role)
    {

        $exist = ProjectInvitation::where('project_id', $project->id)
            ->where('email', $email)
            ->where('status', 'pending')
            ->exists();

        if ($exist) {
            return;
        }

        $invitation = ProjectInvitation::create([

            'project_id' => $project->id,

            'email' => $email,

            'role' => $role,

            'token' => Str::random(64),

            'status' => 'pending',

            'expires_at' => Carbon::now()->addDays(7),

        ]);

        Mail::to($email)->send(
            new ProjectInvitationMail($invitation)
        );
    }

    /**
     * Accept invitation
     */
    public function accept($token)
    {

        $invitation = ProjectInvitation::where('token', $token)
            ->where('status', 'pending')
            ->firstOrFail();

        if (now()->gt($invitation->expires_at)) {

            return redirect('/login')
                ->with('error', 'Invitation telah expired.');
        }

        $user = User::where('email', $invitation->email)->first();

        if ($user) {

            ProjectMember::firstOrCreate([

                'project_id' => $invitation->project_id,

                'user_id' => $user->id,

            ], [

                'role' => $invitation->role,

            ]);
        }

        $invitation->update([

            'status' => 'accepted',

            'accepted_at' => now(),

        ]);

        return redirect()
            ->route('projects.show', $invitation->project_id)
            ->with('success', 'Berhasil bergabung ke project.');
    }

    /**
     * Reject invitation
     */
    public function reject($token)
    {

        $invitation = ProjectInvitation::where('token', $token)
            ->firstOrFail();

        $invitation->update([

            'status' => 'rejected',

        ]);

        return redirect('/login')
            ->with('success', 'Invitation ditolak.');
    }
}