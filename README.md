# Iska-Fest Attendance Tracker

Responsive QR-powered attendance system purpose-built for campus events. Generates QR codes, captures attendee information upon scanning, and exports detailed Excel reports using PHP + MySQL.

## Features

- **QR Code Generator**: Batch-generate unique QR links for tickets or passes.
- **Scan → Register Flow**: Web-based camera scanner verifies QR status or opens the registration form immediately.
- **Attendee CRUD**: Search, edit, or delete registrations with automatic QR status sync.
- **Inventory View**: Monitor batches, per-code status, and assignment history.
- **Reporting**: Filter by date range and export the dataset to Excel in one click.
- **UI**: Bootstrap 5 + custom neon glassmorphism theme; fully responsive.

## Tech Stack

- PHP 8+
- MySQL / MariaDB
- Bootstrap 5

## Setup

1. **Clone & install**
   ```bash
   git clone <repo> /opt/lampp/htdocs/Attendance
   cd /opt/lampp/htdocs/Attendance
   ```
2. **Database**
   - Import `database/schema.sql` into MySQL.
   - Update credentials and `BASE_URL` in `config.php`.
3. **Run**
   - Start Apache/MySQL via XAMPP or `sudo /opt/lampp/lampp start`.
   - Visit `http://localhost/Attendance`.

## Key Files

- `config.php` – database + base URL config
- `qr-generator.php` / `qr-codes.php` – QR generation & inventory
- `register.php` – scan landing page & form
- `attendees.php`, `attendees-edit.php`, `attendees-delete.php` – CRUD screens
- `reports.php`, `download-report.php` – analytics + Excel export
- `assets/css/style.css` – gradient glass UI overrides

## Notes

- QR images utilize `api.qrserver.com`; replace with an offline library if needed.
- Limit generation batches to 200 for faster inserts; adjust in `qr-generator.php`.
- Exports use tab-delimited `.xls` for compatibility without extra libraries.


