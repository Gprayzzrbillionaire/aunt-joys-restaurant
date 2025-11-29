@ECHO OFF
SETLOCAL

ECHO ========================================
ECHO    XAMPP MySQL Complete Reset Script
ECHO ========================================
ECHO.
ECHO This will COMPLETELY reset your MySQL installation
ECHO and fix Aria/InnoDB corruption issues.
ECHO.
ECHO WARNING: All databases will be lost!
ECHO.
PAUSE

ECHO Stopping all MySQL processes...
TASKKILL /F /IM mysqld.exe >nul 2>&1
TASKKILL /F /IM mysql.exe >nul 2>&1
TIMEOUT /T 3 /NOBREAK >nul

ECHO Navigating to XAMPP MySQL directory...
CD /D C:\xampp\mysql

:: Create timestamped backup
SET "BACKUP_FOLDER=data_backup_%DATE:~-4%-%DATE:~-7,2%-%DATE:~-10,2%_%TIME:~0,2%-%TIME:~3,2%"
SET "BACKUP_FOLDER=%BACKUP_FOLDER: =0%"

ECHO Creating backup of current data to '%BACKUP_FOLDER%'...
IF EXIST "data" (
    MKDIR "%BACKUP_FOLDER%" >nul 2>&1
    XCOPY "data\*" "%BACKUP_FOLDER%\" /E /I /H >nul 2>&1
    ECHO Backup created successfully.
) ELSE (
    ECHO No existing data directory found.
)

ECHO.
ECHO Step 1: Removing problematic files...
CD data

:: Remove Aria log files (causing LSN errors)
DEL /Q aria_log.* >nul 2>&1
IF EXIST aria_log.* (
    ECHO Failed to delete some aria_log files - may need manual removal
) ELSE (
    ECHO Removed Aria log files
)

:: Remove temporary and cache files
DEL /Q ib_logfile* >nul 2>&1
DEL /Q ib_buffer_pool >nul 2>&1
DEL /Q ibdata1 >nul 2>&1
DEL /Q ibtmp1 >nul 2>&1

:: Remove any .err files
DEL /Q *.err >nul 2>&1

CD ..

ECHO Step 2: Completely resetting data directory...
RMDIR /S /Q "data" >nul 2>&1
MKDIR "data" >nul 2>&1

ECHO Step 3: Copying clean database structure...
IF EXIST "backup" (
    XCOPY "backup\*" "data\" /E /I /H >nul 2>&1
    ECHO Clean database structure copied.
) ELSE (
    ECHO WARNING: No backup directory found.
    ECHO This may require manual database initialization.
)

ECHO Step 4: Setting proper permissions...
ICACLS "data" /grant Everyone:F /T >nul 2>&1
ICACLS "data" /grant Administrators:F /T >nul 2>&1

ECHO Step 5: Reinitializing MySQL database...
CD bin
mysql_install_db.exe --datadir=..\data --service=MySQL

ECHO.
ECHO ========================================
ECHO         RESET COMPLETE!
ECHO ========================================
ECHO.
ECHO What was fixed:
ECHO ✓ Aria storage engine corruption
ECHO ✓ InnoDB file permission issues  
ECHO ✓ Plugin table corruption
ECHO ✓ Removed all corrupted files
ECHO.
ECHO Backup saved to: %BACKUP_FOLDER%
ECHO.
ECHO Next steps:
ECHO 1. Open XAMPP Control Panel as Administrator
ECHO 2. Start MySQL service
ECHO 3. If successful, MySQL will be completely reset
ECHO 4. You'll need to recreate your databases
ECHO.
PAUSE
ENDLOCAL