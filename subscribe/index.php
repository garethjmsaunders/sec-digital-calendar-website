<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>SEC digital calendar | Subscribe</title>

    <!-- meta -->
    <link rel="canonical" href="https://seccalendar.org.uk/">
    <meta name="author" content="The Revd Gareth J M Saunders">
    <meta name="copyright" content="Copyright (c) <?php echo(date('Y')); ?> Gareth J M Saunders" />
    <meta name="description" content="Scottish Episcopal Church digital calendar and lectionary in a digital format for importing into Google Calendar, Microsoft Outlook, etc">
    <meta name="generator" content="Sublime Text 3">
    <meta name="host" content="SiteGround">
    <meta name="keywords" content="SEC, Scottish Episcopal Church, pisky, #pisky, calendar, kalendar, lectionary, saints, readings, festivals, Outlook, Google Calendar, iCal, iCalendar" />
    <meta name="rating" content="general" />
    <meta name="robots" content="index" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- favicon -->
    <link rel="shortcut icon" href="../favicon.ico" />
    <link rel="apple-touch-icon" href="../apple-touch-icon.png" />

    <!-- CSS -->
    <link href="../assets/css/bootstrap.min.css" type="text/css" rel="stylesheet">
    <link href="../assets/css/style.css" type="text/css" rel="stylesheet">

</head>

<body class="banner damask damask-default text-center theme">
    <div class="cover-container d-flex w-100 h-100 p-3 mx-auto flex-column">
        <header class="masthead">
            <div class="inner">
                <h2 class="masthead-brand"><a href="../">SEC digital calendar</a></h2>
                <nav class="nav nav-masthead justify-content-center">
                    <a class="nav-link" href="../">Home</a>
                    <a class="nav-link" href="../calendar/">Calendar</a>
                    <a class="nav-link active" href="../subscribe/">Subscribe</a>
                    <a class="nav-link" href="../about/">About</a>
                </nav>
            </div>
        </header>

        <main role="main" class="inner cover text-left">
            <h1>Subscribe</h1>
            <p class="lead">Subscribe to the iCalendar feed to view it alongside your existing calendar.</p>

            <p>To see this information in your digital calendar, subscribe to the iCalendar file for year you wish to follow. This is an <tt>.ics</tt> file hosted by Google Calendar.</p>
            <p><strong>Click the button below</strong> to copy the iCalendar feed URL to your clipboard. Or manually copy and paste the URL from the box  below.</p>

            <!-- 2026-2027 -->
            <h2>2026-2027</h2>
            <p><a href="https://calendar.google.com/calendar/ical/47ace4085e50b1064058ead86710e9dac7f654ff39a4abb2e696bd75e9fbcbe9%40group.calendar.google.com/public/basic.ics" id="js-year-btn" class="btn btn-primary">Copy link to SEC calendar (2026–2027) .ics</a></p>
            <p><textarea id="js-year-textarea" class="w-100 ical-feed text-bg-dark">https://calendar.google.com/calendar/ical/47ace4085e50b1064058ead86710e9dac7f654ff39a4abb2e696bd75e9fbcbe9%40group.calendar.google.com/public/basic.ics</textarea></p>

            <!-- Perpetual -->
            <h2>Perpetual (deprecated)</h2>
            <p>Note: this version is being deprecated. It contains around 27 years' worth of data and it is getting too large and throwing errors with some calendar applications.</p>
            <p><a href="https://calendar.google.com/calendar/ical/1u7edrnsjrmdtqs4k0n79sf6g0%40group.calendar.google.com/public/basic.ics" id="js-perpetual-btn" class="btn btn-secondary">Copy link to SEC calendar (All years) .ics</a></p>
            <p><textarea id="js-perpetual-textarea" class="w-100 text-bg-dark ical-feed" width="100%">https://calendar.google.com/calendar/ical/1u7edrnsjrmdtqs4k0n79sf6g0%40group.calendar.google.com/public/basic.ics</textarea></p>


            <ul>
                <li><a href="https://support.google.com/calendar/answer/37118?hl=en-GB">How to subscribe using Google Calendar</a></li>
                <li><a href="https://support.google.com/calendar/answer/37100?hl=en&co=GENIE.Platform%3DAndroid">How to subscribe using Android</a></li>
                <li><a href="https://support.office.com/en-gb/article/import-or-subscribe-to-a-calendar-in-outlook-com-cff1429c-5af6-41ec-a5b4-74f2c278e98c">How to subscribe using Microsoft Outlook.com</a></li>
                <li><a href="https://support.apple.com/en-gb/guide/calendar/icl1022/mac">How to subscribe using Apple Calendar</a></li>
                <li><a href="https://support.apple.com/en-us/HT202361">How to subscribe using iCloud calendar</a></li>
                <li><a href="https://support.apple.com/en-mn/guide/iphone/ipha0d932e96/ios">How to subscribe using iOS (iPhone, iPad, etc)</a></li>
            </ul>
        </main>

        <footer>
            <p><a href="../">Home</a> &middot; <a href="../calendar/">Calendar</a> &middot; Subscribe &middot; <a href="../colours">Liturgical colours</a> &middot; <a href="../terms/">Terms and conditions</a> &middot; <a href="../about/">About</a></p>
            <p>Website by <a href="https://digitalshed45.co.uk/">Digital Shed45</a> &middot; 2004&ndash;<?php echo date("Y"); ?></p>
        </footer>
    </div>

<script src="../assets/js/jquery-3.6.1.min.js"></script>
<script>

        $(document).ready(function() {
          
            /* Perpetual */
            $('#js-perpetual-btn').click(function(){
                event.preventDefault();

                // Get the text field
                var copyText = document.getElementById('js-perpetual-textarea');

                // Select the text field
                copyText.select();
                // For mobile devices
                copyText.setSelectionRange(0, 99999);
                
                // Copy to clipboard
                navigator.clipboard.writeText(copyText.value).then(() => {
                    alert("SEC calendar (All Years) iCalendar (*.ics) link address copied to clipboard");
                });
            });

            /* Year */
            $('#js-year-btn').click(function(){
                event.preventDefault();

                // Get the text field
                var copyText = document.getElementById('js-year-textarea');

                // Select the text field
                copyText.select();
                // For mobile devices
                copyText.setSelectionRange(0, 99999);
                
                // Copy to clipboard
                navigator.clipboard.writeText(copyText.value).then(() => {
                    alert("SEC calendar (2023-2024) iCalendar (*.ics) link address copied to clipboard");
                });
            });

        });
</script>
    <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/php/analytics-consent.php'; ?>
</body>
</html>