<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer library
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';


function send_email($toaddrs, $html_file_path, $name, $registration, $vehicle, $model, $alert,$alertid) {
    // Define CC addresses
   

    try {

        foreach ($toaddrs as $toaddr) {
            // Create a new PHPMailer instance
            $mail = new PHPMailer(true);

            // Server settings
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
            $mail->Subject = 'Activate Pre-information '.$alert;

            if($alertid == 1){
                $optional_text = 'upon city exit';
            }
            else{
                $optional_text = 'during vehicle maintenance work';
            }
            // Read and format HTML content
            $html_content = file_get_contents($html_file_path);
            $html_content = str_replace(
                ['{name}', '{registration}', '{vehicle}', '{model}','{alert}','{optional_text}'], 
                [$name, $registration, $vehicle, $model,$alert,$optional_text], 
                $html_content
            );

            // Attach HTML content
            $mail->isHTML(true);
            $mail->Body = $html_content;

            // Attach images
            $image_filenames = [
                'logo' => 'Logo2F.png',
                'logo2' => 'Logo2.png',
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
