<?php

session_start();

// if (array_key_exists('errors', $_SESSION)) {
//     $errors = $_SESSION['errors'];
// } else {
//     $errors = [];
// }

// It retrieves validation errors and previous answers.
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

// It will retrieve submission messages.
$success = $_SESSION['success'] ?? false;
$formMessage = $_SESSION['formMessage'] ?? '';

// This clears session messages after retrieving them.
unset(
    $_SESSION['errors'],
    $_SESSION['old'],
    $_SESSION['success'],
    $_SESSION['formMessage']
);


// $firstName = trim($_POST['firstName'] ?? '');

// if ($firstName === '') {
//     $errors['firstName'] = 'First name is required.';
// } elseif (strlen($firstName) < 2) {
//     $errors['firstName'] = 'First name must contain at least 5 characters.';
// }


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Pet Adoption</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="main.css">
</head>


<body>
    <header>
        <h1>Want to Adopt a Companion?</h1>
    </header>


    <main>
        <section class="survey-section" aria-labelledby="survey-heading">
            <h2>Meet These Adorable Creatures!</h2>
            <p class="survey-introduction">Before that, tell us a little about yourself and the type of pet you're hoping to adopt.</p>
            <form action="" method="POST">
                <?php if (count($errors) > 0): ?>
                    <?php foreach ($errors as $error): ?>
                        <span style="color: red"><?php echo $error; ?></span>
                    <?php endforeach; ?>
                <?php endif; ?>


                <!-- SECTION 1: SHORT-TEXT QUESTIONS -->
                <div class="form-group">
                    <label for="firstName">What is your First Name?</label>
                    <input id="firstName" name="firstName" type="text" required>
                </div>

                <div>
                    <label for="lastName">What is your Last Name?</label>
                    <input id="lastName" name="lastName" type="text" required>
                </div>

                <div>
                    <label for="phone">What is your Phone Number?</label>
                    <input id="phone" name="phone" type="tel">
                </div>

                <div>
                    <label for="city">What City do you currently live in?</label>
                    <input id="city" name="city" type="text">
                </div>

                <div>
                    <label for="email">What is your Email Address?</label>
                    <input id="email" name="email" type="email">
                </div>

                <div>
                    <label for="occupation">What is your Favourite Animal?</label>
                    <input id="companion" name="companion" type="text">
                </div>


                <!-- SECTION 2: MULTIPLE CHOICE QUESTIONS -->
                <section>
                    <div>
                        <h2>Pet Preferences</h2>
                        <p>Tell us more about the companion you're looking for.</p>
                    </div>

                    <div>
                        <h4>1. What type of animal do you prefer as a companion?</h4>
                        <ul>
                            <li>Hamster</li>
                            <li>Fish</li>
                            <li>Bird</li>
                            <li>Dog</li>
                            <li>Cat</li>
                            <li>Turtle</li>
                            <li>Other</li>
                        </ul>
                    </div>

                    <div>
                        <h4>2. What qualities are you looking for in a pet?</h4>
                        <ul>
                            <li>Playful</li>
                            <li>Calm</li>
                            <li>Affectionate</li>
                            <li>Independent</li>
                        </ul>
                    </div>

                    <div>
                        <h4>How many companions are you looking to adopt?</h4>
                        <ul>
                            <li>One</li>
                            <li>Two</li>
                            <li>Three</li>
                        </ul>
                    </div>
                </section>


                <!-- SECTION 3: LONG FORMAT QUESTIONS -->
                <section>
                    <div>
                        <h3>Why would you like to adopt?</h3>
                    </div>

                    <div>
                        <h3>Have you ever had a pet companion before? If yes, describe your experience with your previous pet companion.</h3>
                        <ul>
                            <li>No</li>
                            <li>Yes</li>
                        </ul>
                    </div>
                </section>


                <!-- SECTION 4: SINGLE-SELECT QUESTIONS -->
                <section>
                    <div>
                        <h4>1. How much time can you spend with your pet daily?</h4>
                        <ul>
                            <li>2-4 hours daily</li>
                            <li>3-6 hours daily</li>
                            <li>4-8 hours daily</li>
                            <li>Other</li>
                        </ul>
                    </div>

                    <div>
                        <h4>2. What size of pet would you prefer?</h4>
                        <ul>
                            <li>Small</li>
                            <li>Medium</li>
                            <li>Large</li>
                        </ul>
                    </div>

                    <div>
                        <h4>3. Are you financially prepared for veterinary expenses?</h4>
                        <ul>
                            <li>Yes</li>
                            <li>No</li>
                        </ul>
                    </div>

                    <div>
                        <h4>4. Do you live in a apartment/suite/building that allows pets?</h4>
                        <ul>
                            <li>Yes, I live in an apartment/suite/building that allows pets.</li>
                            <li>No, I live in an apartment/suite/building that does not allow pets.</li>
                            <li>Other</li>
                        </ul>
                    </div>
                </section>


                <!-- SECTION 5: ATYPICAL FIELDS -->
                <section>
                    <div>
                        <h4>When are you available to set a meeting with your future pet companion?</h4>
                    </div>

                    <div>
                        <h4>What is your telephone number?</h4>
                    </div>

                    <div>
                        <h4>Do you have a preferred colour for fur, coat, feather, etc.?</h4>
                    </div>
                </section>

                <button type="submit">Send</button>
            </form>
        </section>
    </main>


    <script src="main.js>
    </body>
</html>