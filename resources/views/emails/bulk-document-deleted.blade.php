<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The files are deleted</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, Helvetica, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 40px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #008080; padding: 30px; text-align: center;">
                            <!-- SVG Logo: cogwheel + document -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 100 100">
                                <!-- Cogwheel -->
                                <g fill="#ffffff">
                                    <circle cx="35" cy="45" r="12" fill="none" stroke="#ffffff" stroke-width="3"/>
                                    <circle cx="35" cy="45" r="5" fill="#ffffff"/>
                                    <!-- Teeth -->
                                    <rect x="33" y="28" width="4" height="8" rx="1"/>
                                    <rect x="33" y="54" width="4" height="8" rx="1"/>
                                    <rect x="18" y="43" width="8" height="4" rx="1"/>
                                    <rect x="44" y="43" width="8" height="4" rx="1"/>
                                    <rect x="21" y="31" width="7" height="4" rx="1" transform="rotate(45 24.5 33)"/>
                                    <rect x="42" y="52" width="7" height="4" rx="1" transform="rotate(45 45.5 54)"/>
                                    <rect x="21" y="55" width="7" height="4" rx="1" transform="rotate(-45 24.5 57)"/>
                                    <rect x="42" y="34" width="7" height="4" rx="1" transform="rotate(-45 45.5 36)"/>
                                </g>
                                <!-- Document -->
                                <g fill="#ffffff">
                                    <path d="M58 20 H78 L88 30 V75 C88 77 86 79 84 79 H58 C56 79 54 77 54 75 V24 C54 22 56 20 58 20 Z" fill="none" stroke="#ffffff" stroke-width="2.5"/>
                                    <path d="M78 20 V30 H88" fill="none" stroke="#ffffff" stroke-width="2.5"/>
                                    <line x1="62" y1="40" x2="82" y2="40" stroke="#ffffff" stroke-width="2"/>
                                    <line x1="62" y1="48" x2="82" y2="48" stroke="#ffffff" stroke-width="2"/>
                                    <line x1="62" y1="56" x2="82" y2="56" stroke="#ffffff" stroke-width="2"/>
                                    <line x1="62" y1="64" x2="75" y2="64" stroke="#ffffff" stroke-width="2"/>
                                </g>
                            </svg>
                            <h1 style="color: #ffffff; margin: 15px 0 0 0; font-size: 24px;">Note from Document Storage</h1>
                        </td>
                    </tr>
                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px 30px; text-align: center;">
                            <h3 style="color: #333333; margin: 0; font-size: 18px;">
                                The following files are deleted: <strong>{{ $deletedFilenames }}</strong>
                            </h3>
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8f8f8; padding: 20px 30px; text-align: center; color: #999999; font-size: 12px;">
                            &copy; {{ date('Y') }} Document Storage. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
