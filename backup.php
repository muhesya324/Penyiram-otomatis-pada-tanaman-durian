<?php
$backupFile = "backup/db_" . date("Y-m-d_H-i-s") . ".sql";

// lokasi mysqldump
$mysqldump = "C:\\xampp\\mysql\\bin\\mysqldump.exe";

$command = "$mysqldump -u root db_tanaman > $backupFile";

exec($command);

echo "Backup selesai!";
?>