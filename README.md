# simple backup script in PHP

Backup script for a given source folder into a destination folder.

author: bogi99@gmail.com

note: this script uses tar to create a compressed backup file of a given source folder

it also logs to syslog in addition to the console just in case someone is looking

! please arrange for testing your backup, and verify that it works as expected.

syslog entries are tagged with the script name ( you can rename it if you want ) so it is easier to track with a log analyzer
