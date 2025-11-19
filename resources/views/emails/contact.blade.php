<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pesan Baru - SMKN 4 Bogor</title>
</head>
<body style="margin:0; padding:0; font-family:Arial,Helvetica,sans-serif; background-color:#f5f5f5;">

  <table align="center" cellpadding="0" cellspacing="0" width="100%" style="max-width:600px; margin:auto; background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.08);">
    
    <!-- Header -->
<tr>
  <td style="padding:16px 20px; border-bottom:1px solid #e5e7eb; text-align:center; vertical-align:middle;">
    <span style="font-size:16px; font-weight:600; color:#111;">SMKN 4 Bogor</span>
  </td>
</tr>



    <!-- Body -->
    <tr>
      <td style="padding:24px; color:#333;">
        <h2 style="margin:0 0 16px 0; font-size:18px; font-weight:600; color:#111;">Pesan Baru dari Form Kontak</h2>

        <p style="margin:8px 0; font-size:14px; line-height:1.6;">
          <!-- Icon user -->
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#4f46e5" viewBox="0 0 24 24" style="vertical-align:middle; margin-right:6px;">
            <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2V19.2c0-3.2-6.4-4.8-9.6-4.8z"/>
          </svg>
          <strong>Nama:</strong> {{ $name }}
        </p>

        <p style="margin:8px 0; font-size:14px; line-height:1.6;">
          <!-- Icon mail -->
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#2563eb" viewBox="0 0 24 24" style="vertical-align:middle; margin-right:6px;">
            <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 2v.01L12 13 4 6.01V6h16z"/>
          </svg>
          <strong>Email:</strong> {{ $email }}
        </p>

        <p style="margin:12px 0 4px 0; font-size:14px; line-height:1.6;">
          <!-- Icon message -->
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#dc2626" viewBox="0 0 24 24" style="vertical-align:middle; margin-right:6px;">
            <path d="M4 4h16v12H5.17L4 17.17V4m0-2c-1.1 0-2 .9-2 2v20l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2H4z"/>
          </svg>
          <strong>Pesan:</strong>
        </p>
        <p style="margin:0; padding:12px; background:#f9fafb; border:1px solid #e5e7eb; border-radius:6px; font-size:14px; line-height:1.6;">
        {!! nl2br(e($bodyMessage)) !!}
        </p>
      </td>
    </tr>

    <!-- Footer -->
    <tr>
      <td style="background:#f9fafb; padding:16px; text-align:center; font-size:12px; color:#666; border-top:1px solid #e5e7eb;">
        Email ini dikirim otomatis dari sistem website SMKN 4 Bogor.<br>
        <strong>Jangan membalas email ini.</strong>
      </td>
    </tr>
  </table>

</body>
</html>
