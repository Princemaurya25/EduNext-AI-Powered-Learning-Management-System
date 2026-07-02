<?php
// Prevent direct access
if (count(get_included_files()) === 1) {
    exit("Direct access not permitted.");
}

class Mailer {
    /**
     * Send email notifications (Simulated by logging to file + standard mail fallback)
     */
    public static function send($to, $subject, $messageBody, $userName = 'Student') {
        $logDir = dirname(__DIR__) . '/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }

        $logFile = $logDir . '/email_log.txt';
        
        // Premium HTML Email Template
        $htmlEmail = "
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f3f4f6; color: #1f2937; margin: 0; padding: 20px; }
        .email-container { max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); overflow: hidden; border: 1px solid #e5e7eb; }
        .email-header { background-color: #4f46e5; padding: 30px; text-align: center; color: #ffffff; }
        .email-header h1 { margin: 0; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; }
        .email-body { padding: 30px; line-height: 1.6; }
        .email-body p { margin-bottom: 20px; }
        .btn { display: inline-block; padding: 12px 24px; background-color: #4f46e5; color: #ffffff !important; text-decoration: none; border-radius: 6px; font-weight: 600; margin-top: 10px; }
        .email-footer { background-color: #f9fafb; padding: 20px; text-align: center; font-size: 12px; color: #6b7280; border-top: 1px solid #f3f4f6; }
    </style>
</head>
<body>
    <div class='email-container'>
        <div class='email-header'>
            <h1>EduNext AI</h1>
        </div>
        <div class='email-body'>
            <p>Dear <strong>" . htmlspecialchars($userName) . "</strong>,</p>
            <p>" . $messageBody . "</p>
            <p>If you have any questions or need technical support, feel free to use the AI chatbot helper inside your dashboard study classroom.</p>
            <a href='" . APP_URL . "/login' class='btn'>Launch Dashboard</a>
        </div>
        <div class='email-footer'>
            <p>&copy; " . date('Y') . " EduNext AI. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
";

        // Log the email representation
        $logContent = "==================================================\n";
        $logContent .= "Timestamp: " . date('Y-m-d H:i:s') . "\n";
        $logContent .= "To: " . $to . " (" . $userName . ")\n";
        $logContent .= "Subject: " . $subject . "\n";
        $logContent .= "HTML Body Snippet:\n" . $messageBody . "\n";
        $logContent .= "==================================================\n\n";

        file_put_contents($logFile, $logContent, FILE_APPEND);

        // Fallback to standard PHP mail()
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: no-reply@edunext.com" . "\r\n";
        
        // Uncomment to activate actual web mail delivery
        // @mail($to, $subject, $htmlEmail, $headers);

        return true;
    }
}
?>
