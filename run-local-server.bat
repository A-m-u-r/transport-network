@echo off
cd /d "%~dp0"
set "DB_CONNECTION=sqlite"
set "DB_DATABASE=%~dp0database\database.sqlite"
set "APP_URL=http://127.0.0.1:8077"
C:\php\php.exe artisan serve --host=127.0.0.1 --port=8077
