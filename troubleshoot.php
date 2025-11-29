<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XAMPP MySQL Troubleshooting Guide</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; margin: 20px; }
        h1, h2 { color: #333; }
        .step { margin-bottom: 20px; }
        .code { background-color: #f4f4f4; padding: 10px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <h1>XAMPP MySQL Troubleshooting Guide</h1>
    <p>Follow these steps to resolve issues with starting the MySQL service in XAMPP.</p>

    <div class="step">
        <h2>Step 1: Check for Port Conflicts</h2>
        <p>MySQL typically runs on port 3306. If another application is using this port, MySQL will fail to start. Here’s how to check:</p>
        <ol>
            <li>Open the XAMPP Control Panel.</li>
            <li>Click the <strong>Netstat</strong> button to see a list of active ports.</li>
            <li>Look for an application using port 3306. If you find one, you can either stop that application or change the MySQL port.</li>
        </ol>
    </div>

    <div class="step">
        <h2>Step 2: Review MySQL Error Logs</h2>
        <p>The MySQL error log can provide specific details about why the service is failing to start.</p>
        <ol>
            <li>In the XAMPP Control Panel, click the <strong>Logs</strong> button next to the MySQL module.</li>
            <li>Select <strong>mysql_error.log</strong> to open the log file.</li>
            <li>Look for any recent error messages that indicate the cause of the problem.</li>
        </ol>
    </div>

    <div class="step">
        <h2>Step 3: Run XAMPP as an Administrator</h2>
        <p>Sometimes, permission issues can prevent XAMPP from starting services correctly.</p>
        <ol>
            <li>Close the XAMPP Control Panel completely.</li>
            <li>Right-click the XAMPP Control Panel shortcut and select <strong>Run as administrator</strong>.</li>
            <li>Try starting the MySQL service again.</li>
        </ol>
    </div>

    <p>If you've tried these steps and are still unable to start MySQL, please let me know what you found, and we can continue troubleshooting.</p>
</body>
</html>
