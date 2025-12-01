@echo off
echo Installing required dependencies for report export...
cd /d "%~dp0"
composer install
echo.
echo Dependencies installed successfully!
echo You can now use the export functionality in the reports section.
pause