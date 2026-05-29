<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $subject ?? 'Notification' }}</title>
</head>

<body
    style="font-family: 'Inter', Helvetica, Arial, sans-serif; margin: 0; padding: 20px; background-color: #F3F4F6; -webkit-text-size-adjust: none;">
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation"
        style="background-color: #F3F4F6; width: 100%; margin: 0; padding: 20px 0;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" role="presentation"
                    style="max-width: 570px; background-color: #FFFFFF; margin: 0 auto; padding: 35px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                    <tr>
                        <td align="center" style="padding-bottom: 30px;">
                            <span style="font-size: 24px; font-weight: 800; color: #4F46E5; letter-spacing: 0.5px;">
                                📬 My<span style="color: #1F2937;">Intern</span>
                            </span>
                        </td>
                    </tr>

                    @if (!empty($greeting))
                        <tr>
                            <td>
                                <h1
                                    style="color: #1F2937; font-size: 22px; font-weight: 700; margin-bottom: 20px; border-bottom: 2px solid #F3F4F6; padding-bottom: 10px; margin-top: 0;">
                                    {{ $greeting }}
                                </h1>
                            </td>
                        </tr>
                    @endif

                    <tr>
                        <td style="color: #4B5563; font-size: 16px; line-height: 1.6; padding-bottom: 20px;">
                            @foreach ($introLines as $line)
                                <p style="margin-bottom: 15px; margin-top: 0;">{!! $line !!}</p>
                            @endforeach
                        </td>
                    </tr>

                    @isset($actionText)
                        <tr>
                            <td align="center" style="padding: 20px 0 30px 0;">
                                <a href="{{ $actionUrl }}"
                                    style="background-color: {{ $level === 'error' ? '#dc2626' : '#4F46E5' }}; color: #FFFFFF; display: inline-block; padding: 12px 24px; font-size: 16px; font-weight: 600; text-decoration: none; border-radius: 8px; box-shadow: 0 2px 4px rgba(79, 70, 229, 0.2);">
                                    {{ $actionText }}
                                </a>
                            </td>
                        </tr>
                    @endisset

                    @if (!empty($outroLines))
                        <tr>
                            <td style="padding-bottom: 25px;">
                                <div
                                    style="color: #4B5563; font-size: 15px; line-height: 1.6; background-color: #F9FAFB; padding: 15px; border-radius: 8px; border-left: 4px solid #4F46E5;">
                                    @foreach ($outroLines as $line)
                                        <p style="margin-bottom: 10px; margin-top: 0;">{!! $line !!}</p>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @endif

                    <tr>
                        <td
                            style="color: #374151; font-size: 15px; font-weight: 600; border-top: 1px solid #E5E7EB; padding-top: 15px;">
                            {!! $salutation !!}
                        </td>
                    </tr>

                    @isset($actionText)
                        <tr>
                            <td style="padding-top: 30px;">
                                <span style="font-size: 12px; color: #9CA3AF; line-height: 1.4; display: block;">
                                    Si vous rencontrez des difficultés avec le bouton "{{ $actionText }}", copiez et
                                    collez l'URL ci-dessous dans votre navigateur :
                                    <br>
                                    <a href="{{ $actionUrl }}"
                                        style="color: #4F46E5; word-break: break-all;">{{ $actionUrl }}</a>
                                </span>
                            </td>
                        </tr>
                    @endisset
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
