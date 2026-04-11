<!DOCTYPE html>
<html>

<head>
    <title>Certificate</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Times New Roman', serif;
            text-align: center;
        }

        .certificate-container {
            width: 1000px;
            margin: 20px auto;

            border: 8px solid #2c3e50;
            padding: 25px;
            box-sizing: border-box;
        }

        .inner-border {
            border: 5px solid #c59d5f;
            /* height: 100%;
            width: 100%; */
            padding: 30px;
            box-sizing: border-box;

        }


        .header {
            margin-bottom: 20px;
        }

        .logo {
            width: 70px;
            vertical-align: middle;
        }

        .platform-name {
            font-size: 34px;
            font-weight: bold;
            color: #2c3e50;
            vertical-align: middle;
            margin-left: 10px;
        }

        .title {
            font-size: 36px;
            font-weight: bold;
            margin-top: 10px;
            color: #2c3e50;
        }


        .subtitle {
            font-size: 18px;
            margin: 15px 0;
        }

        .name {
            font-size: 28px;
            font-weight: bold;
            margin: 20px 0;
            text-transform: uppercase;
        }


        .event {
            font-size: 20px;
            font-weight: bold;
            margin: 10px 0;
        }

        .date {
            font-size: 16px;
            margin-top: 10px;
        }

        .footer {
            margin-top: 50px;
            width: 100%;
        }

        .signature {
            width: 45%;
            display: inline-block;
            text-align: center;
            vertical-align: top;
            min-height: 120px;
        }

        .line {
            width: 120px;
            border-top: 1px solid #000;
            margin: 10px auto;
        }

        .signature-name {
            font-family: 'Lucida Handwriting', 'Lucida Calligraphy', 'Segoe Print', cursive;
            font-size: 26px;
            color: #2c3e50;
            font-style: italic;
        }

        .org-name {
            font-size: 13px;
            color: #34495e;
            margin-top: 5px;
            font-weight: 600;
            line-height: 1.4;
        }
    </style>
</head>

<body>

    <div class="certificate-container">
        <div class="inner-border">
            <div class="header">
                <img src="assets/img/logo/logo.png" class="logo" alt="Evently-logo">
                <span class="platform-name">Evently</span>
            </div>

            <div class="title">Certificate of Participation</div>

            <div class="subtitle">This is proudly presented to</div>

            <div class="name">{{ $student_name }}</div>

            <div class="subtitle">for successfully participating in</div>

            <div class="event">{{ $event_name }}</div>

            <div class="date">Held on {{ $event_date }}</div>

            <div class="footer">
                <div class="signature">
                    <div class="signature-name">
                        Prof. Jay Sharma
                    </div>
                    <div class="line"></div>
                    <div>Organizer</div>
                    <div class="org-name">With Regards, <br>Evently</div>
                </div>

                <div class="signature">
                    <div class="signature-name">
                        Vijay Kumar
                    </div>
                    <div class="line"></div>
                    <div>Coordinator</div>
                </div>
            </div>

        </div>
    </div>

</body>

</html>