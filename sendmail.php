<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['phone']);
    $date = trim($_POST['date']);
    $comments = trim($_POST['message']);

    // WhatsApp message
    $whatsappMessage = urlencode(
        "📩 New Enquiry\n\n" .
        "👤 Name: $name\n" .
        "📧 Email: $email\n" .
        "📞 Mobile: $mobile\n" .
        "📅 Date: $date\n" .
        "💬 Message: $comments"
    );

    $whatsappNumber = "919752855992";

    echo "
    <script>
        window.location.href='https://wa.me/$whatsappNumber?text=$whatsappMessage';
    </script>
    ";
}
?>
