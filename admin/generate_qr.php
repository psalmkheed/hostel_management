<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../includes/autoloader.inc.php';
require_once __DIR__ . '/../connection/db.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Color\Color;

/**
 * Generate and save a QR code PNG for a given student_id.
 * Returns the saved file path on success, or false on failure.
 */
function generateQrCode(string $student_id): string|false
{
    $dest_dir = __DIR__ . '/../uploads/qr_codes/';

    if (!is_dir($dest_dir)) {
        mkdir($dest_dir, 0777, true);
    }

    $path = $dest_dir . $student_id . '.png';

    $writer = new PngWriter();

    $qrCode = new QrCode(
        data:                 $student_id,
        encoding:             new Encoding('UTF-8'),
        errorCorrectionLevel: ErrorCorrectionLevel::High,
        size:                 300,
        margin:               10,
        roundBlockSizeMode:   RoundBlockSizeMode::Margin,
        foregroundColor:      new Color(0, 0, 0),
        backgroundColor:      new Color(255, 255, 255),
    );

    $result = $writer->write($qrCode);
    $result->saveToFile($path);

    return file_exists($path) ? $path : false;
}

// ── Bulk-regenerate mode ─────────────────────────────────────
if (php_sapi_name() !== 'cli' && basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {

    $conn     = (new Connection())->getConnection();
    $stmt     = $conn->prepare("SELECT student_id FROM students");
    $stmt->execute();
    $students = $stmt->fetchAll(PDO::FETCH_OBJ);

    $generated = 0;
    $failed    = 0;

    foreach ($students as $student) {
        $result = generateQrCode($student->student_id);
        $result ? $generated++ : $failed++;
    }

    echo "<p style='font-family:sans-serif'>✅ Generated: <strong>{$generated}</strong> &nbsp;|&nbsp; ❌ Failed: <strong>{$failed}</strong></p>";
}