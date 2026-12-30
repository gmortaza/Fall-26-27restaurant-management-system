<?php
class ActivityLog
{
    private string $file;
    public function __construct(?string $file = null)
    {
        $this->file = $file ?? (__DIR__ . "/activity.log.php");
    }
    public function write(string $user, string $action): void
    {
        $dir = dirname($this->file);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $safeUser = str_replace(["\r", "\n", "|"], " ", trim($user));
        $safeAction = str_replace(["\r", "\n"], " ", trim($action));

        $header = "<?php exit; ?>\n";
        $entry = date("Y-m-d H:i") . " | {$safeUser} | {$safeAction}\n";

        $fp = fopen($this->file, "c+");
        if ($fp === false) {
            return;
        }

        if (flock($fp, LOCK_EX)) {
            fseek($fp, 0, SEEK_END);
            if (ftell($fp) === 0) {
                fwrite($fp, $header);
            }
            fwrite($fp, $entry);
            fflush($fp);
            flock($fp, LOCK_UN);
        }

        fclose($fp);
    }

    public function latest(int $n): array
    {
        if ($n <= 0 || !is_file($this->file)) {
            return [];
        }

        $lines = file($this->file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false || count($lines) <= 1) {
            return [];
        }

        $entries = array_slice($lines, 1);
        return array_reverse(array_slice($entries, -$n));
    }
}
