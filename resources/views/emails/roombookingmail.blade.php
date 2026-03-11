<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Booking Confirmation</title>
</head>
<body style="margin:0; padding:0; background:#f4f6f9; font-family:Arial, Helvetica, sans-serif; color:#333;">
    <div style="width:100%; background:#f4f6f9; padding:30px 15px;">
        <div style="max-width:900px; margin:0 auto; background:#ffffff; border-radius:14px; overflow:hidden; box-shadow:0 6px 24px rgba(0,0,0,0.08);">
            
            <!-- Header -->
            <div style="background:linear-gradient(135deg, #0aa84f, #067a39); padding:24px 30px; color:#fff;">
                <h2 style="margin:0; font-size:26px; font-weight:700;">New Room Booking Received</h2>
                <p style="margin:8px 0 0; font-size:14px; opacity:0.95;">
                    A new room booking has been submitted successfully.
                </p>
            </div>

            <!-- Content -->
            <div style="padding:30px;">
                <div style="margin-bottom:20px;">
                    <h3 style="margin:0 0 12px; font-size:18px; color:#111827;">Guest Information</h3>
                    <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                        <tr>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb; background:#f9fafb; width:180px;"><strong>Full Name</strong></td>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $full_name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb; background:#f9fafb;"><strong>Email</strong></td>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $email ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb; background:#f9fafb;"><strong>Phone</strong></td>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $phone ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb; background:#f9fafb;"><strong>NID / Passport</strong></td>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $nid ?? '-' }}</td>
                        </tr>
                    </table>
                </div>

                <div style="margin-bottom:20px;">
                    <h3 style="margin:0 0 12px; font-size:18px; color:#111827;">Booking Details</h3>
                    <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                        <tr>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb; background:#f9fafb; width:180px;"><strong>Floor</strong></td>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $floor_name ?? '-' }}</td>
                        </tr>               
						@php
						$rooms = explode(',', $room_numbers ?? '');
						$acs   = explode(',', $room_acstatus ?? '');
						@endphp
						<tr>
						    <td style="padding:10px 12px; border:1px solid #e5e7eb; background:#f9fafb;">
						        <strong>Room Numbers</strong>
						    </td>
						    <td style="padding:10px 12px; border:1px solid #e5e7eb;">
						        @foreach($rooms as $index => $room)
						            {{ $room }} ({{ $acs[$index] ?? '-' }})<br>
						        @endforeach
						    </td>
						</tr>
                        <tr>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb; background:#f9fafb;"><strong>Check In</strong></td>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $check_in ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb; background:#f9fafb;"><strong>Check Out</strong></td>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $check_out ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb; background:#f9fafb;"><strong>Total Amount</strong></td>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb; color:#0aa84f; font-weight:700;">
                                ৳ {{ number_format((float)($total_amount ?? 0), 2) }}
                            </td>
                        </tr>
                    </table>
                </div>

                <div style="margin-bottom:20px;">
                    <h3 style="margin:0 0 12px; font-size:18px; color:#111827;">Location Information</h3>
                    <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                        <tr>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb; background:#f9fafb; width:180px;"><strong>Division</strong></td>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $division_name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb; background:#f9fafb;"><strong>District</strong></td>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $district_name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb; background:#f9fafb;"><strong>Thana</strong></td>
                            <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $thana_name ?? '-' }}</td>
                        </tr>
                    </table>
                </div>

				    <div style="margin-bottom:20px;">
				<h3 style="margin:0 0 12px; font-size:18px; color:#111827;">Payment Information</h3>

				<table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">

				<!-- CASH PAYMENT -->
				<tr>
				<td style="padding:10px 12px;border:1px solid #e5e7eb;background:#f9fafb;width:180px;">
				<strong>Payment Cash In</strong>
				</td>

				<td style="padding:10px 12px;border:1px solid #e5e7eb;">

				@if($payment_type == 'cash')

				<span style="background:#dcfce7;color:#166534;padding:6px 12px;border-radius:8px;font-weight:700;border:1px solid #86efac;">
				✔ Cash
				</span>

				@else

				<span style="background:#f3f4f6;color:#6b7280;padding:6px 12px;border-radius:8px;border:1px solid #e5e7eb;">
				Cash
				</span>

				@endif

				</td>
				</tr>


				<!-- ONLINE PAYMENT -->
				<tr>
				<td style="padding:10px 12px;border:1px solid #e5e7eb;background:#f9fafb;">
				<strong>Payment Online</strong>
				</td>

				<td style="padding:10px 12px;border:1px solid #e5e7eb;">

				<!-- bKash -->
				@if($payment_type == 'online' && strtolower($pay_method) == 'bkash')

				<span style="background:#ffe4ef;color:#c2185b;padding:6px 12px;border-radius:8px;font-weight:700;border:1px solid #f9a8d4;margin-right:8px;">
				✔ bKash
				</span>

				@else

				<span style="background:#f3f4f6;color:#6b7280;padding:6px 12px;border-radius:8px;border:1px solid #e5e7eb;margin-right:8px;">
				bKash
				</span>

				@endif


				<!-- Nagad -->
				@if($payment_type == 'online' && strtolower($pay_method) == 'nagad')

				<span style="background:#fff7ed;color:#c2410c;padding:6px 12px;border-radius:8px;font-weight:700;border:1px solid #fdba74;">
				✔ Nagad
				</span>

				@else

				<span style="background:#f3f4f6;color:#6b7280;padding:6px 12px;border-radius:8px;border:1px solid #e5e7eb;">
				Nagad
				</span>

				@endif

				</td>
				</tr>


				<!-- TRX -->
				<tr>
				<td style="padding:10px 12px;border:1px solid #e5e7eb;background:#f9fafb;">
				<strong>Transaction ID</strong>
				</td>

				<td style="padding:10px 12px;border:1px solid #e5e7eb;">
				{{ $trx ?? '-' }}
				</td>
				</tr>

				</table>
				</div>

				@php
				    $embeddedImage = null;

				    if (!empty($image_file)) {
				        $fullImagePath = public_path('bookingsimage/' . $image_file);

				        if (file_exists($fullImagePath)) {
				            $embeddedImage = $message->embed($fullImagePath);
				        }
				    }
				@endphp

				@if($embeddedImage)
				    <div style="margin-bottom:20px;">
				        <h3 style="margin:0 0 12px; font-size:18px; color:#111827;">Guest Image</h3>
				        <div style="padding:12px; border:1px solid #e5e7eb; border-radius:10px; background:#fafafa;">
				            <img src="{{ $embeddedImage }}" alt="Guest Image" style="max-width:220px; width:100%; height:auto; border-radius:10px; display:block;">
				        </div>
				    </div>
				@endif

              

                <div style="margin-top:25px; padding:16px; background:#ecfdf3; border:1px solid #bbf7d0; border-radius:10px; color:#166534;">
                    <strong>Booking Status:</strong> A new room booking has been received and saved successfully.
                </div>
            </div>

            <!-- Footer -->
            <div style="padding:18px 30px; background:#f9fafb; border-top:1px solid #e5e7eb; text-align:center; font-size:13px; color:#6b7280;">
                This is an automated booking notification email.
            </div>
        </div>
    </div>
</body>
</html>