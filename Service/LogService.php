<?php
namespace Service;

class LogService {
    private static string $logDir = 'Logs/';
    
    public static function log(string $action, string $message): void {
        // Créer le dossier Logs s'il n'existe pas
        if (!file_exists(self::$logDir)) {
            mkdir(self::$logDir, 0777, true);
        }
        
        // Nom du fichier : GENSHIN_MM_YYYY.log
        $fileName = self::$logDir . 'GENSHIN_' . date('m_Y') . '.log';
        
        // Format du log : [DATE HEURE] ACTION : Message
        $logEntry = '[' . date('Y-m-d H:i:s') . '] ' . $action . ' : ' . $message . PHP_EOL;
        
        // Écrire dans le fichier
        file_put_contents($fileName, $logEntry, FILE_APPEND);
    }
    
    public static function getLogFiles(): array {
        if (!file_exists(self::$logDir)) {
            return [];
        }
        
        $files = scandir(self::$logDir);
        $logFiles = [];
        
        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..' && str_ends_with($file, '.log')) {
                $logFiles[] = $file;
            }
        }
        
        return $logFiles;
    }
    
    public static function getLogContent(string $fileName): string {
        $filePath = self::$logDir . $fileName;
        
        if (!file_exists($filePath)) {
            return "Fichier introuvable.";
        }
        
        return file_get_contents($filePath);
    }
}