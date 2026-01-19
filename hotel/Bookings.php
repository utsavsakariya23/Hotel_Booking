<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Booking Form</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery & Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap');

        body {
            background-color: #F5EFE6;
        }

        .booking-form {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            border: 2px solid #B29C7E;
            margin: 50px auto;
        }

        .form-title {
            text-align: center;
            font-weight: bold;
            font-size: 22px;
            color: #B29C7E;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            color: #6D5D4B;
            font-family: 'Playfair Display', serif;
            font-size: 14px;
        }

        input,
        select,
        textarea {
            border-radius: 5px;
            border: 1px solid #ddd;
            padding: 10px;
            width: 100%;
            font-size: 14px;
        }

        .form-control {
            margin-bottom: 15px;
        }

        .btn-submit {
            background-color: #B29C7E;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            width: 100%;
            font-family: 'Playfair Display', serif;

            padding: 10px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background-color: #9E8669;
        }
    </style>
</head>

<body>

    <div class="booking-form">
        <div class="form-title">EVENT BOOKING FORM</div>

        <form>
            <!-- Name -->
            <label>Name :</label>
            <input type="text" class="form-control" placeholder="Enter your name">

            <!-- Phone Number -->
            <label>Phone Number :</label>
            <input type="text" class="form-control" placeholder="Enter your phone number">

            <!-- Email -->
            <label>Email :</label>
            <input type="email" class="form-control" placeholder="Enter your email">

            <!-- Purpose of Event -->
            <label>Purpose of Event</label>
            <select class="form-control">
                <option>Select purpose</option>
                <option>Wedding</option>
                <option>Birthday</option>
                <option>Corporate Event</option>
                <option>Other</option>
            </select>

            <!-- Number of Guests -->
            <label>Number of Guests :</label>
            <input type="number" class="form-control" placeholder="Enter number of guests">

            <!-- Event Date -->
            <label>Event Date :</label>
            <input type="date" class="form-control">

            <!-- Room Check-In Date -->
            <label>Room Check-In Date :</label>
            <input type="date" class="form-control">

            <!-- Room Check-Out Date -->
            <label>Room Check-Out Date :</label>
            <input type="date" class="form-control">

            <!-- Type of Room -->
            <label>Type of Room :</label>
            <select class="form-control">
                <option>Single Room</option>
                <option>Double Room</option>
                <option>Standard Room</option>
                <option>Luxury Room</option>
                <option>Maharaja Suite</option>
            </select>

            <!-- Additional Information -->
            <label>Additional Information</label>
            <textarea class="form-control" placeholder="Any additional details or requests"></textarea>

            <!-- Payment Information -->
            <label>Payment Method:</label>
            <select class="form-control">
                <option>Select Payment Method</option>
                <option>Cash</option>
                <option>Credit card</option>
                <option>Bank Transfer</option>
            </select>

            <!-- Submit Button -->
            <button type="submit" class="btn-submit">SUBMIT</button>
        </form>
    </div>

    <!-- Back to Home Button -->
    <a href="homepage.php" class="btn-home">BACK TO HOME</a>
    <style>
        .btn-home {
            background-color: #B29C7E;
            /* Matching color */
            color: white;
            /* Text color */
            font-size: 16px;
            font-weight: bold;
            font-family: 'Playfair Display', serif;
            border: none;
            width: 200px;
            /* Button width */
            padding: 10px;
            border-radius: 8px;
            transition: all 0.1s ease;
            display: block;
            margin: 20px auto;
            /* Center the button */
            text-align: center;
            text-decoration: none;
            /* Remove underline */
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);
            /* Light shadow */
        }

        .btn-home:hover {
            background-color: #9E8669;
            /* Darker shade on hover */
        }
    </style>

</body>

</html>