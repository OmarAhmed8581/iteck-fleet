<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer library
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

function send_email_accept($toaddrs, $html_file_path, $empname, $phonenumber,$staffname,$reg) {
    // Define CC addresses
   

    try {

        foreach ($toaddrs as $toaddr) {
            // Create a new PHPMailer instance
            $mail = new PHPMailer(true);

            // Server setting
            $mail->isSMTP();
            $mail->Host = 'postoffice.itecknologi.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'watchdog@itecknologi.com';
            $mail->Password = '+-*/Karachi123+-*/';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Sender info
            $mail->setFrom('watchdog@itecknologi.com', 'iTecknologi');

            // Recipients
        
            $mail->addAddress($toaddr);
        


            // Subject
            $mail->Subject = 'Pool Car Employee Form Request Accepted';

           
            // Read and format HTML content
            $html_content = file_get_contents("../".$html_file_path);
            $html_content = str_replace(
                ['{name}', '{phone}','{staffname}','{reg}'], 
                [$empname, $phonenumber,$staffname,$reg], 
                $html_content
            );

            $mail->isHTML(true);
            $mail->Body = $html_content;

            $image_filenames = [
                'logo' => 'Logo2F.png',
              
                'footer' => 'footer.png'
            ];

            foreach ($image_filenames as $cid => $img_path) {
                $mail->addEmbeddedImage($img_path, $cid);
            }

            // Send email
            $mail->send();
        }
        // echo 'Email sent successfully';
    } catch (Exception $e) {
      echo "exception ".$e;
    }
}

function send_email_completed($toaddrs, $html_file_path, $empname, $feedback_link) {
    // Define CC addresses
   

    try {

        foreach ($toaddrs as $toaddr) {
            // Create a new PHPMailer instance
            $mail = new PHPMailer(true);

            // Server setting
            $mail->isSMTP();
            $mail->Host = 'postoffice.itecknologi.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'watchdog@itecknologi.com';
            $mail->Password = '+-*/Karachi123+-*/';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Sender info
            $mail->setFrom('watchdog@itecknologi.com', 'iTecknologi');

            // Recipients
        
            $mail->addAddress($toaddr);
        


            // Subject
            $mail->Subject = 'Pool Car Employee Request Completed';

           
            // Read and format HTML content
            $html_content = file_get_contents("../".$html_file_path);
            $html_content = str_replace(
                ['{name}','{feedback_link}'], 
                [$empname,$feedback_link], 
                $html_content
            );

            $mail->isHTML(true);
            $mail->Body = $html_content;

            $image_filenames = [
                'logo' => 'Logo2F.png',
              
                'footer' => 'footer.png'
            ];

            foreach ($image_filenames as $cid => $img_path) {
                $mail->addEmbeddedImage($img_path, $cid);
            }

            // Send email
            $mail->send();
        }
        // echo 'Email sent successfully';
    } catch (Exception $e) {
      echo "exception ".$e;
    }
}


function send_email_reject($toaddrs, $html_file_path, $empname, $remark) {
    // Define CC addresses
   

    try {

        foreach ($toaddrs as $toaddr) {
            // Create a new PHPMailer instance
            $mail = new PHPMailer(true);

            // Server setting
            $mail->isSMTP();
            $mail->Host = 'postoffice.itecknologi.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'watchdog@itecknologi.com';
            $mail->Password = '+-*/Karachi123+-*/';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Sender info
            $mail->setFrom('watchdog@itecknologi.com', 'iTecknologi');

            // Recipients
        
            $mail->addAddress($toaddr);
        


            // Subject
            $mail->Subject = 'Pool Car Employee Form Request Rejected';

           
            // Read and format HTML content
            $html_content = file_get_contents("../".$html_file_path);
            $html_content = str_replace(
                ['{name}', '{remark}'], 
                [$empname, $remark], 
                $html_content
            );

            $mail->isHTML(true);
            $mail->Body = $html_content;

            $image_filenames = [
                'logo' => 'Logo2F.png',
                'footer' => 'footer.png'
            ];

            foreach ($image_filenames as $cid => $img_path) {
                $mail->addEmbeddedImage($img_path, $cid);
            }

            // Send email
            $mail->send();
        }
        // echo 'Email sent successfully';
    } catch (Exception $e) {
      echo "exception ".$e;
    }
}

// Example usage
// send_email(
//     ['ayesha.shahzad@itecknologi.com', 'omar.ahmed@itecknologi.com', 'ayeshashahzad2800@gmail.com'],
//     '4000.html',
//     'Syed Adnan Mansoor',
//     'LEA21-2598',
//     'Suzuki Wagon R VXL',
//     'White 2021',
//     '6th September 2024'
// );
?>
