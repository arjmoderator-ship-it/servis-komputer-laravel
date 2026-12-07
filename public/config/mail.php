<?php
/**
 * ServisPro - Mail Helper (SMTP real)
 *
 * Cara aktifkan email Gmail:
 * 1. Buka https://myaccount.google.com/apppasswords
 * 2. Buat App Password (pilih Mail + Windows Computer)
 * 3. Isi SMTP_USER dan SMTP_PASS di bawah
 * 4. Pastikan MAIL_ENABLED = true
 */

// ====== KONFIGURASI SMTP (WAJIB DIISI) ======
define('MAIL_ENABLED', true);

define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);                    // 587 = TLS
define('SMTP_USER', 'ISI_EMAIL_GMAIL_KAMU@gmail.com');   // <-- GANTI
define('SMTP_PASS', 'ISI_APP_PASSWORD_16_DIGIT');        // <-- GANTI (App Password, bukan password biasa)
define('SMTP_SECURE', 'tls');                // tls atau ssl

define('MAIL_FROM', SMTP_USER);
define('MAIL_FROM_NAME', 'ServisPro');

// Jangan tampilkan kode di halaman (hanya lewat email)
define('MAIL_DEMO_MODE', false);

/**
 * Kirim email via SMTP (tanpa library eksternal)
 */
function smtpSend(string $to, string $subject, string $htmlBody, string $plainBody = ''): bool {
    $host = SMTP_HOST;
    $port = (int)SMTP_PORT;
    $user = SMTP_USER;
    $pass = SMTP_PASS;
    $from = MAIL_FROM;
    $fromName = MAIL_FROM_NAME;

    if ($user === 'ISI_EMAIL_GMAIL_KAMU@gmail.com' || $pass === 'ISI_APP_PASSWORD_16_DIGIT' || $user === '' || $pass === '') {
        // Belum dikonfigurasi
        error_log('[ServisPro Mail] SMTP belum dikonfigurasi. Isi SMTP_USER & SMTP_PASS di config/mail.php');
        return false;
    }

    $boundary = md5(uniqid(time()));
    $plain = $plainBody !== '' ? $plainBody : strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $htmlBody));

    // Headers email
    $headers = "From: {$fromName} <{$from}>\r\n";
    $headers .= "To: <{$to}>\r\n";
    $headers .= "Subject: {$subject}\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: multipart/alternative; boundary=\"{$boundary}\"\r\n";
    $headers .= "Date: " . date('r') . "\r\n";

    $body  = "--{$boundary}\r\n";
    $body .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
    $body .= chunk_split(base64_encode($plain)) . "\r\n";
    $body .= "--{$boundary}\r\n";
    $body .= "Content-Type: text/html; charset=UTF-8\r\n";
    $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
    $body .= chunk_split(base64_encode($htmlBody)) . "\r\n";
    $body .= "--{$boundary}--\r\n";

    $message = $headers . "\r\n" . $body;

    $errno = 0;
    $errstr = '';
    $context = stream_context_create([
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true,
        ]
    ]);

    $socket = @stream_socket_client(
        "tcp://{$host}:{$port}",
        $errno,
        $errstr,
        30,
        STREAM_CLIENT_CONNECT,
        $context
    );

    if (!$socket) {
        error_log("[ServisPro Mail] Koneksi gagal: $errstr ($errno)");
        return false;
    }

    stream_set_timeout($socket, 30);

    $read = function () use ($socket) {
        $data = '';
        while ($str = fgets($socket, 512)) {
            $data .= $str;
            if (isset($str[3]) && $str[3] === ' ') break;
        }
        return $data;
    };

    $write = function ($cmd) use ($socket) {
        fwrite($socket, $cmd . "\r\n");
    };

    try {
        $read(); // banner
        $write("EHLO servispro.local");
        $read();

        // STARTTLS
        $write("STARTTLS");
        $resp = $read();
        if (strpos($resp, '220') === false) {
            error_log("[ServisPro Mail] STARTTLS gagal: $resp");
            fclose($socket);
            return false;
        }

        if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            error_log('[ServisPro Mail] TLS handshake gagal');
            fclose($socket);
            return false;
        }

        $write("EHLO servispro.local");
        $read();

        // AUTH LOGIN
        $write("AUTH LOGIN");
        $read();
        $write(base64_encode($user));
        $read();
        $write(base64_encode($pass));
        $authResp = $read();
        if (strpos($authResp, '235') === false) {
            error_log("[ServisPro Mail] Auth gagal: $authResp — cek App Password Gmail");
            fclose($socket);
            return false;
        }

        $write("MAIL FROM:<{$from}>");
        $read();
        $write("RCPT TO:<{$to}>");
        $read();
        $write("DATA");
        $read();
        $write($message . "\r\n.");
        $dataResp = $read();
        $write("QUIT");
        fclose($socket);

        $ok = strpos($dataResp, '250') !== false;
        if (!$ok) {
            error_log("[ServisPro Mail] DATA gagal: $dataResp");
        }
        return $ok;
    } catch (Throwable $e) {
        error_log('[ServisPro Mail] Exception: ' . $e->getMessage());
        if (is_resource($socket)) fclose($socket);
        return false;
    }
}

function sendAppEmail(string $to, string $subject, string $htmlBody, string $plainBody = ''): bool {
    // Log selalu (untuk debug)
    $logDir = __DIR__ . '/../storage/email_logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0777, true);
    }
    $logFile = $logDir . '/' . date('Y-m-d') . '.log';
    $entry = "==== " . date('Y-m-d H:i:s') . " ====\nTo: $to\nSubject: $subject\n\n$plainBody\n\n";
    @file_put_contents($logFile, $entry, FILE_APPEND);

    if (!MAIL_ENABLED) {
        return false;
    }

    return smtpSend($to, $subject, $htmlBody, $plainBody);
}

function emailTemplate(string $title, string $content): string {
    return '<!DOCTYPE html><html><head><meta charset="UTF-8"></head>
    <body style="margin:0;padding:0;background:#f4f6f9;font-family:Segoe UI,Arial,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f9;padding:32px 16px;">
      <tr><td align="center">
        <table width="520" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.08);">
          <tr><td style="background:linear-gradient(135deg,#0d6efd,#6610f2);padding:28px;text-align:center;">
            <h1 style="margin:0;color:#fff;font-size:24px;">ServisPro</h1>
            <p style="margin:6px 0 0;color:rgba(255,255,255,0.85);font-size:13px;">Manajemen Servis Komputer</p>
          </td></tr>
          <tr><td style="padding:32px 28px;">
            <h2 style="margin:0 0 16px;color:#222;font-size:18px;">' . htmlspecialchars($title) . '</h2>
            ' . $content . '
          </td></tr>
          <tr><td style="padding:16px 28px;background:#f8f9fa;text-align:center;font-size:12px;color:#888;">
            © 2026 ServisPro — RPL 1. Email otomatis, mohon tidak dibalas.
          </td></tr>
        </table>
      </td></tr>
    </table></body></html>';
}

function sendVerificationCodeEmail(string $to, string $code, string $nama = ''): bool {
    $title = 'Kode Verifikasi Pendaftaran';
    $content = '
      <p style="color:#444;line-height:1.6;">Halo' . ($nama ? ' <strong>' . htmlspecialchars($nama) . '</strong>' : '') . ',</p>
      <p style="color:#444;line-height:1.6;">Gunakan kode berikut untuk menyelesaikan pendaftaran akun ServisPro:</p>
      <div style="text-align:center;margin:28px 0;">
        <span style="display:inline-block;background:#e7f1ff;color:#0d6efd;font-size:32px;font-weight:700;letter-spacing:8px;padding:16px 28px;border-radius:12px;">' . htmlspecialchars($code) . '</span>
      </div>
      <p style="color:#888;font-size:13px;">Kode berlaku 10 menit. Jika Anda tidak meminta kode ini, abaikan email ini.</p>';
    $html = emailTemplate($title, $content);
    $plain = "Kode verifikasi ServisPro: $code (berlaku 10 menit)";
    return sendAppEmail($to, "[ServisPro] Kode Verifikasi: $code", $html, $plain);
}

function sendWelcomeEmail(string $to, string $nama): bool {
    $title = 'Selamat! Akun Anda berhasil terdaftar';
    $content = '
      <p style="color:#444;line-height:1.6;">Halo <strong>' . htmlspecialchars($nama) . '</strong>,</p>
      <p style="color:#444;line-height:1.6;">Email <strong>' . htmlspecialchars($to) . '</strong> telah berhasil didaftarkan di <strong>ServisPro</strong>.</p>
      <p style="color:#444;line-height:1.6;">Anda sekarang dapat login dan mulai mengelola servis komputer, tracking, inventory, dan lainnya.</p>';
    $html = emailTemplate($title, $content);
    return sendAppEmail($to, '[ServisPro] Akun berhasil terdaftar', $html, "Akun $to berhasil terdaftar di ServisPro.");
}

function sendLoginAlertEmail(string $to, string $nama, string $device, string $ip, string $waktu): bool {
    $title = 'Pemberitahuan Login ke Akun Anda';
    $content = '
      <p style="color:#444;line-height:1.6;">Halo <strong>' . htmlspecialchars($nama) . '</strong>,</p>
      <p style="color:#444;line-height:1.6;">Ada aktivitas login ke akun ServisPro Anda:</p>
      <table style="width:100%;border-collapse:collapse;margin:20px 0;font-size:14px;">
        <tr><td style="padding:8px 0;color:#888;width:120px;">Waktu</td><td style="padding:8px 0;color:#222;font-weight:600;">' . htmlspecialchars($waktu) . '</td></tr>
        <tr><td style="padding:8px 0;color:#888;">Perangkat</td><td style="padding:8px 0;color:#222;font-weight:600;">' . htmlspecialchars($device) . '</td></tr>
        <tr><td style="padding:8px 0;color:#888;">IP Address</td><td style="padding:8px 0;color:#222;font-weight:600;">' . htmlspecialchars($ip) . '</td></tr>
      </table>
      <p style="color:#888;font-size:13px;">Jika ini bukan Anda, segera ganti password akun Anda.</p>';
    $html = emailTemplate($title, $content);
    return sendAppEmail($to, '[ServisPro] Login baru ke akun Anda', $html, "Login dari $device ($ip) pada $waktu");
}

function detectDevice(): string {
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    $browser = 'Browser';
    $os = 'Unknown OS';

    if (stripos($ua, 'Edg') !== false) $browser = 'Microsoft Edge';
    elseif (stripos($ua, 'Chrome') !== false) $browser = 'Chrome';
    elseif (stripos($ua, 'Firefox') !== false) $browser = 'Firefox';
    elseif (stripos($ua, 'Safari') !== false) $browser = 'Safari';
    elseif (stripos($ua, 'Opera') !== false || stripos($ua, 'OPR') !== false) $browser = 'Opera';

    if (stripos($ua, 'Windows') !== false) $os = 'Windows';
    elseif (stripos($ua, 'Mac OS') !== false || stripos($ua, 'Macintosh') !== false) $os = 'macOS';
    elseif (stripos($ua, 'Android') !== false) $os = 'Android';
    elseif (stripos($ua, 'iPhone') !== false || stripos($ua, 'iPad') !== false) $os = 'iOS';
    elseif (stripos($ua, 'Linux') !== false) $os = 'Linux';

    return "$browser di $os";
}

function clientIp(): string {
    return $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}
