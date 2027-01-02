' Windows WIA acquisition via VBScript
' Diagnostic: enumerates WIA scanner items and attempts transfer.

On Error Resume Next

Dim fso, mgr, dev, scanner, item, items, i, img, tempPath, guid

Set fso = CreateObject("Scripting.FileSystemObject")

Set mgr = CreateObject("WIA.DeviceManager")
If Err.Number <> 0 Then
    WScript.Echo "ERROR:Cannot create WIA.DeviceManager: " & Err.Description
    WScript.Quit 1
End If
Err.Clear

Set scanner = Nothing

For Each dev In mgr.DeviceInfos
    If dev.Type = 1 Then ' ScannerType
        On Error Resume Next
        Set scanner = dev.Connect
        If Err.Number = 0 Then Exit For
        Set scanner = Nothing
        Err.Clear
    End If
Next

If scanner Is Nothing Then
    WScript.Echo "ERROR:No WIA scanner found."
    WScript.Quit 1
End If

WScript.Echo "SCANNER: " & scanner.Name

' List all top-level items
Set items = scanner.Items
WScript.Echo "ITEM COUNT: " & items.Count

For i = 1 To items.Count
    On Error Resume Next
    Set item = items(i)
    WScript.Echo "ITEM " & i & ": Name=" & item.Name & " Type=" & item.Type & " SubItems=" & item.SubItems.Count
    Err.Clear
Next

' Try transfer from first item
On Error Resume Next
Set item = items(1)
If Err.Number <> 0 Or item Is Nothing Then
    WScript.Echo "ERROR:Cannot get items(1): " & Err.Description
    WScript.Quit 1
End If
Err.Clear

WScript.Echo "Attempting Transfer on item 1..."
Set img = item.Transfer("image/jpeg")
If Err.Number <> 0 Then
    WScript.Echo "ERROR:Transfer failed: " & Err.Description
    WScript.Quit 1
End If
Err.Clear

guid = fso.GetTempName
tempPath = fso.GetSpecialFolder(2) & "\" & "dts-scan-" & guid & ".tmp"

img.SaveFile tempPath

WScript.Echo "SUCCESS:" & tempPath
