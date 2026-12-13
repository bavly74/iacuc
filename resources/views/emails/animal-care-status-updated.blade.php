<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>IACUC Application Status Update</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f7f9; font-family:Arial, Helvetica, sans-serif; color:#243746;">
    @php
        $badgeColors = [
            'approved' => ['bg' => '#dff0d8', 'text' => '#2b542c', 'border' => '#c1e2b3'],
            'disapproved' => ['bg' => '#f2dede', 'text' => '#843534', 'border' => '#ebcccc'],
            'minor_changes' => ['bg' => '#fcf8e3', 'text' => '#8a6d3b', 'border' => '#faebcc'],
            'deferred' => ['bg' => '#d9edf7', 'text' => '#245269', 'border' => '#bce8f1'],
            'pending' => ['bg' => '#edf2f5', 'text' => '#526475', 'border' => '#d9e3e8'],
        ];
        $colors = $badgeColors[$application->status] ?? $badgeColors['pending'];
    @endphp
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f7f9; padding:30px 15px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px; width:100%; background:#ffffff; border:1px solid #d9e3e8; border-radius:8px; overflow:hidden;">
                    <tr>
                        <td style="background:#183c4b; color:#ffffff; padding:24px 28px;">
                            <div style="font-size:12px; letter-spacing:1.5px; color:#d0e8e5; text-transform:uppercase;">
                                Ain Shams University / IACUC
                            </div>
                            <h1 style="margin:8px 0 0; font-size:22px; font-weight:700; color:#ffffff;">
                                Animal Care Application Update
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 16px; font-size:15px; line-height:1.6;">
                                Dear <strong>{{ $application->first_name }} {{ $application->last_name }}</strong>,
                            </p>

                            <p style="margin:0 0 20px; font-size:15px; line-height:1.6;">
                                The status of your IACUC Animal Care application has been updated by the review committee.
                            </p>

                            <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse; margin-bottom:20px;">
                                <tr>
                                    <td style="padding:10px 12px; border:1px solid #d9e3e8; background:#f7fafc; font-weight:700; width:36%; font-size:14px;">
                                        Application ID
                                    </td>
                                    <td style="padding:10px 12px; border:1px solid #d9e3e8; font-size:14px;">
                                        #{{ $application->id }}
                                    </td>
                                </tr>
                                @if(optional($application->researchDetail)->title_en)
                                <tr>
                                    <td style="padding:10px 12px; border:1px solid #d9e3e8; background:#f7fafc; font-weight:700; font-size:14px;">
                                        Research Title
                                    </td>
                                    <td style="padding:10px 12px; border:1px solid #d9e3e8; font-size:14px;">
                                        {{ $application->researchDetail->title_en }}
                                    </td>
                                </tr>
                                @endif
                                <tr>
                                    <td style="padding:10px 12px; border:1px solid #d9e3e8; background:#f7fafc; font-weight:700; font-size:14px;">
                                        New Status
                                    </td>
                                    <td style="padding:10px 12px; border:1px solid #d9e3e8; font-size:14px;">
                                        <span style="display:inline-block; padding:5px 12px; border-radius:4px; font-weight:700; font-size:13px; background:{{ $colors['bg'] }}; color:{{ $colors['text'] }}; border:1px solid {{ $colors['border'] }};">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                </tr>
                            </table>

                            @if(!empty($application->comments))
                            <div style="background:#fcf8e3; border:1px solid #faebcc; border-radius:6px; padding:16px; margin-bottom:20px;">
                                <div style="font-weight:700; font-size:14px; color:#8a6d3b; margin-bottom:8px;">
                                    Committee Comment
                                </div>
                                <div style="font-size:14px; line-height:1.6; color:#5a4722;">
                                    {!! nl2br(e($application->comments)) !!}
                                </div>
                            </div>
                            @endif

                            <p style="margin:0; font-size:14px; line-height:1.6; color:#526475;">
                                Best regards,<br>
                                <strong>Institutional Animal Care and Use Committee (IACUC)</strong><br>
                                Ain Shams University
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
