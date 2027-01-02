const express = require('express');
const { spawn } = require('child_process');
const fs = require('fs');
const os = require('os');
const path = require('path');
const { PDFDocument } = require('pdf-lib');

const app = express();
const PORT = parseInt(process.env.SCAN_BRIDGE_PORT || '8765', 10);
const TEMP_DIR = os.tmpdir();
// SCAN_COMMAND: an external tool that scans and prints an image file path to stdout.
// Example: $env:SCAN_COMMAND='"C:\Program Files\Epson\...\escansrv.exe" /out "%TEMP%\scan.jpg"'
// If unset, the bridge falls back to Windows WIA (unreliable from Node.js on some systems).
const SCAN_COMMAND = process.env.SCAN_COMMAND || null;
const PS_SCRIPT = path.join(__dirname, 'scan-wia.vbs');
const VBS_HOST = 'cscript.exe';

app.use(express.json());

// CORS: allow the Document Tracking System app (running on a different port)
// to call this bridge from the browser.
app.use((req, res, next) => {
    res.set('Access-Control-Allow-Origin', '*');
    res.set('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
    res.set('Access-Control-Allow-Headers', 'Content-Type, X-XSRF-TOKEN');
    if (req.method === 'OPTIONS') {
        res.status(204).end();
        return;
    }
    next();
});

function cleanup(...files) {
    for (const f of files) {
        try { if (f && fs.existsSync(f)) fs.unlinkSync(f); } catch (e) { /* ignore */ }
    }
}

// Detect image format from magic bytes.
function imageFormat(buffer) {
    if (buffer.length < 4) return null;
    if (buffer[0] === 0xFF && buffer[1] === 0xD8 && buffer[2] === 0xFF) return 'jpg';
    if (buffer[0] === 0x89 && buffer[1] === 0x50 && buffer[2] === 0x4E && buffer[3] === 0x47) return 'png';
    if (buffer[0] === 0x42 && buffer[1] === 0x4D) return 'bmp';
    return null;
}

// Run a scan and return the path of a generated PDF. The scanned image is deleted.
async function runScan() {
    let imagePath;

    if (SCAN_COMMAND) {
        const { execSync } = require('child_process');
        const out = execSync(SCAN_COMMAND, { encoding: 'utf8', maxBuffer: 10 * 1024 * 1024 }).trim();
        if (!out) throw new Error('Scan command produced no output file path.');
        imagePath = out;
        if (!fs.existsSync(imagePath)) {
            throw new Error('Scan command returned a path that does not exist: ' + imagePath);
        }
    } else {
        // WIA fallback — known to have COM threading issues from Node.js on some Windows systems.
        // If this fails, set SCAN_COMMAND to use your Epson's command-line scan tool instead.
        imagePath = await new Promise((resolve, reject) => {
            const child = spawn(VBS_HOST, ['//NoLogo', PS_SCRIPT]);
            let stdout = '', stderr = '';
            child.stdout.on('data', d => stdout += d);
            child.stderr.on('data', d => stderr += d);
            child.on('close', code => {
                stdout = stdout.trim();
                console.log('[bridge] cscript exited with code:', code);
                console.log('[bridge] cscript stdout:', stdout);
                console.log('[bridge] cscript stderr:', stderr);
                if (code !== 0 || !stdout) {
                    reject(new Error('WIA scan failed. Try setting SCAN_COMMAND to use your Epson scanner tool instead. Error: ' + (stderr || stdout || 'no output')));
                    return;
                }
                if (stdout.startsWith('ERROR:')) {
                    reject(new Error(stdout.slice(7)));
                    return;
                }
                imagePath = stdout;
                resolve(imagePath);
            });
        });
        if (!fs.existsSync(imagePath)) throw new Error('Scanned image file was not created.');
    }

    const buf = fs.readFileSync(imagePath);
    cleanup(imagePath); // remove the raw scan image; we only keep the PDF
    const fmt = imageFormat(buf);
    if (!fmt) throw new Error('Could not detect image format of scanned file.');
    if (fmt === 'bmp') throw new Error('BMP scans are not supported by the bridge. Use JPEG/PNG output from your Epson driver.');

    const pdf = await PDFDocument.create();
    let pdfImage;
    if (fmt === 'jpg') pdfImage = await pdf.embedJpg(buf);
    else pdfImage = await pdf.embedPng(buf);

    const { width, height } = pdfImage.size();
    const page = pdf.addPage([width, height]);
    page.drawImage(pdfImage, { x: 0, y: 0, width, height });

    const pdfBytes = await pdf.save();
    const outPath = path.join(TEMP_DIR, 'dts-scan-' + Date.now() + '.pdf');
    fs.writeFileSync(outPath, pdfBytes);
    return outPath;
}

app.post('/scan', async (req, res) => {
    let pdfPath = null;
    try {
        pdfPath = await runScan();
        const data = fs.readFileSync(pdfPath);
        res.set('Content-Type', 'application/pdf');
        res.set('Content-Disposition', 'attachment; filename="scan.pdf"');
        res.set('Cache-Control', 'no-store');
        res.send(data);
    } catch (err) {
        res.status(500).type('text').send(err.message || 'Scan failed');
    } finally {
        cleanup(pdfPath);
    }
});

app.get('/health', (req, res) => res.send('ok'));

app.listen(PORT, '127.0.0.1', () => {
    console.log('[dts-scan-bridge] listening on http://127.0.0.1:' + PORT);
    if (SCAN_COMMAND) {
        console.log('[dts-scan-bridge] custom scan command: ' + SCAN_COMMAND);
    } else {
        console.log('[dts-scan-bridge] default scanner: Windows WIA dialog (Epson TWAIN/WIA driver).');
    }
});
