<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>Admission enquiry received</title></head>
<body style="font-family:Arial,sans-serif;color:#102542;line-height:1.6">
<h1>Keystone British Schools</h1>
<h2>New admission enquiry: {{ $enquiry->reference }}</h2>
<p>Received {{ $enquiry->created_at->timezone('Africa/Lagos')->format('d M Y, H:i') }} (Africa/Lagos).</p>
<dl><dt>Parent or guardian</dt><dd>{{ $enquiry->parent_name }}</dd>
<dt>Phone</dt><dd>{{ $enquiry->phone }}</dd><dt>Email</dt><dd>{{ $enquiry->email }}</dd>
<dt>Intended grade</dt><dd>{{ $enquiry->intended_grade }}</dd>
<dt>Day or boarding preference</dt><dd>{{ str_replace('_', ' ', $enquiry->boarding_preference) }}</dd></dl>
<h3>Message</h3><p style="white-space:pre-line">{{ $enquiry->message }}</p>
<p><a href="{{ url('/admin/admission-enquiries/'.$enquiry->id) }}">Open the protected admissions register</a></p>
<p>This is an enquiry, not an admission application or an offer of a place. Treat contact details as confidential.</p>
</body></html>
