<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Fisik - {{ $guests->count() > 1 ? $guests->count() . ' Tamu' : $guests->first()->name }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Montserrat:wght@300;400;500&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            background: #f0f0f0;
            min-height: 100vh;
            display: flex;
            flex-direction: column; /* Vertical stack */
            justify-content: flex-start; /* Start from top */
            align-items: center;
            padding: 40px 20px 100px; /* Add bottom padding for controls */
            gap: 40px; /* Space between cards */
            color: #444;
        }
        
        .card-container {
            background: white;
            width: 148mm; /* A5 Width */
            height: 210mm; /* A5 Height */
            padding: 15mm;
            position: relative;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }
        
        /* Decorative Border */
        .card-border {
            position: absolute;
            top: 10mm;
            left: 10mm;
            right: 10mm;
            bottom: 10mm;
            border: 2px solid #D4AF37; /* Gold */
            border-radius: 4px;
            pointer-events: none;
            z-index: 10;
        }
        
        .card-border::before {
            content: '';
            position: absolute;
            top: 3px;
            left: 3px;
            right: 3px;
            bottom: 3px;
            border: 1px solid #D4AF37;
            opacity: 0.5;
        }
        
        .header {
            text-align: center;
            padding-top: 10mm;
        }
        
        .wedding-title {
            font-family: 'Montserrat', sans-serif;
            text-transform: uppercase;
            letter-spacing: 4px;
            font-size: 10pt;
            color: #888;
            margin-bottom: 5mm;
        }
        
        .couple-names {
            font-family: 'Cormorant Garmond', serif;
            font-size: 28pt; /* Adjusted for stacking */
            line-height: 1.2;
            color: #2c3e50;
            margin-bottom: 5mm;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .couple-names .separator {
            color: #D4AF37;
            font-style: italic;
            font-size: 24pt;
        }
        
        .invite-text {
            font-family: 'Cormorant Garmond', serif;
            font-style: italic;
            font-size: 14pt;
            margin-bottom: 8mm;
            color: #666;
        }
        
        .guest-section {
            text-align: center;
            margin-bottom: 8mm;
        }
        
        .guest-label {
            font-size: 9pt;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 2mm;
        }
        
        .guest-name {
            font-family: 'Cormorant Garmond', serif;
            font-size: 22pt;
            font-weight: 600;
            color: #000;
            border-bottom: 1px solid #eee;
            display: inline-block;
            padding-bottom: 2mm;
            min-width: 60mm;
        }

        .guest-category {
             font-size: 9pt;
             color: #888;
             margin-top: 2mm;
        }
        
        .event-details {
            display: flex;
            justify-content: space-between;
            text-align: center;
            margin-bottom: 5mm;
            padding: 0 5mm;
        }
        
        .event-box {
            flex: 1;
        }
        
        .event-title {
            font-family: 'Cormorant Garmond', serif;
            font-weight: 600;
            font-size: 14pt;
            color: #D4AF37;
            margin-bottom: 2mm;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .event-date {
            font-size: 10pt;
            margin-bottom: 1mm;
            font-weight: 500;
        }
        
        .event-time {
            font-size: 10pt;
            margin-bottom: 2mm;
            color: #666;
        }
        
        .event-loc {
            font-size: 9pt;
            line-height: 1.4;
            padding: 0 2mm;
        }
        
        .footer {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-bottom: 5mm;
        }
        
        .qr-section {
            margin-bottom: 4mm;
            position: relative;
        }
        
        .qr-code {
            border: 4px solid #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .access-code {
            font-size: 8pt;
            letter-spacing: 2px;
            margin-top: 2mm;
            color: #D4AF37;
            text-transform: uppercase;
            font-weight: 600;
        }
        
        .scan-instruction {
            font-size: 8pt;
            color: #999;
            margin-top: 1mm;
        }
        
        /* Screen Only Elements */
        .controls {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            padding: 15px 30px;
            border-radius: 50px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            display: flex;
            gap: 15px;
            z-index: 1000;
        }
        
        .btn {
            padding: 10px 20px;
            border-radius: 25px;
            border: none;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .btn-print {
            background: #2c3e50;
            color: white;
        }
        
        .btn-print:hover {
            background: #1a252f;
        }
        
        .btn-back {
            background: #f5f5f5;
            color: #666;
        }
        
        .btn-back:hover {
            background: #e0e0e0;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
                display: block; /* Disable flex centering for print */
            }
            
            .card-container {
                box-shadow: none;
                margin: 0;
                width: 100%;
                height: 209mm; /* Almost 210mm to avoid overflow triggering blank page */
                page-break-after: always;
                page-break-inside: avoid;
                float: none;
            }

            /* Remove page break from the last container to avoid empty final page */
            .card-container:last-of-type {
                page-break-after: auto;
            }
            
            .controls {
                display: none;
            }
            
            @page {
                size: A5;
                margin: 0;
            }
        }
    </style>
</head>
<body>
    @foreach($guests as $guest)
    <div class="card-container">
        <div class="card-border"></div>
        
        <div class="header">
            <div class="wedding-title">The Wedding Of</div>
            <div class="couple-names">
                <div>{{ $invitation->groom_name }}</div>
                <div class="separator">&</div>
                <div>{{ $invitation->bride_name }}</div>
            </div>
            <div class="invite-text">
                Mengundang Bapak/Ibu/Saudara/i untuk hadir dalam acara pernikahan kami
            </div>
        </div>
        
        <div class="guest-section">
            <div class="guest-label">Kepada Yth.</div>
            <div class="guest-name">{{ $guest->name }}</div>
            @if($guest->category)
                <div class="guest-category">({{ $guest->category->name }})</div>
            @endif
        </div>
        
        <div class="event-details">
            <div class="event-box">
                <div class="event-title">Akad Nikah</div>
                @if($invitation->akad_date)
                    <div class="event-date">{{ $invitation->akad_date->translatedFormat('l, d F Y') }}</div>
                    <div class="event-time">
                        Pukul {{ \Carbon\Carbon::parse($invitation->akad_time_start)->format('H:i') }} {{ $invitation->akad_timezone }}
                    </div>
                    <div class="event-loc">{{ $invitation->akad_location_name }}</div>
                @else
                    <div class="event-time">Jadwal menyusul</div>
                @endif
            </div>
            
            <div class="event-box">
                <div class="event-title">Resepsi</div>
                @if($invitation->resepsi_date)
                    <div class="event-date">{{ $invitation->resepsi_date->translatedFormat('l, d F Y') }}</div>
                    <div class="event-time">
                        Pukul {{ \Carbon\Carbon::parse($invitation->resepsi_time_start)->format('H:i') }} {{ $invitation->resepsi_timezone }}
                    </div>
                    <div class="event-loc">{{ $invitation->resepsi_location_name }}</div>
                @else
                    <div class="event-time">Jadwal menyusul</div>
                @endif
            </div>
        </div>
        
        <div class="footer">
            <div class="qr-section">
                <div class="qr-code">
                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(100)->margin(1)->generate(json_encode($guest->qr_data)) !!}
                </div>
            </div>
            <div class="access-code">ACCESS PASS</div>
            <div class="scan-instruction">Tunjukkan QR Code ini kepada penerima tamu</div>
        </div>
    </div>
    @endforeach
    
    <div class="controls">
        <a href="{{ route('admin.guest.index') }}" class="btn btn-back">← Kembali</a>
        <button onclick="window.print()" class="btn btn-print">🖨️ Cetak Undangan</button>
    </div>
</body>
</html>
