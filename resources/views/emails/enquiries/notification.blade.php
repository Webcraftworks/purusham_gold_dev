<!doctype html>
<html lang="en">
<body style="margin:0;padding:0;background:#0d0d0d;color:#e9e3d5;font-family:Arial,Helvetica,sans-serif;line-height:1.6;">
	<table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background:#0d0d0d;">
		<tr>
			<td align="center" style="padding:36px 14px;">
				<table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="max-width:680px;background:#171717;border:1px solid #3d321b;border-radius:12px;overflow:hidden;">
					<tr>
						<td style="padding:28px 34px;background:#111;border-bottom:1px solid #4a3b1b;">
							<img src="https://purushamgold.com/assets/frontend/images/logo.png" width="170" alt="Purusham Gold" style="display:block;max-width:170px;height:auto;">
							<div style="margin-top:18px;color:#d4af37;font-size:11px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;">Website enquiry</div>
							<h1 style="margin:7px 0 0;color:#fff;font-size:27px;line-height:1.25;font-weight:700;">New message received</h1>
						</td>
					</tr>
					<tr>
						<td style="padding:30px 34px;">
							<p style="margin:0 0 22px;color:#b8b1a4;font-size:14px;">A visitor has contacted the Purusham Gold team. Here are the details:</p>

							<table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="border-collapse:collapse;background:#111;border:1px solid #352d20;border-radius:8px;">
								<tr>
									<td width="34%" style="padding:13px 16px;color:#9b927f;font-size:12px;border-bottom:1px solid #2c271e;">NAME</td>
									<td style="padding:13px 16px;color:#fff;font-size:14px;border-bottom:1px solid #2c271e;font-weight:bold;">{{ $enquiry->name }}</td>
								</tr>
								<tr>
									<td style="padding:13px 16px;color:#9b927f;font-size:12px;border-bottom:1px solid #2c271e;">EMAIL</td>
									<td style="padding:13px 16px;border-bottom:1px solid #2c271e;"><a href="mailto:{{ $enquiry->email }}" style="color:#d4af37;text-decoration:none;font-size:14px;">{{ $enquiry->email ?: 'Not provided' }}</a></td>
								</tr>
								<tr>
									<td style="padding:13px 16px;color:#9b927f;font-size:12px;border-bottom:1px solid #2c271e;">MOBILE</td>
									<td style="padding:13px 16px;border-bottom:1px solid #2c271e;"><a href="tel:{{ $enquiry->mobile }}" style="color:#d4af37;text-decoration:none;font-size:14px;">{{ $enquiry->mobile }}</a></td>
								</tr>
								<tr>
									<td style="padding:13px 16px;color:#9b927f;font-size:12px;border-bottom:1px solid #2c271e;">SUBJECT</td>
									<td style="padding:13px 16px;color:#fff;font-size:14px;border-bottom:1px solid #2c271e;">{{ $enquiry->subject ?: 'General enquiry' }}</td>
								</tr>
								<tr>
									<td style="padding:13px 16px;color:#9b927f;font-size:12px;">SOURCE</td>
									<td style="padding:13px 16px;color:#fff;font-size:14px;">{{ $enquiry->subject === 'Campaign Lead' ? 'Campaign page' : 'Contact page' }}</td>
								</tr>
							</table>

							<div style="margin-top:26px;padding:20px 22px;background:#211d14;border-left:3px solid #d4af37;border-radius:0 8px 8px 0;">
								<div style="margin-bottom:8px;color:#d4af37;font-size:11px;font-weight:bold;letter-spacing:1.5px;text-transform:uppercase;">Message</div>
								<div style="color:#f5f1e9;font-size:15px;white-space:pre-line;">{{ $enquiry->message }}</div>
							</div>

							@if($enquiry->email)
								<p style="margin:26px 0 0;"><a href="mailto:{{ $enquiry->email }}?subject={{ rawurlencode('Re: ' . ($enquiry->subject ?: 'Your enquiry')) }}" style="display:inline-block;padding:12px 20px;background:#d4af37;color:#111;text-decoration:none;border-radius:5px;font-size:13px;font-weight:bold;">Reply to enquiry</a></p>
							@endif
						</td>
					</tr>
					<tr>
						<td style="padding:20px 34px;background:#111;border-top:1px solid #30281b;color:#827a6c;font-size:12px;">
							{{ config('app.name') }}<br>
							This notification was sent from the website contact form.
						</td>
					</tr>
				</table>
			</td>
		</tr>
	</table>
</body>
</html>
