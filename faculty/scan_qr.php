<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan QR Code - BCP Event System</title>
    <link rel="shortcut icon" type="image/x-icon" href="../assets/image/bcp.ico">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <link rel="stylesheet" href="assets/styles.css">
    <style>
        #reader {
            width: 100%;
            max-width: 500px;
            margin: 20px auto;
        }
    </style>
</head>
<body>
    <div class="preloader"></div>
    <?php include_once('../includes/faculty_header.php') ?>
    <div class="mcw">
        <div class="cv">
            <div class="content">
                <div class="page-title-container">
                    <h1><i class="fa fa-qrcode" aria-hidden="true"></i> Scan QR Code</h1>
                    <div class="subtitle">
                        Scan QR Code of your Students to Verify Payment Status
                    </div>                
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        Scan QR Code
                    </div>
                    <div class="panel-body">
                        <div class="panel-responsive">
                            <div class="table-responsive" id="announcement">
                                <div id="reader"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function onScanSuccess(decodedText, decodedResult) {
            // Display the result in SweetAlert2 and then restart the scanner
            Swal.fire({
                title: 'QR Code Scanned!',
                text: decodedText,
                icon: 'success',
                confirmButtonText: 'Scan Again',
                willClose: () => {
                    // Restart scanner after displaying result
                    html5QrcodeScanner.scanAgain();
                }
            });
        }

        function onScanError(errorMessage) {
            // Handle any scan error (Optional)
            console.warn(`QR Scan Error: ${errorMessage}`);
        }

        const html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", 
            { fps: 10, qrbox: 250 },
            false // verbose flag (set it to true if you need more logs)
        );
        html5QrcodeScanner.render(onScanSuccess, onScanError);
    </script>
</body>
</html>
