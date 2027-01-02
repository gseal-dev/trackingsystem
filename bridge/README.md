# DTS Scan Bridge (per Windows workstation)

The Document Tracking System is hosted on your Synology NAS, but the Epson scanners are USB-attached to staff PCs. A browser cannot reach a USB scanner directly, so each workstation needs this tiny local bridge:

```
Browser (on workstation)  ->  http://localhost:8765/scan  ->  this Node bridge
                                                        ->  Epson via Windows WIA/TWAIN
                                                        ->  returns PDF
Browser then POSTs the PDF to Laravel  /staff/documents/create  (same origin)
```

## What changed in the app

`resources/views/documents/upload.blade.php`
- Added a **"Scan document"** button next to the drag-and-drop upload zone.
- When clicked, it validates the required fields, calls the local bridge, then uploads the returned PDF to your existing Laravel endpoint (`StaffDocumentController@store`) — no backend changes needed.
- Requires the bridge to be running at `http://localhost:8765` on that PC.

## Install on each staff workstation (Windows)

1. Install [Node.js](https://nodejs.org/) (LTS).
2. Open a terminal in `bridge/` and install dependencies:

```powershell
cd C:\path\to\trackingsystem\bridge
npm install
```

3. Start the bridge:

```powershell
npm start
# or set a custom port:
$env:SCAN_BRIDGE_PORT='8765'; npm start
```

The bridge listens on `127.0.0.1:8765` only (not exposed to the network).

## How scanning works

By default the bridge opens the **Windows WIA acquisition dialog** (`scan-wia.ps1`), which uses your Epson scanner's installed TWAIN/WIA driver. The user places the document, clicks Scan in that dialog, and the bridge converts the result to PDF and hands it to the browser.

If your Epson comes with a command-line scan tool, set `SCAN_COMMAND` to a command that scans and prints the image file path to stdout:

```powershell
$env:SCAN_COMMAND='"C:\Program Files\Epson\...\escansrv.exe" /out "%TEMP%\scan.jpg"'
npm start
```

## Deploying to the Synology NAS

Nothing changes on the NAS. The Laravel app stays exactly as-is — `/staff/documents/create` already accepts a PDF (≤10MB) and validates CSRF. The bridge runs on the **Windows workstations**, not on the Synology (the NAS has no USB scanners attached).

## Notes / caveats

- **Epson driver must be installed** on each workstation (Epson Scan 2 / TWAIN / WIA). The bridge uses whatever driver Windows sees.
- The default WIA path shows a scanner dialog (user clicks Scan). Fully silent, driver-less scanning is not possible from a browser; this is the most reliable free approach.
- If you want a true one-click silent scan without any dialog, you'd need a commercial browser scanning SDK (e.g. Dynamsoft Web TWAIN) or your Epson's vendor CLI wired via `SCAN_COMMAND`.
