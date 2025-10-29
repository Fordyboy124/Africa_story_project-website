<?php
$pageTitle = "Contact";
include 'header.php';

$message = '';
$messageClass = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $messageText = trim($_POST["message"]);

    // Check that data was sent to the mailer
    if (empty($name) || empty($messageText) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Oops! There was a problem with your submission. Please complete the form and try again.";
        $messageClass = 'text-red-500';
    } else {
        // Recipient email address - CHANGE THIS TO YOUR EMAIL ADDRESS
        $recipient = "contact@storylineafrika.com";

        // Email subject
        $subject = "New contact from Storyline Afrika website by $name";

        // Email content
        $email_content = "Name: $name\n";
        $email_content .= "Email: $email\n\n";
        $email_content .= "Message:\n$messageText\n";

        // Email headers
        $email_headers = "From: $name <$email>";

        // Send the email
        if (mail($recipient, $subject, $email_content, $email_headers)) {
            $message = "Thank you! Your message has been sent successfully. We'll be in touch soon.";
            $messageClass = 'text-green-500';
            $_POST = array(); // Clear form fields
        } else {
            $message = "Oops! Something went wrong, and we couldn't send your message.";
            $messageClass = 'text-red-500';
        }
    }
}
?>

<section class="py-24 bg-dark-black text-light-white">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl md:text-5xl font-bold text-center mb-4 text-primary-green opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards]">Let's Tell Your Story</h2>
        <p class="text-xl text-center text-gray-300 mb-12 opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards_0.1s]">
            We're ready to partner with you. Fill out the form below to get in touch!
        </p>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <div class="bg-gray-900 p-8 rounded-lg shadow-xl opacity-0 animate-[slideInLeft_0.8s_ease-out_forwards]">
                <form action="contact.php" method="POST" class="space-y-6">
                    <?php if (!empty($message)): ?>
                        <div class="p-4 rounded-md text-center <?php echo $messageClass; ?>">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>

                    <div>
                        <label for="name" class="block text-gray-400 font-medium mb-2">Full Name</label>
                        <input type="text" id="name" name="name" required class="w-full p-3 bg-dark-black border border-gray-700 rounded-md focus:outline-none focus:border-primary-green" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                    </div>
                    <div>
                        <label for="email" class="block text-gray-400 font-medium mb-2">Email Address</label>
                        <input type="email" id="email" name="email" required class="w-full p-3 bg-dark-black border border-gray-700 rounded-md focus:outline-none focus:border-primary-green" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                    <div>
                        <label for="message" class="block text-gray-400 font-medium mb-2">Your Message</label>
                        <textarea id="message" name="message" rows="6" required class="w-full p-3 bg-dark-black border border-gray-700 rounded-md focus:outline-none focus:border-primary-green"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>
                    <div>
                        <button type="submit" class="w-full bg-primary-green text-dark-black font-semibold py-3 px-6 rounded-full hover:bg-accent-gold transition-colors duration-300 transform hover:scale-105">
                            Send Message
                        </button>
                    </div>
                </form>
            </div>

            <div class="opacity-0 animate-[slideInRight_0.8s_ease-out_forwards]">
                <h3 class="text-2xl font-bold text-light-white mb-6">Our Details</h3>
                <div class="space-y-6">
                    <div class="flex items-start">
                        <span class="text-3xl text-primary-green mr-4">📍</span>
                        <div>
                            <h4 class="text-lg font-semibold text-light-white">Our Office</h4>
                            <p class="text-gray-400">123 Media House, Nairobi, Kenya</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <span class="text-3xl text-primary-green mr-4">📧</span>
                        <div>
                            <h4 class="text-lg font-semibold text-light-white">Email Us</h4>
                            <a href="mailto:contact@storylineafrika.com" class="text-gray-400 hover:text-accent-gold">contact@storylineafrika.com</a>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <span class="text-3xl text-primary-green mr-4">📞</span>
                        <div>
                            <h4 class="text-lg font-semibold text-light-white">Call Us</h4>
                            <a href="tel:+254712345678" class="text-gray-400 hover:text-accent-gold">+254 712 345 678</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>