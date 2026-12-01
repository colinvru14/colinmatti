<?php

$result = "";
$ok = false;

if (isset($_POST['submit'])) {
  // Strip line breaks from anything that ends up in a mail header,
  // so nobody can inject extra headers (e.g. Bcc) and spam through this form.
  $clean = function ($value) {
    return trim(str_replace(["\r", "\n", "%0a", "%0d"], '', (string) $value));
  };

  $firstName = $clean(isset($_POST['firstName']) ? $_POST['firstName'] : '');
  $lastName = $clean(isset($_POST['lastName']) ? $_POST['lastName'] : '');
  $email = $clean(isset($_POST['email']) ? $_POST['email'] : '');
  $message = trim(isset($_POST['message']) ? (string) $_POST['message'] : '');
  $honeypot = isset($_POST['website']) ? trim((string) $_POST['website']) : '';

  if ($honeypot !== '') {
    // Hidden field only bots fill in: pretend it worked, send nothing.
    $ok = true;
    $result = "<div class='form-success'>Thank you for your message! I will get back to you soon.</div>";
  } elseif ($firstName === '' || $lastName === '' || $email === '' || $message === '') {
    $result = "<div class='form-error'>Please fill in all fields.</div>";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $result = "<div class='form-error'>Please enter a valid email address.</div>";
  } elseif (strlen($firstName) > 100 || strlen($lastName) > 100 || strlen($message) > 5000) {
    $result = "<div class='form-error'>Your message is too long. Please shorten it and try again.</div>";
  } else {
    $to = "colin@colinmatti.com";
    $subject = "[Form Contact] New Message from $firstName $lastName";
    $body = "Name: $firstName $lastName\nEmail: $email\nMessage: $message";
    // Send from the site's own address (better deliverability) and put the
    // visitor in Reply-To so hitting Reply still goes to them.
    $headers = "From: colinmatti.com <colin@colinmatti.com>\r\n" .
      "Reply-To: $firstName $lastName <$email>\r\n" .
      "Content-Type: text/plain; charset=UTF-8";

    if (mail($to, $subject, $body, $headers)) {
      $ok = true;
      $result = "<div class='form-success'>Thank you for your message! I will get back to you soon.</div>";
    } else {
      $result = "<div class='form-error'>There was an error sending your message. Please try again.</div>";
    }
  }
}

// No closing PHP tag on purpose: stray whitespace after it would be sent before the JSON reply.
