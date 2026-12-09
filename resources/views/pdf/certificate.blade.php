<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>{{ $request->type->name }} {{ $serial }}</title>
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12pt; color: #0F172A; margin: 40px; }
    .banner { border: 2px solid #B91C1C; color: #B91C1C; padding: 8px; text-align: center; font-weight: bold; }
    h1 { font-size: 20pt; text-align: center; margin: 32px 0 8px; }
    .meta { text-align: center; color: #475569; margin-bottom: 32px; }
    p { line-height: 1.6; }
    .verify { margin-top: 48px; font-size: 10pt; color: #475569; word-break: break-all; }
</style>
</head>
<body>
    <div class="banner">PILOT TEMPLATE — SYNTHETIC DATA — NOT VALID FOR OFFICIAL USE</div>

    <h1>{{ $request->type->name }}</h1>
    <div class="meta">Serial {{ $serial }} · Template v{{ $request->type->template_version }} · Issued {{ $issuedOn }}</div>

    <p>This certifies that <strong>{{ $request->resident->given_name }} {{ $request->resident->family_name }}</strong>,
        resident reference {{ $request->resident->reference }}, requested this certificate for the following purpose:</p>
    <p><em>{{ $request->purpose }}</em></p>

    <p>Official wording, signatory and seal are pending barangay approval and are intentionally omitted.</p>

    <div class="verify">
        Verify this document at:<br>
        {{ $verifyUrl }}
    </div>
</body>
</html>
