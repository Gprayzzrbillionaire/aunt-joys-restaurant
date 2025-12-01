# Report Export Setup Guide

## Prerequisites
- PHP 7.4 or higher
- Composer installed on your system

## Installation Steps

1. **Install Composer** (if not already installed):
   - Download from https://getcomposer.org/
   - Follow the installation instructions for Windows

2. **Install Dependencies**:
   - Open Command Prompt as Administrator
   - Navigate to the project directory: `cd c:\xampp\htdocs\aunt-joys-restaurant`
   - Run: `composer install`
   
   OR simply double-click the `install_dependencies.bat` file

3. **Verify Installation**:
   - Check that the `vendor` folder is created in your project root
   - The export buttons should now work in the reports section

## Features Added

### Export Formats
- **PDF**: Professional formatted reports using DomPDF
- **Excel**: Spreadsheet format with proper formatting using PhpSpreadsheet
- **Word**: Document format with tables using PhpWord

### Export Content
- Monthly summary statistics
- Daily revenue breakdown
- Best selling items list
- Professional formatting and styling

## Usage
1. Go to Manager → Reports
2. Select the desired month and year
3. Click "Generate Report" to view the data
4. Use the export buttons to download in your preferred format:
   - Red button: PDF export
   - Green button: Excel export  
   - Blue button: Word export

## Troubleshooting
- If exports don't work, ensure Composer dependencies are installed
- Check that PHP has write permissions for temporary files
- Verify that the `vendor/autoload.php` file exists