<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bread and Books Bakery - Library</title>
    <style>
/* CSS Styles */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}
main {
    padding: 20px;
}
h2 {
    color: #333;
}
p {
    color: #666;
}

.LibraryIntroduction {
    position: relative;
    background-image: url('library_intro_background.jpg'); /* Optional background image */
    background-size: cover; /* Make the image cover the whole area */
    background-position: center; /* Center the image */
    padding: 60px 20px; /* Padding for spacing */
    text-align: center;
    margin-bottom: 50px;
}

.LibraryIntroduction .overlay {
    background-color: rgba(209, 67, 67, 0.7); /* Semi-transparent white overlay */
    padding: 40px; /* Padding for spacing inside the overlay */
    border-radius: 10px; /* Rounded corners */
    max-width: 800px; /* Limit the width of the overlay */
    margin: 0 auto; /* Center the overlay */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
}

.LibraryIntroduction h1 {
    font-size: 2.5em;
    margin-bottom: 20px;
    color: #333;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.LibraryIntroduction p {
    font-size: 1.2em;
    line-height: 1.6;
    color: #e2dada;
    margin: 0 auto 20px;
    max-width: 800px;
}

.search-bar {
    display: flex;
    justify-content: center;
    text-align: center;
    margin-bottom: 20px;
}

.search-bar input[type="text"] {
    width: 70%;
    padding: 10px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 5px 0 0 5px;
    box-sizing: border-box;
}

.search-bar input[type="submit"] {
    padding: 10px;
    font-size: 16px;
    border: none;
    background-color: #333;
    color: #fff;
    cursor: pointer;
    border-radius: 0 5px 5px 0;
}

.search-bar input[type="submit"]:hover {
    background-color: #e6f4b3e3;
    color: #f06262;
}

footer {
    background-color: #f5f5f5;
    padding: 10px;
    text-align: center;
    position: fixed;
    bottom: 0;
    width: 100%;
}

.featuredbooks {
    margin-bottom: 100px;
}

dl {
    margin: 0;
    padding: 0;
}
dt {
    font-weight: bold;
    margin-top: 10px;
}
dd {
    margin-left: 0;
    margin-bottom: 20px;
    color: #555;
}

img {
    max-width: 100%;
    height: auto;
    margin-bottom: 10px;
    border-radius: 5px;
    max-width: 600px; /* Set max-width for large screens */
    max-height: 400px; /* Set max-height to limit the image size */
}

li {
    list-style-type: none;
    margin-top: 10px;
}

/* Responsive Styles */
@media (max-width: 768px) {
    .LibraryIntroduction {
        padding: 40px 10px;
    }

    .LibraryIntroduction h1 {
        font-size: 2em;
    }

    .LibraryIntroduction p {
        font-size: 1em;
    }

    .search-bar input[type="text"] {
        width: 100%;
        margin-bottom: 10px;
        border-radius: 5px;
    }

    .search-bar input[type="submit"] {
        width: 100%;
        border-radius: 5px;
    }

    dl {
        font-size: 0.9em;
    }

    img {
        max-width: 100%; /* Ensure images fit smaller screens */
    }
}

@media (max-width: 480px) {
    .LibraryIntroduction {
        padding: 20px 5px;
    }

    .LibraryIntroduction h1 {
        font-size: 1.5em;
    }

    .LibraryIntroduction p {
        font-size: 0.9em;
    }

    .search-bar input[type="text"],
    .search-bar input[type="submit"] {
        font-size: 14px;
    }
}

    </style>
</head>
<body>
<?php include 'bakerynavbar.php'; ?>
     
           

    <!-- Main Content Section -->
    <main>
        <section class="LibraryIntroduction">
            <div class="overlay">
                <h1>Our Library: <br> Sweet Reads Library</h1>
                <p>Welcome to the library section of Bread and Books Bakery! Here, you can find a collection of books to enjoy. Now checking out books is also available after library card registration</p>
                <p>Our library offers a cozy and inviting atmosphere where you can unwind, read, and indulge in your favorite books.</p>

                <p><a href="/UserFolder/LibraryLogin.php" style="color: #fff; text-decoration: underline;">Login to Library Account</a></p>
                


            </div>
        </section>
        


        <!-- Search Bar Section -->
<section class="search-bar">
    <form action="2ndSearchResult.php" method="GET">
        <input type="text" name="search" placeholder="Search our catalog...">
        <input type="submit" value="Search">
    </form>            
</section>


        
        <!-- Book Collection Section -->
        <section class="featuredbooks">
            <h3>Featured Books</h3>
            <dl>
                <dt>Be As You Are: The Teachings of Sri Ramana Maharshi</dt>
                <img src="Be_as_you_are_coverpage.jpg" alt="Be As You Are Book Cover">
                <dd>Ramana Maharshi was one of the most significant spiritual teachers to emerge from India during the first half of the century, and remains widely admired. This recent collection of conversations between him and the many seekers who came to his ashram for guidance contains the essence of his teaching. His concern throughout his long life of imparting his experience to others was to convince his listeners that self-realisation – or enlightenment – is not an alien or mysterious state, but the natural condition of man. This state can be easily discovered by undertaking the self-investigation into our sense of being which is clearly described in these talks. The lucid instructions to each section provide further illumination of this greater seer's message.</dd>

                <dt>Murtagh</dt>
                <img src="Murtagh.jpg" alt="Murtagh Book Cover">
                <dd>Master storyteller and internationally bestselling author Christopher Paolini returns to the World of Eragon in this stunning epic fantasy set a year after the events of the Inheritance Cycle. Join Dragon Rider—and fan favorite—Murtagh and his dragon as they confront a perilous new enemy! The world is no longer safe for the Dragon Rider Murtagh and his dragon, Thorn. An evil king has been toppled, and they are left to face the consequences of the reluctant role they played in his reign of terror. Now they are hated and alone, exiled to the outskirts of society. Throughout the land, hushed voices whisper of brittle ground and a faint scent of brimstone in the air—and Murtagh senses that something wicked lurks in the shadows of Alagaësia. So begins an epic journey into lands both familiar and untraveled, where Murtagh and Thorn must use every weapon in their arsenal, from brains to brawn, to find and outwit a mysterious witch. A witch who is much more than she seems. In this gripping novel starring one of the most popular characters from Christopher Paolini's Inheritance Cycle, a Dragon Rider must discover what he stands for in a world that has abandoned him. Murtagh is the perfect book to enter the World of Eragon for the first time . . . or to joyfully return.</dd>
            </dl>
        </section>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
