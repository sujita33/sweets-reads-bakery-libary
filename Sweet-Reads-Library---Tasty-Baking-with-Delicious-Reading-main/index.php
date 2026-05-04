<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bread and Books Bakery</title>
    <style>
    /* Basic styling for the body */
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #f2f2f2;
    }

    /* Styling for the welcome header */
    .Welcome_header {
        background-color: #a6aceaef;
        padding: 30px 0; /* Top and bottom padding */
        text-align: center;
        color: #333;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1); /* Add a subtle text shadow for depth */
        background-image: url('cheese_bread.jpg');
    }

    .Welcome_header h1 {
        color: red; /* Text color */
        position: relative; /* Position relative to use for the box shadow */
        display: inline-block; /* Make the box fit the text */
        padding: 10px 20px; /* Padding around the text */
        background-color: rgba(255, 255, 255, 0.8); /* Light background for the box */
        border-radius: 8px; /* Rounded corners for the box */
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Light box shadow around the text */
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1); /* Subtle text shadow */
    }

 
    .midsection {
        background-image: url('donut_collection_background5.jpg');
    }

    /* Styling for the introduction section */
    .Introduction {
        text-align: center;
        font-size: 20px;
        margin-top: 30px; /* Top margin */
    }

    /* Styling for the image container */
    .image-container {
        display: flex; /* Use flexbox to arrange the images horizontally */
        justify-content: center; /* Center align the images horizontally */
        margin-top: 30px; /* Top margin */
    }

    /* Styling for images */
    .image-container img {
        max-width: 300px;
        padding: 20px;
        background-color: #fff; /* Added a white background */
        border-radius: 10px; /* Rounded corners */
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Added shadow */
    }

    /* Styling for the services section */
    .Services-container {
        text-align: center;
        background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent black background */
        padding: 20px; /* Add padding for spacing */
        border-radius: 10px; /* Add border radius for rounded corners */
        margin-bottom: 100px;
    }
    

    /* Media Query for smaller screens */
    @media only screen and (max-width: 768px) {
        .Welcome_header {
            padding: 20px 0; /* Reduce padding */
        }



        .Introduction {
            font-size: 18px; /* Reduce font size */
        }

        .image-container img {
            max-width: 175px; /* Reduce image size */
            padding: 10px; /* Reduce padding */
        }

        .midsection {
            background-image: url('donut_collection_background5.jpg'); /* Add background image */
            background-size: cover; /* Maintain aspect ratio */
            height: 200px;
        }
    }

    </style>
</head>
<body>
<?php include 'bakerynavbar.php'; ?>
    <div class="top">
        </nav> 
        <!-- Welcome header -->
        <div class="Welcome_header">
            <h1>Sweet Reads Library: Tasty Baking with Delicious Reading</h1>
        </div>
    </div>
    <!-- Introduction section -->
    <div class="Introduction">
        <p class="description">A cozy place where you can enjoy delicious food while indulging in your favorite books.</p>
        <p>Library account, library card registration and checking out of books available now.</p>
    </div>
    <div class="midsection">
        <!-- Image container -->
        <div class="image-container">
            <img src="art in a library.jpg" alt="Library">
            <img src="ManinBakery.jpg" alt="Bakery">
        </div>
    </div>

    <!-- Services section -->
    <div class="Services-container">
        <div class="Services">
            <h2>Our Services</h2>
            <p>We offer a variety of services to make your visit enjoyable:</p>
            <ul style="list-style-type: none;">
                <li>Cheese bread, american-style glazed donuts and other food</li>
                <li>Café serving hot and cold beverages and refreshments</li>
                <li>Library with a diverse collection of books</li>
                <li>Cozy seating areas for reading and dining</li>
            </ul>
        </div>
    </div>

<!-- Include Footer --> 
 <?php include 'footer.php'; ?>
</body>
</html>
