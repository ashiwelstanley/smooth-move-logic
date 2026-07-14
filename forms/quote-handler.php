<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = htmlspecialchars($_POST["name"] ?? "");
    $email = htmlspecialchars($_POST["email"] ?? "");
    $cargo = htmlspecialchars($_POST["cargo"] ?? "");
    $destination = htmlspecialchars($_POST["destination"] ?? "");
    $message = htmlspecialchars($_POST["message"] ?? "");

    $to = "edwin@smoothmovelogic.com";
    $subject = "New Logistics Quote Request";

    $body = "
    New Quote Request:

    Name: $name
    Email: $email
    Cargo: $cargo
    Destination: $destination
    Message: $message
    ";

    $headers = "From: noreply@smoothmovelogic.com";

    if (mail($to, $subject, $body, $headers)) {
        header("Location: /quote.php?success=1");
        exit;
    } else {
        header("Location: /quote.php?error=1");
        exit;
    }
}

<?php if(isset($_GET['success'])): ?>
<div class="p-4 bg-green-100 text-green-700 rounded">
    Request sent successfully. We will contact you shortly.
</div>

<a href="https://wa.me/2347037369945"
   class="block mt-4 text-center bg-green-500 text-white py-3 rounded">
   Send via WhatsApp instead
</a>
<?php endif; ?>