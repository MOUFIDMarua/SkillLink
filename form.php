<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Adresse email de destination
    $to = "skill.link24@gmail.com";
    $subject = "New Form Submission";

    // Composer le contenu de l'email
    $email_content = "Name: $name\n";
    $email_content .= "Email: $email\n\n";
    $email_content .= "Message:\n$message\n";

    // En-têtes de l'email
    $headers = "From: $email";

    // Envoyer l'email
    if (mail($to, $subject, $email_content, $headers)) {
        echo "Email sent successfully!";
    } else {
        echo "Failed to send email.";
    }
}
?>






/* General styles for the section */
#international-recruitment {
    padding: 60px 0;
    background-color: #f9f9f9;
}

.section-heading {
    margin-bottom: 40px;
}

.section-heading h2 {
    font-size: 2.5rem;
    font-weight: bold;
    color: #333;
}

/* Text content styles */
.single-recruitment-txt h3 {
    font-size: 1.2rem;
    line-height: 1.6;
    color: #555;
    margin-bottom: 20px;
}

.single-recruitment-add-info h3 {
    font-size: 1rem;
    color: #555;
    margin-bottom: 5px;
}

.single-recruitment-add-info p {
    font-size: 0.9rem;
    color: #777;
}

/* Carousel styles */
.carousel {
    position: relative;
}

.carousel-inner {
    border-radius: 5px;
    overflow: hidden;
}

.carousel-item img {
    width: 100%;
    height: auto;
}

.carousel-control-prev-icon,
.carousel-control-next-icon {
    background-color: rgba(0, 0, 0, 0.5);
    border-radius: 50%;
}

.carousel-indicators {
    bottom: -30px;
}

.carousel-indicators li {
    background-color: #777;
    border: none;
}

.carousel-indicators .active {
    background-color: #333;
}

/* Social media icons */
.recruitment-list-icon ul {
    list-style: none;
    padding: 0;
    margin: 20px 0 0 0;
    text-align: center;
}

.recruitment-list-icon ul li {
    display: inline-block;
    margin: 0 10px;
}

.recruitment-list-icon ul li a {
    color: #333;
    font-size: 1.5rem;
    transition: color 0.3s ease;
}

.recruitment-list-icon ul li a:hover {
    color: #007bff;
}

