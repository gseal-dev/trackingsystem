# Windows WIA acquisition — talks to the Epson TWAIN/WIA driver installed on this PC.
# Prints the scanned image temp path to stdout (empty if the user cancelled).

$ErrorActionPreference = 'Stop'

try {
    $d = New-Object -ComObject WIA.CommonDialog
    $img = $null

    # Try the standard method first
    try {
        $img = $d.ShowAcquisition()
    } catch {
        # Fallback method name some WIA versions use
        try {
            $img = $d.ShowAcquisitionImage()
        } catch {
            # Last resort: enumerate devices and pick the first scanner
            $mgr = New-Object -ComObject WIA.DeviceManager
            $scanner = $null
            foreach ($dev in $mgr.DeviceInfos) {
                if ($dev.Type -eq 1) { # ScannerType = 1
                    $scanner = $dev.Connect()
                    break
                }
            }
            if ($scanner -ne $null) {
                $img = $scanner.Items[1].Transfer('image/jpeg')
            }
        }
    }

    if ($img -eq $null) {
        # User cancelled or no scanner found
        exit 0
    }

    $p = [System.IO.Path]::GetTempPath() + 'dts-scan-' + [System.Guid]::NewGuid().ToString() + '.tmp'
    $img.SaveFile($p)
    Console.WriteLine($p)
}
catch {
    # Write error to stderr so the Node bridge can surface it
    [Console]::Error.WriteLine($_.Exception.Message)
    exit 1
}
