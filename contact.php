<!DOCTYPE html>
<html>
<head>
    <title>Contact Me</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f7fb;
        }

        .contact-section {
            max-width: 500px;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        input, textarea {
            width: 100%;
            margin: 10px 0;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        button {
            background: #0077b6;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 30px;
            cursor: pointer;
        }

        button:hover {
            background: #023e8a;
        }
    </style>
</head>
<body>

<div class="contact-section">
    <h2>Contact Me</h2>

    <form action="save.php" method="POST">
        <input type="text" name="name" placeholder="Your Name" required>

        <input type="email" name="email" placeholder="Your Email" required>

        <textarea name="message" placeholder="Your Message" rows="5" required></textarea>

        <button type="submit">Send Message</button>
    </form>
</div>

</body>
</html>