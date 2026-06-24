<!DOCTYPE html>
<html>
<head>
    <title>Project Invitation</title>
</head>
<body style="font-family: Arial; background:#f5f5f5; padding:20px;">

    <div style="max-width:600px;margin:auto;background:#fff;padding:20px;border-radius:10px;">

        <h2>🚀 You're Invited to a Project</h2>

        <p>Hello,</p>

        <p>You have been invited to join project:</p>

        <h3>{{ $project->project_name }}</h3>

        <p>
            <b>Role:</b> {{ ucfirst($role) }}
        </p>

        <p>
            Please choose:
        </p>

        <div style="margin-top:20px;">
            <a href="{{ $acceptUrl }}"
               style="padding:10px 15px;background:green;color:#fff;text-decoration:none;border-radius:5px;">
                Accept
            </a>

            <a href="{{ $rejectUrl }}"
               style="padding:10px 15px;background:red;color:#fff;text-decoration:none;border-radius:5px;margin-left:10px;">
                Reject
            </a>
        </div>

        <p style="margin-top:20px;font-size:12px;color:#888;">
            This invitation will expire automatically.
        </p>

    </div>

</body>
</html>