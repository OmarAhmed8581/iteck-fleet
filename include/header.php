<?php
    session_start();
    // Check if 'FleetId' exists in the session
    if (!isset($_SESSION['FleetId'])) {
        header('Location: index.php');
        exit;
    }
?>  

<!DOCTYPE html>
<html lang="en" style="overflow-x: hidden !important;">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>iTecknologi (FMS) <?php echo isset($title) ? '| ' . $title : ''; ?></title>
    <!-- <script defer src="assets/js/checkSession.js"></script> -->
    <link rel="shortcut icon" href="assets/img/icon/icon.ico" />
    
    <link rel="stylesheet" href="assets/css/plugins/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&amp;display=swap">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/vehicleMaintenance.css">
    <link rel="stylesheet" href="assets/css/dataTableScroll.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/lobibox@1.2.7/dist/css/lobibox.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/multiple-select@1.5.2/dist/multiple-select.min.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
 <link href="https://cdn.jsdelivr.net/npm/virtual-select-plugin@1.1.0/dist/virtual-select.min.css" rel="stylesheet">
    <!-- flatpicker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <script>
        let sessionData;
        let globalFleetId ='';
        let ReportFilter ='';
        let isAdmin =false;
        let FleetUserEnable ='';
        function checkSession() {
            fetch('./session.php', {
                method: 'POST',
            })
                .then(response => response.json())
                .then(session => {
                    if (session.status) {
                        globalFleetId = session.FleetId;
                        sessionData = session;
                        ReportFilter = session.Report
                        FleetUserEnable =  session.FleetuserEnable
                        localStorage.setItem('fleetId', session.FleetId);
                        if(session.FleetId == '1505'){
                            isAdmin = true;
                        }else if(session.FleetId == '1378'){
                            document.getElementById("plotZoneContainer").style.display = "block"
                        }else{
                            isAdmin = false;
                        }

                        
                        document.getElementById('reports-tab').style.display = session.Report == '' ? 'none' : "block"
                      const username = session.username;
                        const capitalizedUsername = username.charAt(0).toUpperCase() + username.slice(1);
                        document.getElementById('usernameText').innerText = capitalizedUsername;

                    } else {
                        alert("Session expired. Please log in again.")
                        location.href = './index.php';
                        localStorage.clear();
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        checkSession();
        setInterval(checkSession, 30000);

    </script>

</head>