@php($d = $data)
    <!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Contact Message</title>
</head>
<body>
<h2>New Contact Message</h2>
<p><strong>Name:</strong> {{ $d['name'] }}</p>
<p><strong>Email:</strong> {{ $d['email'] }}</p>
<p><strong>Phone:</strong> {{ $d['phone'] ?? '—' }}</p>
<hr>
<p><strong>Message:</strong></p>
<p style="white-space: pre-line;">{{ $d['message'] }}</p>
</body>
</html>
