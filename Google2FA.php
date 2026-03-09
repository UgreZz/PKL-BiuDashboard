<?php
// File: Google2FA.php
class Google2FA {
    
    private $issuer;
    
    public function __construct($issuer = '2FA-Login') {
        $this->issuer = $issuer;
    }
    
    // Generate secret key untuk Google Authenticator
    public function createSecret($length = 16) {
        $validChars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = '';
        for ($i = 0; $i < $length; $i++) {
            $secret .= $validChars[random_int(0, 31)];
        }
        return $secret;
    }
    
    // Generate URL untuk QR Code
    public function getQRCodeUrl($label, $secret) {
        $label = rawurlencode($this->issuer . ':' . $label);
        $issuer = rawurlencode($this->issuer);
        return "otpauth://totp/{$label}?secret={$secret}&issuer={$issuer}";
    }
    
    // Ambil QR code dari API online
    public function getQRCodeOnline($label, $secret) {
        $qrData = $this->getQRCodeUrl($label, $secret);
        
        // Coba beberapa API QR Code online
        $apis = [
            // API 1: Google Charts (paling stabil)
            "https://chart.googleapis.com/chart?chs=250x250&cht=qr&chl=" . urlencode($qrData) . "&choe=UTF-8",
            
            // API 2: QR Server
            "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . urlencode($qrData),
            
            // API 3: GoQR
            "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . urlencode($qrData)
        ];
        
        return $apis; // Kembalikan array API untuk dicoba
    }
    
    // Verifikasi kode dari Google Authenticator
    public function verifyCode($secret, $code, $discrepancy = 1) {
        $code = trim($code);
        if (!preg_match('/^\d{6}$/', $code)) {
            return false;
        }
        
        $currentTimeSlice = floor(time() / 30);
        
        for ($i = -$discrepancy; $i <= $discrepancy; $i++) {
            $calculatedCode = $this->getCode($secret, $currentTimeSlice + $i);
            if ($this->timingSafeEquals($calculatedCode, $code)) {
                return true;
            }
        }
        return false;
    }
    
    // Generate kode berdasarkan secret dan waktu
    private function getCode($secret, $timeSlice = null) {
        if ($timeSlice === null) {
            $timeSlice = floor(time() / 30);
        }
        
        $secretKey = $this->base32Decode($secret);
        $time = chr(0) . chr(0) . chr(0) . chr(0) . pack('N*', $timeSlice);
        $hm = hash_hmac('SHA1', $time, $secretKey, true);
        $offset = ord(substr($hm, -1)) & 0x0F;
        $hashPart = substr($hm, $offset, 4);
        $value = unpack('N', $hashPart)[1];
        $value = $value & 0x7FFFFFFF;
        return str_pad($value % 1000000, 6, '0', STR_PAD_LEFT);
    }
    
    // Decode base32 ke string biasa
    private function base32Decode($secret) {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = strtoupper($secret);
        $secret = str_replace('=', '', $secret);
        
        $buffer = 0;
        $bitsLeft = 0;
        $output = '';
        $secretLength = strlen($secret);
        
        for ($i = 0; $i < $secretLength; $i++) {
            $buffer <<= 5;
            $buffer |= strpos($alphabet, $secret[$i]);
            $bitsLeft += 5;
            if ($bitsLeft >= 8) {
                $bitsLeft -= 8;
                $output .= chr(($buffer & (0xFF << $bitsLeft)) >> $bitsLeft);
            }
        }
        return $output;
    }
    
    // Timing safe string comparison
    private function timingSafeEquals($safe, $user) {
        if (function_exists('hash_equals')) {
            return hash_equals($safe, $user);
        }
        
        $safeLen = strlen($safe);
        $userLen = strlen($user);
        if ($userLen != $safeLen) return false;
        
        $result = 0;
        for ($i = 0; $i < $userLen; $i++) {
            $result |= (ord($safe[$i]) ^ ord($user[$i]));
        }
        return $result === 0;
    }
}
?>