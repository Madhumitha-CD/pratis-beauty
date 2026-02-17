<!DOCTYPE html>
<html>
<head>
    <title>Popup with Captcha</title>
    <style>
        /* Define CSS styles for your popup */
        .popup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #fff;
            padding: 20px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.5);
        }

        /* Style for the button in the popup */
        .popup button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <!-- The popup element -->
    <div class="popup" id="popup">
        <p>Enter the Captcha:</p>
        <input type="text" id="captchaInput">
        <button id="checkCaptchaButton">Check</button>
        <div id="captchaResult"></div>
        <div id="points" style="display: none;"></div>
    </div>

    <script>
        let captchaValue;
        let points = 0;

        // Function to generate a random captcha
        function generateCaptcha() {
            const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            captchaValue = '';
            for (let i = 0; i < 6; i++) {
                const randomIndex = Math.floor(Math.random() * characters.length);
                captchaValue += characters.charAt(randomIndex);
            }
        }

        // Function to show the popup
        function showPopup() {
            // Get the popup element by its ID
            const popup = document.getElementById('popup');
            
            // Display the popup
            popup.style.display = 'block';
            
            // Generate and display a random captcha
            generateCaptcha();
            document.getElementById('captchaResult').textContent = captchaValue;

            // Set up click event for the "Check" button
            const checkCaptchaButton = document.getElementById('checkCaptchaButton');
            checkCaptchaButton.addEventListener('click', function () {
                const captchaInput = document.getElementById('captchaInput').value;
                if (captchaInput === captchaValue) {
                    points++;
                    document.getElementById('captchaResult').textContent = 'Captcha is correct!';
                    document.getElementById('points').textContent = 'Points: ' + points;
                    document.getElementById('points').style.display = 'block';

                    // Send points to PHP to store in the database and set a cookie
                    sendPointsToPHP(points);
                } else {
                    document.getElementById('captchaResult').textContent = 'Captcha is incorrect.';
                    
                    // Reload the page if the captcha is incorrect
                    location.reload();
                }
            });
        }

        // Call the showPopup function after 1 minute (60,000 milliseconds)
        setTimeout(showPopup, 2000); // 60000 milliseconds (1 minute)

        // Function to set a cookie
        function setCookie(name, value, days) {
            const date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            const expires = 'expires=' + date.toUTCString();
            document.cookie = name + '=' + value + ';' + expires + ';path=/';
        }

        // Function to send points to PHP for database insertion and cookie setting
        function sendPointsToPHP(points) {
            // Create a new XMLHttpRequest object
            const xhr = new XMLHttpRequest();

            // Define the PHP script URL that will handle the database insertion
            const phpUrl = 'store_points_in_database.php';

            // Create a data object to send to PHP
            const data = new FormData();
            data.append('points', points);

            // Configure the request
            xhr.open('POST', phpUrl, true);

            // Define the event handler for when the request completes
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    // The request was successful, and you can handle any response from PHP here
                    console.log(xhr.responseText);
                }
            };

            // Send the data to PHP
            xhr.send(data);

            // Set a cookie with the points
            setCookie('points', points, 1);
        }
    </script>
</body>
</html>
