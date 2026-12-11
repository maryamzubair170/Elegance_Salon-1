<?php
include ("includes/header.php");

$message = "";

if (isset($_GET['success'])) {
    $message = "Thank you for your feedback!";
}

if (isset($_POST['save_feedback'])) {
    extract($_POST);

   $insert_query = "INSERT INTO feedback (client_name, client_email, message, rating) VALUES ('$name', '$email', '$message', '$rating')";
    $insert_result = mysqli_query($conn, $insert_query);
}

?>

<style>
    .salon-feedback-section {
        background-color: #ffffff;
        padding: 40px 15px 80px;
    }

    .salon-feedback-box {
        max-width: 780px;
        margin: 0 auto;
        text-align: center;
    }

    .salon-subtitle {
        font-family: Georgia, "Times New Roman", serif;
        font-style: italic;
        font-size: 1.35rem;
        color: #c59b5f;
        margin-bottom: 6px;
        letter-spacing: 0.5px;
    }

    .salon-heading {
        font-family: Georgia, "Times New Roman", serif;
        font-weight: 700;
        font-size: 2.2rem;
        color: #1f1f1f;
        text-transform: uppercase;
        margin-bottom: 12px;
        letter-spacing: 1px;
    }

    .salon-lead {
        color: #6c757d;
        font-size: 0.98rem;
        max-width: 560px;
        margin: 0 auto 35px;
    }

    .salon-message {
        max-width: 700px;
        margin: 0 auto 24px;
        padding: 12px 18px;
        border: 1px solid #c59b5f;
        background-color: #fdfaf5;
        color: #1f1f1f;
        font-size: 0.95rem;
    }

    .salon-form {
        max-width: 700px;
        margin: 0 auto;
        text-align: left;
    }

    .salon-form-row {
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
    }

    .salon-form-col {
        flex: 1;
    }

    .salon-form-group {
        margin-bottom: 20px;
    }

    .salon-form label {
        display: block;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #555555;
        margin-bottom: 8px;
    }

    .salon-form input[type="text"],
    .salon-form input[type="email"],
    .salon-form textarea {
        width: 100%;
        border: 1px solid #dcdcdc;
        border-radius: 0;
        background-color: #ffffff;
        color: #212529;
        padding: 14px 16px;
        font-size: 0.95rem;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
        box-sizing: border-box;
    }

    .salon-form input[type="text"]:focus,
    .salon-form input[type="email"]:focus,
    .salon-form textarea:focus {
        border-color: #c59b5f;
        box-shadow: 0 0 0 0.15rem rgba(197, 155, 95, 0.2);
    }

    .salon-form textarea {
        min-height: 150px;
        resize: vertical;
    }

    .salon-submit-btn {
        display: inline-block;
        background-color: #c59b5f;
        color: #ffffff;
        border: 1px solid #c59b5f;
        border-radius: 0;
        padding: 13px 32px;
        font-size: 0.85rem;
        font-weight: 600;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        cursor: pointer;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .salon-submit-btn:hover {
        background-color: #b0864b;
        border-color: #b0864b;
        color: #ffffff;
    }

    @media (max-width: 767px) {
        .salon-form-row {
            flex-direction: column;
            gap: 0;
        }
    }
</style>

<!-- Hero Start -->
<div class="container-fluid bg-light page-header py-5 mb-5">
    <div class="container text-center py-5">
        <h1 class="display-1 animated slideInLeft">FEEDBACK</h1>
        <nav aria-label="breadcrumb">
        </nav>
    </div>
</div>
<!-- Hero End -->

<div class="salon-feedback-section">
    <div class="salon-feedback-box">

        <div class="salon-subtitle">Feedback</div>
        <h2 class="salon-heading">Submit Your Feedback</h2>
        <p class="salon-lead">Help us make your experience better.</p>

        <?php
        if ($message != "") {
            echo "<p class='message salon-message'>$message</p>";
        }
        ?>

        <form method="POST" class="salon-form">

            <div class="salon-form-row">
                <div class="salon-form-col">
                    <div class="salon-form-group">
                        <label>Your Name</label>
                        <input type="text" name="name" placeholder="YOUR NAME" required>
                    </div>
                </div>
                <div class="salon-form-col">
                    <div class="salon-form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="YOUR EMAIL" required>
                    </div>
                </div>
            </div>

            <div class="salon-form-group">
                <label>Your Feedback</label>
                <textarea name="message" placeholder="YOUR MESSAGE" required></textarea>
            </div>

            <div class="salon-form-group">
                <label>Rating</label>
                <select name="rating" required>
                    <option value="">Select Rating</option>
                    <option value="5">5 - Excellent</option>
                    <option value="4">4 - Good</option>
                    <option value="3">3 - Average</option>
                    <option value="2">2 - Poor</option>
                    <option value="1">1 - Very Poor</option>
                </select>
            </div>

            <button type="submit" name="save_feedback" class="salon-submit-btn">
                Submit Feedback
            </button>

        </form>

    </div>
</div>

<?php
include("includes/footer.php")
?>