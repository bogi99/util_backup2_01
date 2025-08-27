#!/usr/bin/env php
<?php
/**
 * Backup script for a given source folder into a destination folder.
 * author: bogi99@gmail.com
 * note: this script uses tar to create a compressed backup file of a given source folder
 * it also logs to syslog in addition to the console just in case someone is looking
 * please arrange for testing your backup, and verify that it works as expected.
 * syslog entries are tagged with the script name ( you can rename it if you want ) so it is easier to track with a log analyzer

 */

if ($argc < 3) {
    echo "usage: {$argv[0]} <source folder> <destination folder>" . PHP_EOL;
    syslog(LOG_ERR, "{$argv[0]} invoked with faulty or missing arguments");
    exit(1);
}

$sourceFolder = rtrim($argv[1], DIRECTORY_SEPARATOR);
$destinationFolder = rtrim($argv[2], DIRECTORY_SEPARATOR);

if (!is_dir($destinationFolder)) {
    // mkdir($destinationFolder, 0755, true);
    echo "Error: Destination folder does not exist " . PHP_EOL;
    syslog(LOG_ERR, "{$argv[0]} Error: Destination folder does not exist");
    exit(1);
}

if (!is_writable($destinationFolder)) {
    // mkdir($destinationFolder, 0755, true);
    echo "Error: Destination folder is not writable " . PHP_EOL;
    syslog(LOG_ERR, "{$argv[0]} Error: Destination folder is not writable");
    exit(1);
}

// prepare for backup

$date = date("Y-m-d_H-i-s");

$tarfileName =
    $destinationFolder .
    DIRECTORY_SEPARATOR .
    "{$sourceFolder}_" .
    $date .
    ".tar.gz";

$command = sprintf(
    "tar -czf %s  %s ",
    escapeshellarg($tarfileName),

    escapeshellarg($sourceFolder),
);

// exec($command, $output, $returncode);
syslog(LOG_INFO, "{$argv[0]} Backup started for {$sourceFolder}");

// echo $command . "\n";
exec($command, $output, $returncode);

if ($returncode !== 0) {
    echo "Error: Backup failed" . PHP_EOL;
    syslog(
        LOG_ERR,
        "{$argv[0]} Error: Backup for {$sourceFolder} into {$tarfileName} failed",
    );
    exit(1);
}

syslog(
    LOG_INFO,
    "{$argv[0]} Backup ended for {$sourceFolder} {$tarfileName} created successfully",
);

