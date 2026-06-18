<?php

$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $message = $_POST["message"];

    $newMessage = [
        "name" => $name,
        "email" => $email,
        "message" => $message,
        "date" => date("Y-m-d H:i:s")
    ];

    $file = "data/messages.json";

    $currentData = json_decode(file_get_contents($file), true);

    if (!$currentData) {
        $currentData = [];
    }

    $currentData[] = $newMessage;

    if (
        file_put_contents(
            $file,
            json_encode($currentData, JSON_PRETTY_PRINT)
        )
    ) {
        $success = true;
    }
}

include 'components/header.php';
?>

<section class="contact-page">

    <h1>Contact Me</h1>

    <div class="contact-info">

        <p><strong>Name:</strong> Vladimer Natsvlishvili</p>

        <p><strong>Email:</strong> vladimergcc@gmail.com</p>

        <p>
            <strong>GitHub:</strong>
            <a href="https://github.com/Bakuri777" target="_blank">
                https://github.com/vladimergcc
            </a>
        </p>

    </div>

    <?php if ($success): ?>
        <div class="success-message">
            ✓ Message sent successfully!
        </div>
    <?php endif; ?>

    <form class="contact-form" method="POST">

        <input
            type="text"
            name="name"
            placeholder="Your Name"
            required
        >

        <input
            type="email"
            name="email"
            placeholder="Your Email"
            required
        >

        <textarea
            name="message"
            placeholder="Your Message"
            required
        ></textarea>

        <button type="submit">
            Send Message
        </button>

    </form>

</section>

<?php include 'components/footer.php'; ?>