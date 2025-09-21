<?php 

    if (isset($_POST['send_sms'])) {
        
        $cell_number = htmlspecialchars($_POST['cell_number']);
        $message = htmlspecialchars($_POST['message']);

        $send_data = [];
        $send_data['sender_id'] = "PhilSMS";
        $send_data['recipient'] = $cell_number;
        $send_data['message'] = $message;
        $token = "1756|L4FZYfzK7fG35EoaoYvxBV7lWhEZMhOmLBMNym7s ";

        //No more parameters to change below.
        $parameters = json_encode($send_data);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://app.philsms.com/api/v3/sms/send");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $parameters);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $headers = [];
        $headers = array(
            "Content-Type: application/json",
            "Authorization: Bearer $token"
        );
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $get_sms_status = curl_exec($ch);

        // var_dump($get_sms_status);
    }   
?>