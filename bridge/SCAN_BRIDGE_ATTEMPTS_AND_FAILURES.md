# Scan Bridge — What We Tried and What Failed

**Project:** Document Tracking System (Laravel)  
**Goal:** Add a **"Scan document"** button so staff can click it and scan directly from their Epson USB scanner into the system.  
**Where the app lives:** Synology NAS (Docker).  
**Where the scanners live:** USB-attached to Windows staff workstations.

---

## Summary

We built the button and the website side correctly, but we could not get the computer to talk to the Epson scanner automatically. The "Scan document" button does not work yet. Staff can still scan manually and upload the PDF using the existing "Click to browse" button.

---

## What we changed on the website

- Added a **"Scan document"** button on the Add Document page (`resources/views/documents/upload.blade.php`).
- When clicked, it asks a small helper program (called the "bridge") running on the same PC to scan the document, then uploads the scanned PDF to the system automatically.
- The website itself accepts PDFs already — no changes were needed there.

---

## What we tried on the staff PC (the bridge)

We created a small helper program in the `bridge/` folder that runs on each Windows PC. It is supposed to receive a request from the website, tell the Epson scanner to scan, and send the scanned file back to the website.

We tried several ways to make the helper talk to the scanner:

### Try 1 — Windows built-in scanner dialog (PowerShell)

We tried to open the standard Windows scanning window so the user could click Scan.

**What happened:** The helper could not open the scanner window. Error messages included:
- "Method ... does not contain a method named 'ShowAcquisition'"
- "Invalid class string"

**Why:** The Windows scanning parts (called WIA) did not work when started from the helper program, even though they work when you test them by hand.

### Try 2 — Windows VBScript dialog

We tried a different scripting language (VBScript) to open the scanner dialog.

**What happened:** The script ran but produced no scanned file. The scanner dialog either did not appear or was empty.

### Try 3 — Direct scanner control (VBScript + WIA)

We tried to connect directly to the Epson scanner and grab the image without showing a window.

**What happened:** The helper found the Epson scanner (it saw 1 device), but when it tried to actually take the scan, it failed with:
- "Transfer failed: Invalid class string"

**Why:** The scanner's software pieces cannot be used by the helper program on this computer. This is a Windows limitation, not something we can fix easily.

### Try 4 — Epson command-line tool

We looked for an Epson program that can be run from the command line (no window, just scan and save).

**What happened:** The only Epson programs found were:
- `es2notify`
- `es2devedit`
- `es2utility`
- `es2launcher`

These all open windows where you click buttons. None of them can scan silently and tell the helper where the file is.

---

## Other ideas we looked at but did not build

- **AutoHotkey:** A script that clicks buttons on the screen automatically. Too fragile — screen sizes, window positions, and pop-ups differ on every PC, so it breaks easily.
- **Commercial scanning software:** Works well but costs money (paid license).
- **Manual scan + upload:** Staff scan with Epson software, save the PDF, then use the existing **"Click to browse"** button in the system. This works today.

---

## Where things stand now

| Part | Status |
|------|--------|
| Website "Scan document" button | Built and ready |
| Website upload of PDF | Already worked, no changes needed |
| Local helper on PC (the bridge) | Built but cannot scan automatically |
| Epson scanner detection | PC sees the scanner, but helper cannot use it |
| Working way to scan today | Scan manually with Epson software, then click "Click to browse" |

---

## Explanation for non-technical people

*(You can read this part out loud or print it for staff)*

### What we wanted to do

We wanted to add a **"Scan document"** button inside the computer system. The idea was: you click the button, the Epson scanner on your desk turns on, scans the paper, and the scanned picture saves itself into the system — all in one click.

### What actually happened

The button is there, but it cannot talk to the scanner yet. Think of it like this:

- The computer system is like an office in one building (the Synology NAS).
- The scanner is like a photocopier in a different room (on a staff PC).
- To make the "Scan" button work, we need a messenger that walks between the office and the photocopier, tells it to copy, picks up the paper, and brings it back.

We built the messenger, but the photocopier will not let the messenger use it. The photocopier only lets people press its buttons directly — it does not accept orders from the messenger.

### What you can do right now

You do not need the automatic button to keep working:

1. Put your document on the Epson scanner.
2. Use the normal Epson software on the PC to scan it and save it as a PDF file.
3. In the document system, click **"Click to browse"** (or drag the file into the box).
4. Fill in the details (Reference Number, From Office, Subject, etc.).
5. Click **Upload Document**.

The scanned PDF goes into the system exactly the same way.

### Will the automatic button ever work?

Maybe. It would need either:
- A special Epson scanning tool that works from the command line (we could not find one for your model), or
- A paid scanning program that is made to work inside web browsers.

Until then, the manual scan-and-upload method above is the reliable way to get your scanned documents into the system.
