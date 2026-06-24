<?php

namespace App\Mail;

use App\Models\ProjectInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ProjectInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public ProjectInvitation $invitation;

    public function __construct(ProjectInvitation $invitation)
    {
        $this->invitation = $invitation;
    }

    public function build()
    {
        return $this->subject(
                'Undangan Bergabung ke Project: ' .
                $this->invitation->project->project_name
            )
            ->view('emails.project-invitation')
            ->with([
                'project' => $this->invitation->project,
                'email' => $this->invitation->email,
                'role' => $this->invitation->role,

                'acceptUrl' => route(
                    'projects.invitations.accept',
                    $this->invitation->token
                ),

                'rejectUrl' => route(
                    'projects.invitations.reject',
                    $this->invitation->token
                ),
            ]);
    }
}