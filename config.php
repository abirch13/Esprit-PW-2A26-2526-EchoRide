<?php
// ============================================================
// config.php - Configuration générale, connexion BDD et email
// Projet : EcoRide1
// ============================================================

// ─── CONSTANTES BASE DE DONNÉES ───────────────────────────
define('DB_HOST',    'localhost');
define('DB_NAME',    'Ecoride1');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');

// ─── CONSTANTES CHEMINS ────────────────────────────────────
define('BASE_URL',  'http://localhost/projetG/');
define('BASE_PATH', dirname(__FILE__) . DIRECTORY_SEPARATOR);

// ─── SESSION ───────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ─── CLASSE DATABASE (Singleton PDO) ──────────────────────
class Database {
    private static ?Database $instance = null;
    private ?PDO $connection = null;

    private function __construct() {
        $this->connect();
    }

    private function connect(): void {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $this->connection = new PDO($dsn, DB_USER, DB_PASS);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die('Erreur de connexion à la base de données : ' . $e->getMessage());
        }
    }

    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): PDO {
        return $this->connection;
    }
}








// ─── FONCTION EMAIL (PHPMailer - optionnel) ───────────────
// Pour activer l'envoi d'email, placez PHPMailer dans :
// libs/PHPMailer/PHPMailer-master/src/
function sendResetCodeEmail(string $to, string $code, string $name): bool {
    $srcPath = BASE_PATH . 'libs' . DIRECTORY_SEPARATOR
             . 'PHPMailer' . DIRECTORY_SEPARATOR
             . 'PHPMailer-master' . DIRECTORY_SEPARATOR
             . 'src' . DIRECTORY_SEPARATOR;

    if (!is_dir($srcPath)) {
        error_log('PHPMailer introuvable : ' . $srcPath);
        return false;
    }

    require_once $srcPath . 'Exception.php';
    require_once $srcPath . 'PHPMailer.php';
    require_once $srcPath . 'SMTP.php';

    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'charcheriabir18@gmail.com';
        $mail->Password   = 'hfoyydutcmpeyzub';
        $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true,
            ]
        ];

        $mail->setFrom('no-reply@ecoride.com', 'Eco Ride');
        $mail->addAddress($to, $name);

        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Subject = 'Reinitialisation de votre mot de passe - Eco Ride';
        $mail->Body    = '<!DOCTYPE html><html><head><style>
            body { font-family: Arial, sans-serif; }
            .container { max-width: 500px; margin: 0 auto; padding: 20px; background: #f4f4f4; }
            .header { background: #00B4D8; color: white; padding: 10px; text-align: center; }
            .code { font-size: 32px; font-weight: bold; color: #00B4D8; text-align: center; padding: 20px; background: white; }
            .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #666; }
        </style></head><body><div class="container">
            <div class="header"><h2>Eco Ride</h2></div>
            <p>Bonjour <strong>' . htmlspecialchars($name) . '</strong>,</p>
            <p>Vous avez demande la reinitialisation de votre mot de passe.</p>
            <div class="code">' . $code . '</div>
            <p>Ce code est valable pendant <strong>15 minutes</strong>.</p>
            <p>Si vous n\'avez pas demande cette reinitialisation, ignorez cet email.</p>
            <div class="footer"><p>2025 Eco Ride</p></div>
        </div></body></html>';
        $mail->AltBody = "Bonjour $name,\n\nCode : $code\n\nValable 15 minutes.\n\n(c) Eco Ride";

        $mail->send();
        return true;

    } catch (\PHPMailer\PHPMailer\Exception $e) {
        error_log('Erreur PHPMailer : ' . $mail->ErrorInfo);
        return false;
    }
}
